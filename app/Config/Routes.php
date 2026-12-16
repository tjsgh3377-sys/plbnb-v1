<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 *
 * 프론트 주소는 정적 사이트 시절의 주소(.html)를 그대로 유지한다. (기존 링크·검색 결과 보존)
 */

// ---------- 프론트 ----------
$routes->get('/', 'Home::index');
$routes->get('index.html', 'Home::index');

$routes->get('company/about.html', 'Company::about');
$routes->get('company/history.html', 'Company::history');
$routes->get('company/ceo.html', 'Company::ceo');
$routes->get('company/story.html', 'Company::story');
$routes->get('company/location.html', 'Company::location');

$routes->get('business/business.html', 'Business::research');
$routes->get('business/technology.html', 'Business::technology');
$routes->get('business/cooperation.html', 'Business::cooperation');

$routes->get('business/development.html', 'Development::index');
$routes->get('business/strains.html', 'Development::strains');
$routes->get('business/strains/(:segment).html', 'Development::strain/$1');
$routes->get('business/patents.html', 'Development::patents');
$routes->get('business/patents/(:segment).html', 'Development::patent/$1');
$routes->get('business/products.html', 'Development::products');
$routes->get('business/products/(:segment).html', 'Development::product/$1');
$routes->get('business/achievements.html', 'Development::achievements');
$routes->get('business/achievements/(:segment).html', 'Development::achievement/$1');

$routes->get('partners', 'Partners::index');
$routes->get('partners/index.html', 'Partners::index');
$routes->get('partners/cases.html', 'Partners::cases');
$routes->get('partners/inquiry.html', 'Partners::inquiry');

$routes->get('board/notice.html', 'Board::notices');
$routes->get('board/notice/(:segment).html', 'Board::notice/$1');
$routes->get('board/column.html', 'Board::columns');
$routes->get('board/column/(:segment).html', 'Board::column/$1');
$routes->get('board/media.html', 'Board::media');
$routes->get('board/media/(:segment).html', 'Board::mediaView/$1');

$routes->get('support/contact.html', 'Support::contact');
$routes->get('support/privacy.html', 'Support::privacy');
$routes->get('shop', 'Support::shop');
$routes->get('shop/index.html', 'Support::shop');
$routes->get('support/partners.html', 'Support::redirectPartners'); // 이전 주소
$routes->get('support/notice.html', 'Support::redirectNotice');     // 이전 주소

$routes->get('sitemap.xml', 'Seo::sitemap');
$routes->get('robots.txt', 'Seo::robots');

// ---------- 백엔드: /admin 접두사 ----------
$routes->group('admin', ['namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('/', 'Auth::login');
    $routes->get('login', 'Auth::login');
    $routes->post('login', 'Auth::doLogin');
    $routes->get('logout', 'Auth::logout');

    // adminAuth 필터 적용 구간
    $routes->group('', ['filter' => 'adminAuth'], static function ($routes) {
        $routes->get('dashboard', 'Dashboard::index');

        // 콘텐츠 (균주·특허·적용 제품·연구 성과·협력사·협력 사례·공지·칼럼·언론 보도)
        $routes->get('content/(:segment)', 'Content::index/$1');
        $routes->get('content/(:segment)/create', 'Content::create/$1');
        $routes->get('content/(:segment)/edit/(:num)', 'Content::edit/$1/$2');
        $routes->post('content/(:segment)/store', 'Content::store/$1');
        $routes->post('content/(:segment)/store/(:num)', 'Content::store/$1/$2');
        $routes->post('content/(:segment)/delete/(:num)', 'Content::delete/$1/$2');
        $routes->post('content/(:segment)/toggle/(:num)', 'Content::toggle/$1/$2');
        $routes->post('content/(:segment)/sort', 'Content::sort/$1');

        // 회사 연혁
        $routes->get('history', 'History::index');
        $routes->post('history/store', 'History::store');
        $routes->post('history/store/(:num)', 'History::store/$1');
        $routes->post('history/delete/(:num)', 'History::delete/$1');

        // 문의
        $routes->get('inquiry', 'Inquiry::index');
        $routes->get('inquiry/view/(:num)', 'Inquiry::view/$1');
        $routes->get('inquiry/file/(:num)', 'Inquiry::file/$1');
        $routes->post('inquiry/update/(:num)', 'Inquiry::update/$1');
        $routes->post('inquiry/delete/(:num)', 'Inquiry::delete/$1');

        // 설정
        $routes->get('setting', 'Setting::index');
        $routes->post('setting/store', 'Setting::store');
        $routes->get('company-info', 'Setting::company');
        $routes->post('company-info/store', 'Setting::storeCompany');
        $routes->get('account', 'Auth::account');
        $routes->post('account', 'Auth::updateAccount');
    });
});

// ---------- API: /api 접두사 ----------
$routes->group('api', ['namespace' => 'App\Controllers\Api'], static function ($routes) {
    $routes->post('contact', 'Contact::submit');
});
