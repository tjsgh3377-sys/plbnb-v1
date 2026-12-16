<?php

namespace App\Controllers\Admin;

use App\Models\ContentModel;
use App\Models\SettingModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * 콘텐츠 관리 — 균주·특허·적용 제품·연구 성과·협력사·협력 사례·공지사항·연구 칼럼·언론 보도.
 * 종류별 차이는 Config\ContentTypes 에 정의되어 있고, 이 컨트롤러는 모든 종류를 같은 방식으로 다룬다.
 */
class Content extends BaseAdmin
{
    private function model(string $type): ContentModel
    {
        return (new ContentModel())->forType($type);
    }

    public function index(string $type)
    {
        $model = $this->model($type);
        $q     = trim((string) $this->request->getGet('q'));
        if ($q !== '') {
            $model->groupStart()->like($model->def['title'], $q)->orLike('slug', $q)->groupEnd();
        }
        foreach (explode(',', $model->def['order']) as $o) {
            [$col, $dir] = array_pad(preg_split('/\s+/', trim($o)), 2, 'ASC');
            $model->orderBy($col, $dir);
        }

        return $this->render('content_list', [
            'title' => $model->def['label'] . ' 관리', 'current' => $type, 'type' => $type, 'def' => $model->def,
            'rows'  => $model->findAll(), 'q' => $q, 'sortable' => str_starts_with($model->def['order'], 'sort_order'),
        ]);
    }

    public function create(string $type)
    {
        return $this->form($type, null);
    }

    public function edit(string $type, int $id)
    {
        $row = $this->model($type)->find($id);
        if (! $row) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $this->form($type, $row);
    }

    private function form(string $type, ?array $row)
    {
        $model    = $this->model($type);
        $settings = new SettingModel();
        $fields   = [];
        foreach ($model->def['form'] as $f) {
            if (($f[2] ?? '') === 'select' && isset($f[3]['setting'])) {
                $f[3]['options'] = $settings->getValue($f[3]['setting'], []);
            }
            $value = $row[$f[0]] ?? null;
            if (($f[2] ?? '') === 'lines' && is_string($value)) {
                $value = json_decode($value, true) ?: [];
            }
            $fields[] = [$f, $value];
        }

        // 연결할 수 있는 다른 콘텐츠 목록
        $choices = [];
        foreach ($model->def['relations'] as $rt) {
            $rm  = $this->model($rt);
            $all = $rm->select('slug, is_published, ' . $rm->def['title'] . ' AS label')->orderBy('id', 'ASC')->findAll();
            $choices[$rt] = ['label' => $rm->def['label'], 'items' => $all];
        }

        return $this->render('content_form', [
            'title' => $model->def['label'] . ($row ? ' 수정' : ' 등록'), 'current' => $type, 'type' => $type, 'def' => $model->def,
            'row'   => $row, 'fields' => $fields, 'choices' => $choices,
            'related' => $row ? $model->relatedSlugs($row['slug']) : [],
            'errors'  => session()->getFlashdata('errors') ?? [],
        ]);
    }

    public function store(string $type, ?int $id = null)
    {
        $model = $this->model($type);
        $row   = $id ? $model->find($id) : null;
        if ($id && ! $row) {
            throw PageNotFoundException::forPageNotFound();
        }

        // UTF-8 이 아닌 값은 저장하지 않는다 (깨진 글자가 들어가면 공개 페이지가 오류를 낸다)
        foreach ((array) $this->request->getPost() as $v) {
            foreach ((array) $v as $one) {
                if (is_string($one) && ! mb_check_encoding($one, 'UTF-8')) {
                    return redirect()->back()->with('errors', ['입력한 글자를 읽을 수 없습니다. 다시 입력해 주세요.']);
                }
            }
        }

        $errors = [];
        $data   = [];
        $flags  = [];
        foreach ($model->def['map'] as $spec) {
            $flags[rtrim($spec, '*?@')] = substr($spec, -1);
        }

        foreach ($model->def['form'] as $f) {
            [$name, $label, $kind] = $f;
            $opt = $f[3] ?? [];
            $raw = $this->request->getPost($name);

            if ($kind === 'image' || $kind === 'pdf') {
                $path = (string) ($row[$name] ?? '');
                if ($this->request->getPost($name . '__remove')) {
                    $path = '';
                }
                $up = $this->upload($name . '__file', $type, $kind);
                if ($up === false) {
                    $errors[] = $label . ': ' . ($kind === 'pdf' ? 'PDF' : 'JPG, PNG') . ' 파일만, 5MB 이하로 올릴 수 있습니다.';
                } elseif (is_string($up)) {
                    $path = $up;
                }
                $data[$name] = $path;

                continue;
            }
            if ($kind === 'lines') {
                $data[$name] = json_encode(lines_to_array((string) $raw), JSON_UNESCAPED_UNICODE);

                continue;
            }
            if ($kind === 'bool') {
                $data[$name] = $raw ? 1 : 0;

                continue;
            }
            $value = trim(str_replace("\r\n", "\n", (string) $raw));
            if (! empty($opt['required']) && $value === '') {
                $errors[] = $label . '을(를) 입력해 주세요.';
            }
            if ($kind === 'date') {
                if ($value !== '' && ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
                    $errors[] = $label . '의 날짜 형식이 올바르지 않습니다.';
                }
                $value = $value === '' ? null : $value;
            }
            if ($kind === 'number') {
                $value = (int) $value;
            }
            if ($kind === 'text' && str_ends_with($name, 'url') && $value !== '' && ! preg_match('#^https?://#i', $value)) {
                $errors[] = $label . '은(는) http:// 또는 https:// 로 시작해야 합니다.';
            }
            $data[$name] = $value;
        }

        // 식별자(slug): 등록할 때만 정하고 이후에는 바꾸지 않는다 (상세페이지 주소·연결 기준)
        if (! $row) {
            $slug = strtolower(trim((string) $this->request->getPost('slug')));
            if ($slug === '') {
                $slug = date('Ymd-His');
            }
            if (! preg_match('/^[a-z0-9][a-z0-9-]{0,98}$/', $slug)) {
                $errors[] = '식별자는 영문 소문자, 숫자, 하이픈(-)만 쓸 수 있습니다.';
            } elseif ($model->withDeleted()->where('slug', $slug)->countAllResults() > 0) {
                $errors[] = '이미 쓰고 있는 식별자입니다.';
            }
            $data['slug']       = $slug;
            $data['sort_order'] = 0;
        }
        $data['is_published'] = $this->request->getPost('is_published') ? 1 : 0;

        if ($errors) {
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        if ($row) {
            $this->model($type)->update($row['id'], $data);
            $slug = $row['slug'];
        } else {
            $this->model($type)->insert($data);
            $slug = $data['slug'];
        }

        // 관련 콘텐츠 연결
        if ($model->def['relations']) {
            $related = [];
            foreach ($model->def['relations'] as $rt) {
                $related[$rt] = array_map('strval', (array) $this->request->getPost('related_' . $rt));
            }
            $this->model($type)->saveRelations($slug, $related);
        }

        return redirect()->to(site_url('admin/content/' . $type))->with('message', '저장했습니다.');
    }

    public function delete(string $type, int $id)
    {
        $model = $this->model($type);
        $row   = $model->find($id);
        if ($row) {
            $model->delete($id); // 소프트 딜리트. 연결 정보는 남겨 두되 화면에는 나타나지 않는다.
        }

        return redirect()->to(site_url('admin/content/' . $type))->with('message', '삭제했습니다.');
    }

    /** 공개 / 비공개 전환 */
    public function toggle(string $type, int $id)
    {
        $model = $this->model($type);
        $row   = $model->find($id);
        if ($row) {
            $model->update($id, ['is_published' => $row['is_published'] ? 0 : 1]);
        }

        return redirect()->to(site_url('admin/content/' . $type))->with('message', $row && $row['is_published'] ? '비공개로 바꿨습니다.' : '공개로 바꿨습니다.');
    }

    /** 노출 순서 저장: order[] = id 목록 (위에서부터) */
    public function sort(string $type)
    {
        $model = $this->model($type);
        foreach ((array) $this->request->getPost('order') as $n => $id) {
            $model->update((int) $id, ['sort_order' => ($n + 1) * 10]);
        }

        return redirect()->to(site_url('admin/content/' . $type))->with('message', '순서를 저장했습니다.');
    }
}
