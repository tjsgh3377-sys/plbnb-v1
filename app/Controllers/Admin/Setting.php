<?php

namespace App\Controllers\Admin;

use App\Models\SettingModel;

/**
 * 홈페이지 기본 설정(회사 정보·연락처·쇼핑몰 주소·메뉴 이름·분류 목록)과
 * 회사소개 콘텐츠(수치·핵심 가치·대표이사·스토리) 관리.
 */
class Setting extends BaseAdmin
{
    private const SITE_TEXT = ['name' => '사이트 이름', 'legalName' => '법인명', 'legalNameShort' => '법인명(짧게)', 'nameEn' => '영문명',
        'slogan' => '슬로건', 'sloganEn' => '슬로건(영문)', 'ceo' => '대표자 표기', 'bizNo' => '사업자등록번호', 'founded' => '설립 연도',
        'address' => '주소', 'addressMapQuery' => '지도 검색용 주소', 'tel' => '전화', 'fax' => '팩스', 'email' => '이메일',
        'baseUrl' => '운영 도메인 (검색엔진용 주소)'];

    private const LISTS = ['strain_categories' => '균주 분류 목록', 'strain_fields' => '연구 분야 목록',
        'achievement_types' => '연구 성과 분류 목록', 'column_categories' => '연구 칼럼 카테고리 목록'];

    public function index()
    {
        $s = new SettingModel();

        return $this->render('setting_form', ['title' => '홈페이지 기본 설정', 'current' => 'setting', 'site' => $s->getValue('site'),
            'siteText' => self::SITE_TEXT, 'listLabels' => self::LISTS,
            'lists' => array_map(static fn ($k) => $s->getValue($k, []), array_combine(array_keys(self::LISTS), array_keys(self::LISTS))),
            'errors' => session()->getFlashdata('errors') ?? []]);
    }

    public function store()
    {
        $s    = new SettingModel();
        $site = $s->getValue('site');
        $post = fn (string $k) => trim(str_replace("\r\n", "\n", (string) $this->request->getPost($k)));

        $errors = [];
        foreach (self::SITE_TEXT as $k => $label) {
            $site[$k] = $post($k);
        }
        foreach (['name', 'legalName', 'email', 'baseUrl'] as $k) {
            if ($site[$k] === '') {
                $errors[] = self::SITE_TEXT[$k] . '을(를) 입력해 주세요.';
            }
        }
        $site['baseUrl'] = rtrim($site['baseUrl'], '/');
        if ($site['baseUrl'] !== '' && ! preg_match('#^https?://#i', $site['baseUrl'])) {
            $errors[] = '운영 도메인은 http:// 또는 https:// 로 시작해야 합니다.';
        }
        $site['description']   = $post('description');
        $site['businessHours'] = implode('|', lines_to_array($post('businessHours')));
        $site['shop']['label'] = $post('shop_label') ?: '쇼핑몰';
        $site['shop']['url']   = $post('shop_url');
        if ($site['shop']['url'] !== '' && ! preg_match('#^https?://#i', $site['shop']['url'])) {
            $errors[] = '쇼핑몰 주소는 http:// 또는 https:// 로 시작해야 합니다.';
        }
        $site['inquiry']['types'] = lines_to_array($post('inquiry_types'));
        foreach (['purpose', 'items', 'retention', 'officer', 'effectiveDate'] as $k) {
            $site['privacy'][$k] = $post('privacy_' . $k);
        }
        // 메뉴 이름
        foreach ($site['menu'] as $gi => $g) {
            $site['menu'][$gi]['label'] = $post('menu_' . $g['key']) ?: $g['label'];
            foreach ($g['items'] as $ii => $i) {
                $site['menu'][$gi]['items'][$ii]['label'] = $post('menu_' . $g['key'] . '_' . $i['key']) ?: $i['label'];
            }
        }
        if ($errors) {
            return redirect()->back()->withInput()->with('errors', $errors);
        }
        $s->setValue('site', $site);
        foreach (array_keys(self::LISTS) as $k) {
            $s->setValue($k, lines_to_array($post($k)));
        }

        return redirect()->to(site_url('admin/setting'))->with('message', '저장했습니다.');
    }

    public function company()
    {
        return $this->render('company_form', ['title' => '회사소개 · 대표이사 · 스토리 관리', 'current' => 'company-info',
            'company' => (new SettingModel())->getValue('company'), 'errors' => session()->getFlashdata('errors') ?? []]);
    }

    public function storeCompany()
    {
        $s = new SettingModel();
        $c = $s->getValue('company');
        $post = fn (string $k) => trim(str_replace("\r\n", "\n", (string) $this->request->getPost($k)));
        $errors = [];

        $c['vision']   = $post('vision');
        $c['holdings'] = pairs_to_rows($post('holdings'), ['label', 'value', 'note']);
        $c['values']   = pairs_to_rows($post('values'), ['ko', 'en', 'text']);

        // 대표이사
        foreach (['name', 'nameEn', 'title'] as $k) {
            $c['ceo'][$k] = $post('ceo_' . $k);
        }
        $c['ceo']['greeting']  = array_values(array_filter(array_map('trim', preg_split('/\n{2,}/', $post('ceo_greeting')))));
        $c['ceo']['education'] = lines_to_array($post('ceo_education'));
        $c['ceo']['fields']    = lines_to_array($post('ceo_fields'));
        $c['ceo']['career']    = pairs_to_rows($post('ceo_career'), ['period', 'text']);
        $c['ceo']['awards']    = pairs_to_rows($post('ceo_awards'), ['year', 'text']);
        $up = $this->upload('ceo_photo__file', 'ceo', 'image');
        if ($up === false) {
            $errors[] = '대표이사 사진: JPG, PNG 파일만, 5MB 이하로 올릴 수 있습니다.';
        } elseif (is_string($up)) {
            $c['ceo']['photo'] = $up;
        }

        // 각자 대표 (이름이 비어 있으면 화면에 표시하지 않는다)
        if ($post('co_name') === '') {
            unset($c['coCeo']);
        } else {
            $c['coCeo'] = ['name' => $post('co_name'), 'title' => $post('co_title'), 'since' => $post('co_since'),
                'education' => lines_to_array($post('co_education'))];
        }

        // 스토리
        $c['story']['title'] = $post('story_title');
        $c['story']['lead']  = $post('story_lead');
        $chapters = [];
        foreach ((array) $this->request->getPost('ch_title') as $n => $title) {
            $title = trim((string) $title);
            if ($title === '') {
                continue; // 제목을 비우면 그 장을 지운다
            }
            $get = fn (string $k) => trim(str_replace("\r\n", "\n", (string) ($this->request->getPost($k)[$n] ?? '')));
            $ch  = ['period' => $get('ch_period'), 'title' => $title,
                'text' => array_values(array_filter(array_map('trim', preg_split('/\n{2,}/', $get('ch_text'))))),
                'image' => $get('ch_image'), 'caption' => $get('ch_caption')];
            $file = $this->request->getFile('ch_image_file.' . $n);
            if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
                $path = $this->uploadFile($file, 'story');
                if ($path === false) {
                    $errors[] = '스토리 사진: JPG, PNG 파일만, 5MB 이하로 올릴 수 있습니다.';
                } else {
                    $ch['image'] = $path;
                }
            }
            $gallery = pairs_to_rows($get('ch_gallery'), ['image', 'caption']);
            if ($gallery) {
                $ch['gallery'] = $gallery;
            }
            $chapters[] = $ch;
        }
        $c['story']['chapters'] = $chapters;

        if ($errors) {
            return redirect()->back()->withInput()->with('errors', $errors);
        }
        $s->setValue('company', $c);

        return redirect()->to(site_url('admin/company-info'))->with('message', '저장했습니다.');
    }

    /** 배열 입력(ch_image_file[])용 업로드. 규칙은 upload() 와 같다. */
    private function uploadFile(\CodeIgniter\HTTP\Files\UploadedFile $file, string $subdir)
    {
        if (! $file->isValid() || $file->getSize() > 5 * 1024 * 1024
            || ! in_array(strtolower($file->getClientExtension()), ['jpg', 'jpeg', 'png'], true)
            || ! in_array($file->getMimeType(), ['image/jpeg', 'image/png'], true)) {
            return false;
        }
        $dir = FCPATH . 'uploads/' . $subdir;
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        $name = $file->getRandomName();
        $file->move($dir, $name);

        return 'uploads/' . $subdir . '/' . $name;
    }
}
