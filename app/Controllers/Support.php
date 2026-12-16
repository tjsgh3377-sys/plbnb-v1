<?php

namespace App\Controllers;

/**
 * 온라인 문의 · 개인정보처리방침 · 쇼핑몰 안내 · 이전 주소 연결
 */
class Support extends BaseController
{
    /** 온라인 문의 — support/contact.html */
    public function contact(): string
    {
        return $this->page([
            'path'    => 'support/contact.html',
            'group'   => 'support',
            'title'   => '온라인 문의',
            'scripts' => ['contact.js'],
            'desc'    => 'PLBNB 온라인 문의. 균주 공급, 공동 연구, 기술 협력, 적용 제품, 사업 제휴에 관한 문의를 접수합니다.',
            'lead'    => '균주 공급, 공동 연구, 기술 협력에 관한 문의를 남겨 주시면 담당자가 확인 후 연락드리겠습니다.',
        ], 'support_contact');
    }

    /** 개인정보처리방침 — support/privacy.html */
    public function privacy(): string
    {
        $site = $this->db['site'];

        return $this->page([
            'path'  => 'support/privacy.html',
            'group' => 'support',
            'title' => '개인정보처리방침',
            'desc'  => $site['legalName'] . '(PLBNB)의 개인정보처리방침. 수집 항목, 수집 목적, 보유 기간과 이용자의 권리를 안내합니다.',
            'lead'  => $site['legalName'] . '는 온라인 문의를 통해 수집한 개인정보를 아래와 같이 처리합니다.',
        ], 'support_privacy', ['pv' => $site['privacy'], 'effective_date' => str_replace('-', '.', ($site['privacy']['effectiveDate'] ?? '') ?: date('Y-m-d'))]);
    }

    /** 쇼핑몰 안내 — shop/index.html */
    public function shop(): string
    {
        $site     = $this->db['site'];
        $shop_url = (string) ($site['shop']['url'] ?? '');

        return $this->page([
            'path'    => 'shop/index.html',
            'group'   => 'shop',
            'title'   => $site['shop']['label'],
            'noindex' => $shop_url === '',
            'desc'    => $site['name'] . ' 공식 쇼핑몰 안내.',
            'lead'    => $shop_url !== '' ? '공식 쇼핑몰은 외부 사이트에서 운영됩니다.' : '공식 쇼핑몰을 준비하고 있습니다.',
        ], 'support_shop', ['shop_url' => $shop_url]);
    }

    /** 이전 주소 support/partners.html → 협력사 소개 */
    public function redirectPartners(): string
    {
        return $this->redirectPage('support/partners.html', '../partners/index.html', '협력사 소개');
    }

    /** 이전 주소 support/notice.html → 공지사항 */
    public function redirectNotice(): string
    {
        return $this->redirectPage('support/notice.html', '../board/notice.html', '공지사항');
    }

    /** 주소가 바뀐 페이지: 새 주소로 자동 이동(meta refresh) + 바로가기 버튼 */
    private function redirectPage(string $path, string $to, string $title): string
    {
        return $this->page([
            'path'     => $path,
            'group'    => 'support',
            'title'    => $title,
            'desc'     => $title . ' 페이지로 이동합니다.',
            'noindex'  => true,
            'redirect' => $to,
        ], 'support_redirect', ['to' => $to, 'title' => $title]);
    }
}
