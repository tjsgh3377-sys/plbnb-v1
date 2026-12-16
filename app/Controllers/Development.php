<?php

namespace App\Controllers;

/**
 * 개발현황 — 균주 정보 · 특허 현황 · 적용 제품 · 기타 연구 성과 (목록 + 상세페이지)
 */
class Development extends BaseController
{
    /** 개발현황 개요 */
    public function index(): string
    {
        return $this->page([
            'path'  => 'business/development.html',
            'group' => 'development',
            'title' => '개발현황',
            'desc'  => 'PLBNB 개발현황. 균주 정보, 특허 현황, 적용 제품, 기타 연구 성과를 한곳에서 확인하고 서로 연결된 정보를 따라가 볼 수 있습니다.',
            'lead'  => '균주, 특허, 적용 제품, 연구 성과를 서로 연결해 보여 드립니다.',
        ], 'development_index', [
            'reg_count' => $this->patentCount('등록'),
            'app_count' => $this->patentCount('출원'),
        ]);
    }

    /* ---------- 균주 정보 ---------- */

    public function strains(): string
    {
        $strain_count = count($this->db['strains']);
        $rel_counts   = [];
        foreach ($this->db['strains'] as $s) {
            $r                    = rel_of('strains', $s['id']);
            $rel_counts[$s['id']] = ['patents' => count($r['patents'] ?? []), 'products' => count($r['products'] ?? [])];
        }

        return $this->page([
            'path'    => 'business/strains.html',
            'group'   => 'development',
            'item'    => 'strains',
            'title'   => '균주 정보',
            'scripts' => ['sub.js'],
            'desc'    => "PLBNB가 공개하는 유산균 균주 {$strain_count}종. 균주명 검색, 분류·연구 분야 필터로 찾고 관련 특허와 적용 제품을 확인할 수 있습니다.",
            'lead'    => '균주명을 누르면 연구 내용과 관련 특허, 적용 제품을 확인할 수 있습니다.',
        ], 'development_strains', ['rel_counts' => $rel_counts]);
    }

    public function strain(string $id): string
    {
        $s             = $this->find('strains', $id);
        $rel           = rel_of('strains', $s['id']);
        $patent_count  = count($rel['patents'] ?? []);
        $product_count = count($rel['products'] ?? []);

        return $this->page([
            'path'    => "business/strains/{$s['id']}.html",
            'group'   => 'development',
            'item'    => 'strains',
            'crumb'   => $s['name'],
            'title'   => "{$s['name']} ({$s['species']}) 균주 정보",
            'h1'      => $s['name'],
            'eyebrow' => $s['species'],
            'lead'    => $s['summary'],
            'desc'    => "{$s['species']} {$s['name']} 균주 정보. {$s['summary']} 관련 특허 {$patent_count}건, 적용 제품 {$product_count}건.",
        ], 'development_strain_view', ['strain' => $s, 'rel' => $rel]);
    }

    /* ---------- 특허 현황 ---------- */

    public function patents(): string
    {
        $reg_count = $this->patentCount('등록');
        $app_count = $this->patentCount('출원');

        // 특허별 관련 균주 표기: 연결된 균주 이름, 없으면 직접 적은 표기, 그것도 없으면 —
        $strain_names = [];
        foreach ($this->db['patents'] as $p) {
            $linked                 = rel_of('patents', $p['id'])['strains'] ?? [];
            $strain_names[$p['id']] = $linked
                ? implode(', ', array_column($linked, 'name'))
                : ($p['strainText'] !== '' ? $p['strainText'] : '—');
        }

        return $this->page([
            'path'    => 'business/patents.html',
            'group'   => 'development',
            'item'    => 'patents',
            'title'   => '특허 현황',
            'scripts' => ['sub.js'],
            'desc'    => "PLBNB 특허 현황. 등록 특허 {$reg_count}건과 공개 가능한 출원 {$app_count}건을 특허명, 번호, 관련 균주로 검색할 수 있습니다.",
            'lead'    => "등록 {$reg_count}건, 출원 {$app_count}건. 특허명을 누르면 상세 정보와 관련 균주·적용 제품을 확인할 수 있습니다.",
        ], 'development_patents', [
            'reg_count'    => $reg_count,
            'app_count'    => $app_count,
            'strain_names' => $strain_names,
        ]);
    }

    public function patent(string $id): string
    {
        $p = $this->find('patents', $id);

        return $this->page([
            'path'    => "business/patents/{$p['id']}.html",
            'group'   => 'development',
            'item'    => 'patents',
            'crumb'   => "제 {$p['number']} 호",
            'title'   => "[{$p['status']}특허 {$p['number']}] {$p['title']}",
            'h1'      => $p['title'],
            'eyebrow' => "{$p['status']} 특허 · 제 {$p['number']} 호",
            'scripts' => ! empty($p['certImage']) ? ['sub.js'] : [],
            'desc'    => "{$p['status']} 특허 제 {$p['number']} 호 「{$p['title']}」. {$p['summary']}",
        ], 'development_patent_view', [
            'patent' => $p,
            'rel'    => rel_of('patents', $p['id']),
            'is_reg' => $p['status'] === '등록',
        ]);
    }

    /* ---------- 적용 제품 ---------- */

    public function products(): string
    {
        $product_count = count($this->db['products']);
        $strains_of    = [];
        foreach ($this->db['products'] as $p) {
            $strains_of[$p['id']] = rel_of('products', $p['id'])['strains'] ?? [];
        }

        return $this->page([
            'path'  => 'business/products.html',
            'group' => 'development',
            'item'  => 'products',
            'title' => '적용 제품',
            'desc'  => "PLBNB의 균주와 기술이 고객사 제품에 적용된 사례 {$product_count}건. 제품별 적용 균주와 관련 특허, 언론 보도를 확인할 수 있습니다.",
            'lead'  => 'PLBNB의 균주와 기술이 적용된 제품입니다. 고객사 제품은 완제품의 개발·제조·판매를 각 고객사가 수행합니다.',
        ], 'development_products', ['strains_of' => $strains_of]);
    }

    public function product(string $id): string
    {
        $p = $this->find('products', $id);

        return $this->page([
            'path'    => "business/products/{$p['id']}.html",
            'group'   => 'development',
            'item'    => 'products',
            'crumb'   => $p['name'],
            'title'   => "{$p['company']} {$p['name']} | 적용 제품",
            'h1'      => $p['name'],
            'eyebrow' => "{$p['company']} · {$p['category']}",
            'lead'    => $p['summary'],
            'desc'    => "{$p['company']} {$p['name']}에 적용된 PLBNB 균주와 기술. {$p['summary']}",
            'ogImage' => $p['image'],
        ], 'development_product_view', ['product' => $p, 'rel' => rel_of('products', $p['id'])]);
    }

    /* ---------- 기타 연구 성과 ---------- */

    public function achievements(): string
    {
        $achievement_count = count($this->db['achievements']);

        // 분류 탭: 설정에 적힌 순서대로, 항목이 있는 분류만
        $per_type    = array_count_values(array_column($this->db['achievements'], 'type'));
        $type_counts = [];
        foreach ($this->db['achMeta']['types'] as $t) {
            if (! empty($per_type[$t])) {
                $type_counts[$t] = $per_type[$t];
            }
        }

        return $this->page([
            'path'    => 'business/achievements.html',
            'group'   => 'development',
            'item'    => 'achievements',
            'title'   => '기타 연구 성과',
            'scripts' => ['sub.js'],
            'desc'    => "PLBNB의 연구 논문, 연구 과제, 인증 등 연구 성과 {$achievement_count}건을 연도별로 소개합니다.",
            'lead'    => '특허와 적용 제품 외의 연구 성과를 모았습니다.',
        ], 'development_achievements', ['type_counts' => $type_counts]);
    }

    public function achievement(string $id): string
    {
        $a = $this->find('achievements', $id);

        return $this->page([
            'path'    => "business/achievements/{$a['id']}.html",
            'group'   => 'development',
            'item'    => 'achievements',
            'crumb'   => "{$a['year']} {$a['type']}",
            'title'   => "{$a['title']} | {$a['type']}",
            'h1'      => $a['title'],
            'eyebrow' => "{$a['type']} · {$a['year']}",
            'desc'    => "{$a['type']} ({$a['year']}) {$a['title']}. {$a['summary']}",
        ], 'development_achievement_view', ['achievement' => $a, 'rel' => rel_of('achievements', $a['id'])]);
    }

    /** 상태(등록·출원)별 특허 수 */
    private function patentCount(string $status): int
    {
        return count(array_filter($this->db['patents'], static fn (array $p): bool => $p['status'] === $status));
    }
}
