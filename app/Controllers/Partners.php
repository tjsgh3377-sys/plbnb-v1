<?php

namespace App\Controllers;

/**
 * 협력사 — 협력사 소개 · 협력 사례 · 사업 제휴 문의
 */
class Partners extends BaseController
{
    /** 협력사 소개 — partners/index.html */
    public function index(): string
    {
        $partners = $this->db['partners'] ?? [];
        $fields   = array_values(array_unique(array_column($partners, 'field')));

        return $this->page([
            'path'  => 'partners/index.html',
            'group' => 'partners',
            'item'  => 'partners',
            'title' => '협력사 소개',
            'desc'  => 'PLBNB와 함께하는 협력사 ' . count($partners) . '곳. 기업명, 협력 분야, 제품 브랜드를 소개합니다.',
            'lead'  => 'PLBNB의 균주와 기술이 닿아 있는 기업들입니다.',
        ], 'partners_index', ['fields' => $fields]);
    }

    /** 협력 사례 — partners/cases.html */
    public function cases(): string
    {
        return $this->page([
            'path'  => 'partners/cases.html',
            'group' => 'partners',
            'item'  => 'cases',
            'title' => '협력 사례',
            'desc'  => 'PLBNB의 협력 사례. 협력 배경과 내용, 관련 균주와 적용 제품, 성과를 사례별로 소개합니다.',
            'lead'  => '연구가 제품과 협약으로 이어진 사례입니다.',
        ], 'partners_cases');
    }

    /** 사업 제휴 문의 — partners/inquiry.html */
    public function inquiry(): string
    {
        return $this->page([
            'path'    => 'partners/inquiry.html',
            'group'   => 'partners',
            'item'    => 'inquiry',
            'title'   => '사업 제휴 문의',
            'scripts' => ['contact.js'],
            'desc'    => 'PLBNB 사업 제휴 문의. 균주 공급, 공동 연구, 기술 협력 등 기업 간 협업 문의를 접수합니다.',
            'lead'    => '기업 간 협업과 연구 제안을 접수합니다. 담당자가 확인 후 연락드리겠습니다.',
        ], 'partners_inquiry');
    }
}
