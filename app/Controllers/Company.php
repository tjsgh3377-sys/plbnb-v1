<?php

namespace App\Controllers;

/**
 * 회사소개 — 회사 개요 · 회사 연혁 · 대표이사 소개 · 리즈 스토리 · 오시는 길
 */
class Company extends BaseController
{
    public function about(): string
    {
        $site = $this->db['site'];
        $reg  = $this->countRegistered();

        return $this->page([
            'path'    => 'company/about.html',
            'group'   => 'company',
            'item'    => 'about',
            'title'   => '회사 개요',
            'desc'    => "{$site['legalName']}(PLBNB)는 30년 이상의 유산균 연구 경험을 바탕으로 설립된 프로바이오틱스 연구개발 기업입니다. 설립 배경, 연구개발 전문성, 핵심 가치와 기업 정보를 소개합니다.",
            'lead'    => $site['slogan'],
            'eyebrow' => $site['sloganEn'],
        ], 'company_about', [
            'reg'         => $reg,
            'app'         => count($this->db['patents']) - $reg,
            'story_label' => $this->storyLabel(),
        ]);
    }

    public function history(): string
    {
        $site = $this->db['site'];

        return $this->page([
            'path'  => 'company/history.html',
            'group' => 'company',
            'item'  => 'history',
            'title' => '회사 연혁',
            'desc'  => "{$site['legalName']}(PLBNB)의 설립 이후 연혁과, 설립 이전부터 이어진 유산균 연구 이력을 연도별로 소개합니다.",
            'lead'  => '균주은행에서 시작된 연구가 기업으로 이어지기까지의 기록입니다.',
        ], 'company_history', [
            'story_label' => $this->storyLabel(),
        ]);
    }

    public function ceo(): string
    {
        $site = $this->db['site'];
        $ceo  = $this->db['company']['ceo'];

        return $this->page([
            'path'   => 'company/ceo.html',
            'group'  => 'company',
            'item'   => 'ceo',
            'title'  => '대표이사 소개',
            'desc'   => "{$site['legalName']} {$ceo['name']} 대표이사의 인사말, 학력, 주요 경력, 연구 분야와 수상 내역을 소개합니다.",
            'lead'   => '연구자가 직접 이끄는 프로바이오틱스 기업입니다.',
            'jsonld' => [[
                '@context'      => 'https://schema.org',
                '@type'         => 'Person',
                'name'          => $ceo['name'],
                'alternateName' => 'Yeonhee Lee',
                'jobTitle'      => $ceo['title'],
                'worksFor'      => ['@type' => 'Organization', 'name' => $site['legalName']],
                'alumniOf'      => ['서울대학교', 'University of California, Los Angeles'],
                'image'         => "{$site['baseUrl']}/{$ceo['photo']}",
            ]],
        ], 'company_ceo', [
            'ceo'         => $ceo,
            'story'       => $this->db['company']['story'],
            'story_label' => $this->storyLabel(),
        ]);
    }

    public function story(): string
    {
        $ceo         = $this->db['company']['ceo'];
        $story       = $this->db['company']['story'];
        $story_label = $this->storyLabel();
        $papers      = array_slice(array_values(array_filter(
            $this->db['achievements'],
            static fn (array $a) => $a['type'] === '연구 논문'
        )), 0, 5);

        return $this->page([
            'path'    => 'company/story.html',
            'group'   => 'company',
            'item'    => 'story',
            'title'   => $story_label,
            'h1'      => $story['title'],
            'desc'    => "{$ceo['name']} 대표의 30년 미생물 연구 이야기. 균주은행 운영, 유산균 기능 연구, 국제 표준 활동과 수상 내역을 소개합니다.",
            'lead'    => $story['lead'],
            'eyebrow' => $story_label,
            'ogType'  => 'article',
        ], 'company_story', [
            'ceo'    => $ceo,
            'story'  => $story,
            'papers' => $papers,
            'press'  => array_slice($this->db['media'], 0, 5),
        ]);
    }

    public function location(): string
    {
        $site = $this->db['site'];

        return $this->page([
            'path'  => 'company/location.html',
            'group' => 'company',
            'item'  => 'location',
            'title' => '오시는 길',
            'desc'  => "{$site['legalName']}(PLBNB) 오시는 길. {$site['address']}. 전화 {$site['tel']}.",
            'lead'  => '방문 전에 전화나 온라인 문의로 일정을 알려 주시면 안내해 드리겠습니다.',
        ], 'company_location', [
            'map_q' => rawurlencode($site['addressMapQuery']),
        ]);
    }

    /** 등록 특허 수 */
    private function countRegistered(): int
    {
        return count(array_filter($this->db['patents'], static fn (array $p) => $p['status'] === '등록'));
    }

    /** 메뉴의 「스토리」 항목 이름 (관리자가 바꿀 수 있다) */
    private function storyLabel(): string
    {
        return menu_label($this->db['site'], 'company', 'story');
    }
}
