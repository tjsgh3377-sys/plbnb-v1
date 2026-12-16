<?php

namespace App\Controllers\Admin;

use App\Models\InquiryModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/** 온라인 문의 관리 */
class Inquiry extends BaseAdmin
{
    public const STATUS = ['new' => '새 문의', 'read' => '확인함', 'done' => '답변 완료'];

    public function index()
    {
        $model  = new InquiryModel();
        $status = (string) $this->request->getGet('status');
        if (isset(self::STATUS[$status])) {
            $model->where('status', $status);
        }

        return $this->render('inquiry_list', ['title' => '온라인 문의 관리', 'current' => 'inquiry', 'status' => $status,
            'statuses' => self::STATUS, 'rows' => $model->orderBy('id', 'DESC')->paginate(20), 'pager' => $model->pager]);
    }

    public function view(int $id)
    {
        $model = new InquiryModel();
        $row   = $model->find($id);
        if (! $row) {
            throw PageNotFoundException::forPageNotFound();
        }
        if ($row['status'] === 'new') {
            $model->update($id, ['status' => 'read']);
            $row['status'] = 'read';
        }

        return $this->render('inquiry_view', ['title' => '문의 상세', 'current' => 'inquiry', 'row' => $row, 'statuses' => self::STATUS]);
    }

    public function update(int $id)
    {
        $status = (string) $this->request->getPost('status');
        if (! isset(self::STATUS[$status])) {
            $status = 'read';
        }
        (new InquiryModel())->update($id, ['status' => $status, 'memo' => trim((string) $this->request->getPost('memo'))]);

        return redirect()->to(site_url('admin/inquiry/view/' . $id))->with('message', '저장했습니다.');
    }

    /** 첨부파일은 웹에서 직접 열 수 없는 폴더에 있으므로 로그인한 관리자에게만 내려 준다. */
    public function file(int $id)
    {
        $row  = (new InquiryModel())->find($id);
        $path = $row && $row['file_path'] ? realpath(WRITEPATH . 'uploads/' . $row['file_path']) : false;
        $base = realpath(WRITEPATH . 'uploads/inquiries');
        if (! $path || ! $base || ! str_starts_with($path, $base) || ! is_file($path)) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $this->response->download($path, null)->setFileName($row['file_name'] ?: basename($path));
    }

    public function delete(int $id)
    {
        $model = new InquiryModel();
        $row   = $model->find($id);
        if ($row) {
            // 개인정보이므로 첨부파일과 기록을 모두 완전히 지운다 (소프트 딜리트로 남기지 않는다).
            if ($row['file_path'] && is_file(WRITEPATH . 'uploads/' . $row['file_path'])) {
                @unlink(WRITEPATH . 'uploads/' . $row['file_path']);
            }
            $model->delete($id, true);
        }

        return redirect()->to(site_url('admin/inquiry'))->with('message', '삭제했습니다.');
    }
}
