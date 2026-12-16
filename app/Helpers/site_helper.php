<?php

/**
 * 프론트 뷰 공통 도우미.
 * 뷰 안에서 내부 주소는 '@/경로' 로 적는다. (예: href="@/company/about.html", src="@/images/logo.svg")
 * 페이지를 내보낼 때 '@/' 가 사이트 기본 주소로 바뀐다. — BaseController::page()
 */

if (! function_exists('fmt_date')) {
    /** 2026-06-01 → 2026.06.01 */
    function fmt_date(?string $d): string
    {
        return $d ? str_replace('-', '.', substr($d, 0, 10)) : '';
    }
}

if (! function_exists('icon_arrow')) {
    function icon_arrow(): string
    {
        return '<svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';
    }
}

if (! function_exists('icon_ext')) {
    function icon_ext(): string
    {
        return '<svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 4h6v6M20 4l-9 9M19 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1h5"/></svg>';
    }
}

if (! function_exists('btn')) {
    /** 내부 링크 버튼. $href 는 '@/...' 형식 */
    function btn(string $href, string $label, string $cls = 'btn'): string
    {
        return '<a class="' . $cls . '" href="' . $href . '">' . esc($label) . ' ' . icon_arrow() . '</a>';
    }
}

if (! function_exists('ext_link')) {
    /** 외부 링크 (새 창) */
    function ext_link(string $href, string $label, string $cls = 'btn btn--line'): string
    {
        return '<a class="' . $cls . '" href="' . esc($href, 'attr') . '" target="_blank" rel="noopener noreferrer">' . esc($label) . ' ' . icon_ext() . '<span class="sr-only">(새 창)</span></a>';
    }
}

if (! function_exists('paras')) {
    /** 문단 배열 → <p>…</p> */
    function paras(?array $arr): string
    {
        return implode("\n", array_map(static fn ($p) => '<p>' . esc($p) . '</p>', $arr ?? []));
    }
}

if (! function_exists('img_tag')) {
    function img_tag(string $src, string $alt, string $cls = '', ?int $w = null, ?int $h = null): string
    {
        return '<img class="' . $cls . '" src="@/' . esc($src, 'attr') . '" alt="' . esc($alt, 'attr') . '" loading="lazy"' . ($w ? ' width="' . $w . '" height="' . $h . '"' : '') . '>';
    }
}

if (! function_exists('img_slot')) {
    /** 이미지가 아직 없는 자리 */
    function img_slot(string $label, string $cls = ''): string
    {
        return '<div class="imgSlot ' . $cls . '" role="img" aria-label="' . esc($label, 'attr') . ' (이미지 준비 중)"><span>' . esc($label) . '</span><small>이미지 준비 중</small></div>';
    }
}

if (! function_exists('inquiry_cta')) {
    function inquiry_cta(string $title, string $text, string $type = ''): string
    {
        $href  = '@/support/contact.html' . ($type !== '' ? '?type=' . rawurlencode($type) : '');
        $label = $type !== '' ? esc($type) . '하기' : '온라인 문의하기';

        return '<section class="cta"><div><h2>' . esc($title) . '</h2><p>' . esc($text) . '</p></div>'
            . '<a class="btn btn--white" href="' . $href . '">' . $label . ' ' . icon_arrow() . '</a></section>';
    }
}

if (! function_exists('content_types')) {
    /** 관련 콘텐츠 표시 규칙: 종류별 제목·주소·표시 글 */
    function content_types(): array
    {
        return [
            'strains'      => ['label' => '관련 균주', 'url' => static fn ($i) => "@/business/strains/{$i['id']}.html", 'text' => static fn ($i) => "{$i['name']} · {$i['species']}"],
            'patents'      => ['label' => '관련 특허', 'url' => static fn ($i) => "@/business/patents/{$i['id']}.html", 'text' => static fn ($i) => "[{$i['status']}] {$i['title']}", 'sub' => static fn ($i) => "제 {$i['number']} 호"],
            'products'     => ['label' => '관련 적용 제품', 'url' => static fn ($i) => "@/business/products/{$i['id']}.html", 'text' => static fn ($i) => $i['name'], 'sub' => static fn ($i) => $i['company']],
            'achievements' => ['label' => '관련 연구 자료', 'url' => static fn ($i) => "@/business/achievements/{$i['id']}.html", 'text' => static fn ($i) => $i['title'], 'sub' => static fn ($i) => $i['source']],
            'media'        => ['label' => '관련 언론 보도', 'url' => static fn ($i) => "@/board/media/{$i['id']}.html", 'text' => static fn ($i) => $i['title'], 'sub' => static fn ($i) => $i['press'] . ' · ' . fmt_date($i['date'])],
            'columns'      => ['label' => '관련 연구 칼럼', 'url' => static fn ($i) => "@/board/column/{$i['id']}.html", 'text' => static fn ($i) => $i['title'], 'sub' => static fn ($i) => fmt_date($i['date'])],
            'cases'        => ['label' => '관련 협력 사례', 'url' => static fn ($i) => "@/partners/cases.html#{$i['id']}", 'text' => static fn ($i) => $i['title'], 'sub' => static fn ($i) => $i['partner']],
        ];
    }
}

if (! function_exists('related_block')) {
    /** 상세페이지 하단의 관련 콘텐츠 영역. $rel 은 rel_of() 결과 */
    function related_block(array $rel, ?array $order = null, string $title = '관련 콘텐츠'): string
    {
        $types  = content_types();
        $groups = '';
        foreach ($order ?? array_keys($types) as $t) {
            if (empty($rel[$t])) {
                continue;
            }
            $lis = '';
            foreach ($rel[$t] as $i) {
                $sub  = isset($types[$t]['sub']) ? '<span class="s">' . esc($types[$t]['sub']($i)) . '</span>' : '';
                $lis .= '<li><a href="' . $types[$t]['url']($i) . '"><span class="t">' . esc($types[$t]['text']($i)) . '</span>' . $sub . icon_arrow() . '</a></li>';
            }
            $groups .= '<div class="relGroup"><h3>' . $types[$t]['label'] . '</h3><ul class="relList">' . $lis . '</ul></div>';
        }

        return $groups === '' ? '' : '<section class="related" aria-labelledby="relTit"><h2 id="relTit" class="secTit">' . esc($title) . '</h2>' . $groups . '</section>';
    }
}

if (! function_exists('rel_of')) {
    /** 연결된 콘텐츠. 예: rel_of('strains', 'pl9988')['patents'] ?? [] */
    function rel_of(string $type, string $id): array
    {
        return service('content')->rel($type, $id);
    }
}

if (! function_exists('menu_label')) {
    /** 메뉴 이름 (관리자가 바꿀 수 있으므로 뷰에 직접 적지 않는다). 예: menu_label($site, 'company', 'story') */
    function menu_label(array $site, string $group, string $item): string
    {
        foreach ($site['menu'] ?? [] as $g) {
            if ($g['key'] === $group) {
                foreach ($g['items'] as $i) {
                    if ($i['key'] === $item) {
                        return $i['label'];
                    }
                }
            }
        }

        return '';
    }
}
