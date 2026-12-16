<?php

namespace App\Controllers\Admin;

use App\Models\InquiryModel;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\ContentTypes;
use Psr\Log\LoggerInterface;

/** 관리자 공통 컨트롤러 */
abstract class BaseAdmin extends Controller
{
    protected $helpers = ['url', 'form', 'admin'];

    protected ContentTypes $types;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->types = config(ContentTypes::class);
    }

    /** 공통 레이아웃(admin/layout.php)에 본문 뷰를 끼워 내보낸다. */
    protected function render(string $view, array $data = []): string
    {
        $data += [
            'title'      => '관리자',
            'menu'       => $this->types->menu,
            'types'      => $this->types->types,
            'adminName'  => (string) session('admin_name'),
            'newInquiry' => session('admin_id') ? (new InquiryModel())->where('status', 'new')->countAllResults() : 0,
            'current'    => '',
        ];
        $data['content'] = view('admin/' . $view, $data);

        return view('admin/layout', $data);
    }

    /**
     * 파일 업로드 처리. 화이트리스트(jpg/png/pdf), 최대 5MB, 파일명 재생성.
     *
     * @return string|null|false 저장한 상대 경로(uploads/…), 올린 파일이 없으면 null, 규칙 위반이면 false
     */
    protected function upload(string $field, string $subdir, string $kind = 'image')
    {
        $file = $this->request->getFile($field);
        if (! $file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        $exts  = $kind === 'pdf' ? ['pdf'] : ['jpg', 'jpeg', 'png'];
        $mimes = $kind === 'pdf' ? ['application/pdf'] : ['image/jpeg', 'image/png'];
        if (! $file->isValid() || $file->getSize() > 5 * 1024 * 1024
            || ! in_array(strtolower($file->getClientExtension()), $exts, true) || ! in_array($file->getMimeType(), $mimes, true)) {
            return false;
        }
        $subdir = preg_replace('/[^a-z0-9_-]+/i', '', $subdir);
        $dir    = FCPATH . 'uploads/' . $subdir;
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        $name = $file->getRandomName();
        $file->move($dir, $name);

        return 'uploads/' . $subdir . '/' . $name;
    }
}
