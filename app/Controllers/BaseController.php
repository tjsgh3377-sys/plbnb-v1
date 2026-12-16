<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * 프론트 공통 컨트롤러.
 * 각 페이지 메서드는 page($meta, $view, $data) 한 줄로 화면을 만든다.
 */
abstract class BaseController extends Controller
{
    protected $helpers = ['url', 'site'];

    /** @var array 화면용 전체 콘텐츠 (site, company, strains, patents, …) */
    protected array $db = [];

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->db = service('content')->all();
    }

    /**
     * @param array  $meta 페이지 정보: path(필수), title(필수), desc(필수), group, item, crumb, h1, lead, eyebrow,
     *                     type('main'|'sub'), scripts[], jsonld[], ogType, ogImage, noindex, redirect, bodyClass
     * @param string $view app/Views/front/ 아래의 뷰 이름
     */
    protected function page(array $meta, string $view, array $data = []): string
    {
        $vars = ['db' => $this->db, 'site' => $this->db['site'], 'company' => $this->db['company'], 'page' => $meta] + $data;
        // saveData=false: 뷰끼리 변수가 새지 않게 한다. 'body' 는 레이아웃 전용이라 $data 로 덮어쓸 수 없다.
        $body = view('front/' . $view, $vars, ['saveData' => false]);
        $html = view('front/layout', ['body' => $body] + $vars, ['saveData' => false]);

        return str_replace('@/', base_url(), $html);
    }

    /** 목록에서 id(slug)로 항목 찾기. 없으면 404 */
    protected function find(string $type, string $id): array
    {
        foreach ($this->db[$type] ?? [] as $item) {
            if ($item['id'] === $id) {
                return $item;
            }
        }

        throw PageNotFoundException::forPageNotFound();
    }
}
