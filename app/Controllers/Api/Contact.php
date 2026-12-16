<?php

namespace App\Controllers\Api;

use App\Models\InquiryModel;
use CodeIgniter\Controller;

/** 온라인 문의 · 사업 제휴 문의 접수 API */
class Contact extends Controller
{
    protected $helpers = ['url'];

    public function submit()
    {
        $req = $this->request;

        // 자동 입력 프로그램 차단용 숨김 칸: 값이 있으면 저장하지 않고 정상 응답처럼 끝낸다
        if (trim((string) $req->getPost('website')) !== '') {
            return $this->ok();
        }

        foreach ((array) $req->getPost() as $v) {
            if (is_string($v) && ! mb_check_encoding($v, 'UTF-8')) {
                return $this->fail('입력한 글자를 읽을 수 없습니다. 다시 입력해 주세요.', 400);
            }
        }

        $site  = service('content')->all()['site'];
        $types = implode(',', array_map(static fn ($t) => str_replace(',', '', $t), $site['inquiry']['types'] ?? []));
        $rules = [
            'company' => ['label' => '기업명', 'rules' => 'required|max_length[255]'],
            'name'    => ['label' => '담당자명', 'rules' => 'required|max_length[100]'],
            'phone'   => ['label' => '연락처', 'rules' => 'required|max_length[50]|regex_match[/^[0-9+\-() ]{8,20}$/]'],
            'email'   => ['label' => '이메일', 'rules' => 'required|valid_email|max_length[255]'],
            'type'    => ['label' => '문의 유형', 'rules' => 'required|in_list[' . $types . ']'],
            'subject' => ['label' => '문의 제목', 'rules' => 'required|max_length[255]'],
            'message' => ['label' => '문의 내용', 'rules' => 'required|min_length[10]|max_length[5000]'],
            'agree'   => ['label' => '개인정보 수집 및 이용 동의', 'rules' => 'required'],
        ];
        if (! $this->validate($rules)) {
            return $this->fail('입력 내용을 다시 확인해 주세요.', 400, $this->validator->getErrors());
        }

        // 첨부파일: jpg/png/pdf, 최대 5MB, 파일명 재생성, 웹에서 직접 열 수 없는 폴더에 저장
        $filePath = null;
        $fileName = null;
        $file     = $req->getFile('file');
        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            $fileRules = ['file' => 'uploaded[file]|max_size[file,5120]|ext_in[file,jpg,jpeg,png,pdf]|mime_in[file,image/jpeg,image/png,application/pdf]'];
            if (! $file->isValid() || ! $this->validate($fileRules)) {
                return $this->fail('첨부파일은 5MB 이하의 PDF, JPG, PNG 파일만 보낼 수 있습니다.', 400);
            }
            $dir = WRITEPATH . 'uploads/inquiries/' . date('Ym');
            if (! is_dir($dir)) {
                mkdir($dir, 0775, true);
            }
            $newName  = $file->getRandomName();
            $fileName = mb_substr($file->getClientName(), 0, 200);
            $file->move($dir, $newName);
            $filePath = 'inquiries/' . date('Ym') . '/' . $newName;
        }

        $model = new InquiryModel();
        $id    = $model->insert([
            'company' => trim((string) $req->getPost('company')), 'name' => trim((string) $req->getPost('name')),
            'phone' => trim((string) $req->getPost('phone')), 'email' => trim((string) $req->getPost('email')),
            'type' => (string) $req->getPost('type'), 'subject' => trim((string) $req->getPost('subject')),
            'message' => trim((string) $req->getPost('message')), 'file_path' => $filePath, 'file_name' => $fileName,
            'agreed_at' => date('Y-m-d H:i:s'), 'status' => 'new', 'ip_address' => $req->getIPAddress(),
        ], true);

        if (! $id) {
            return $this->fail('문의를 저장하지 못했습니다. 잠시 후 다시 시도해 주세요.', 500);
        }

        $this->notify((int) $id);

        return $this->ok();
    }

    /** 관리자 알림 메일. 실패해도 접수는 이미 저장되었으므로 접수 결과에 영향을 주지 않는다. */
    private function notify(int $id): void
    {
        $to = (string) env('inquiry.notifyEmail', '');
        if ($to === '') {
            return;
        }
        try {
            $row   = (new InquiryModel())->find($id);
            $email = service('email');
            $email->setTo($to);
            $email->setSubject('[홈페이지 문의] ' . $row['type'] . ' — ' . $row['subject']);
            $email->setMessage("새 문의가 접수되었습니다.\n\n기업명: {$row['company']}\n담당자명: {$row['name']}\n문의 유형: {$row['type']}\n\n관리자 페이지에서 내용을 확인해 주세요.\n" . site_url('admin/inquiry/view/' . $id));
            $email->send(false);
        } catch (\Throwable $e) {
            log_message('error', '문의 알림 메일 발송 실패: ' . $e->getMessage());
        }
    }

    private function ok()
    {
        return $this->response->setJSON(['status' => true, 'message' => '문의가 접수되었습니다.', 'data' => null]);
    }

    private function fail(string $message, int $code = 400, ?array $errors = null)
    {
        return $this->response->setStatusCode($code)->setJSON(['status' => false, 'message' => $message, 'data' => $errors]);
    }
}
