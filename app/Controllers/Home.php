<?php

namespace App\Controllers;

/**
 * 메인페이지
 */
class Home extends BaseController
{
    public function index(): string
    {
        $db   = $this->db;
        $site = $db['site'];
        $reg  = count(array_filter($db['patents'], static fn (array $p) => $p['status'] === '등록'));
        $app  = count($db['patents']) - $reg;

        // 최근 소식: 언론 보도 3 + 연구 칼럼 2 + 공지사항 2 를 날짜순으로 섞어 4건
        // href 는 '@/' 로 시작해야 하므로 여기서 id 만 이스케이프하고 뷰에서는 그대로 출력한다.
        $news = [];
        foreach (array_slice($db['media'], 0, 3) as $m) {
            $news[] = ['kind' => '언론 보도', 'title' => $m['title'], 'date' => $m['date'], 'meta' => $m['press'], 'href' => '@/board/media/' . esc($m['id'], 'attr') . '.html', 'thumb' => $m['thumb'] ?? ''];
        }
        foreach (array_slice($db['columns'], 0, 2) as $c) {
            $news[] = ['kind' => '연구 칼럼', 'title' => $c['title'], 'date' => $c['date'], 'meta' => $c['category'], 'href' => '@/board/column/' . esc($c['id'], 'attr') . '.html', 'thumb' => $c['thumb'] ?? ''];
        }
        foreach (array_slice($db['notices'], 0, 2) as $n) {
            $news[] = ['kind' => '공지사항', 'title' => $n['title'], 'date' => $n['date'], 'meta' => '', 'href' => '@/board/notice/' . esc($n['id'], 'attr') . '.html', 'thumb' => ''];
        }
        usort($news, static fn (array $a, array $b) => strcmp((string) $b['date'], (string) $a['date']));
        $news = array_slice($news, 0, 4);

        $core = [
            ['no' => '01', 'title' => '균주 정보', 'fig' => (string) count($db['strains']), 'unit' => '종 공개', 'text' => '연구 내용과 관련 특허·적용 제품을 균주별로 확인할 수 있습니다.', 'href' => '@/business/strains.html', 'cta' => '균주 정보 보기'],
            ['no' => '02', 'title' => '특허 현황', 'fig' => (string) $reg, 'unit' => "건 등록 · {$app}건 출원", 'text' => '등록 특허와 공개 가능한 출원 정보를 목록으로 정리했습니다.', 'href' => '@/business/patents.html', 'cta' => '특허 현황 보기'],
            ['no' => '03', 'title' => '적용 제품', 'fig' => (string) count($db['products']), 'unit' => '개 사례', 'text' => 'PLBNB의 균주와 기술이 고객사 제품에 적용된 사례입니다.', 'href' => '@/business/products.html', 'cta' => '적용 제품 보기'],
            ['no' => '04', 'title' => '보유 기술', 'fig' => '균주은행', 'unit' => '운영 경험', 'text' => '균주의 분리·보존·분석과 연구 서비스 역량을 소개합니다.', 'href' => '@/business/technology.html', 'cta' => '보유 기술 보기'],
        ];
        $fields = [
            ['ko' => '건강기능식품', 'en' => 'Health Functional Food', 'text' => '프로바이오틱스 제품에 적용되는 기능성 균주를 공급합니다.'],
            ['ko' => '유제품', 'en' => 'Dairy', 'text' => '발효유 제품에 적용되는 균주를 공급합니다.'],
            ['ko' => '화장품', 'en' => 'Cosmetics', 'text' => '유산균 배양액을 화장품 소재로 적용하는 연구를 함께합니다.'],
            ['ko' => '의약', 'en' => 'Pharmaceutical', 'text' => '유산균 연구 성과를 바탕으로 신약 공동 개발에 참여합니다.'],
        ];

        return $this->page([
            'path'      => 'index.html',
            'type'      => 'main',
            'bodyClass' => 'home',
            'title'     => "{$site['name']} {$site['legalName']} | 프로바이오틱스 연구개발 기업",
            'desc'      => $site['description'],
            'jsonld'    => [
                [
                    '@context'      => 'https://schema.org',
                    '@type'         => 'Organization',
                    'name'          => $site['legalName'],
                    'alternateName' => $site['name'],
                    'url'           => "{$site['baseUrl']}/",
                    'logo'          => "{$site['baseUrl']}/images/logo.png",
                    'email'         => $site['email'],
                    'telephone'     => $site['tel'],
                    'address'       => ['@type' => 'PostalAddress', 'streetAddress' => $site['address'], 'addressLocality' => '구리시', 'addressRegion' => '경기도', 'addressCountry' => 'KR'],
                ],
                ['@context' => 'https://schema.org', '@type' => 'WebSite', 'name' => "{$site['name']} {$site['legalName']}", 'url' => "{$site['baseUrl']}/", 'inLanguage' => 'ko'],
            ],
        ], 'home', [
            'reg'    => $reg,
            'app'    => $app,
            'news'   => $news,
            'core'   => $core,
            'fields' => $fields,
        ]);
    }
}
