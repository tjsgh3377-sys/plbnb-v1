<?php
/**
 * 공통 레이아웃 — 헤더·푸터·서브페이지 틀. 메뉴는 설정(site.menu)에서 읽는다.
 * @var array  $site
 * @var array  $page
 * @var string $body
 */
$isMain = ($page['type'] ?? 'sub') === 'main';
$group  = $page['group'] ?? '';
$item   = $page['item'] ?? '';
$shop   = $site['shop'];
$shopLink = static function (string $cls = '') use ($shop): string {
    return $shop['url'] !== ''
        ? '<a class="' . $cls . '" href="' . esc($shop['url'], 'attr') . '" target="_blank" rel="noopener noreferrer">' . esc($shop['label']) . ' ' . icon_ext() . '<span class="sr-only">(새 창)</span></a>'
        : '<a class="' . $cls . '" href="@/shop/index.html">' . esc($shop['label']) . '</a>';
};
$baseUrl  = rtrim($site['baseUrl'], '/');
$url      = preg_replace('#/index\.html$#', '/', $baseUrl . '/' . $page['path']);
$title    = $page['path'] === 'index.html' ? $page['title'] : $page['title'] . ' | ' . $site['name'] . ' ' . $site['legalName'];
$jsonld   = $page['jsonld'] ?? [];

// 서브페이지 틀 (서브 비주얼 · 현재 위치 · 서브메뉴)
$chrome = '';
if (! $isMain) {
    if ($group === 'support') {
        $g = $site['support'] + ['items' => []];
    } elseif ($group === 'shop') {
        $g = ['key' => 'shop', 'label' => $shop['label'], 'en' => 'Shop', 'visual' => $site['support']['visual'], 'items' => []];
    } else {
        $g = current(array_filter($site['menu'], static fn ($m) => $m['key'] === $group)) ?: $site['menu'][0];
    }
    $cur   = current(array_filter($g['items'], static fn ($i) => $i['key'] === $item)) ?: null;
    $crumb = $page['crumb'] ?? '';
    $trail = [['label' => '홈', 'href' => 'index.html']];
    $trail[] = (! empty($g['href']) && ($cur || $crumb !== '')) ? ['label' => $g['label'], 'href' => $g['href']] : ['label' => $g['label']];
    if ($cur) {
        $trail[] = $crumb !== '' ? ['label' => $cur['label'], 'href' => $cur['href']] : ['label' => $cur['label']];
    }
    if ($crumb !== '') {
        $trail[] = ['label' => $crumb];
    }
    $crumbs = '';
    foreach ($trail as $n => $t) {
        $crumbs .= $n === count($trail) - 1
            ? '<li aria-current="page">' . esc($t['label']) . '</li>'
            : '<li>' . (isset($t['href']) ? '<a href="@/' . $t['href'] . '">' . esc($t['label']) . '</a>' : esc($t['label'])) . '</li>';
    }
    $snb = '';
    if ($g['items']) {
        $lis = '';
        foreach ($g['items'] as $i) {
            $on   = $i['key'] === $item;
            $lis .= '<li' . ($on ? ' class="on"' : '') . '><a href="@/' . $i['href'] . '"' . ($on && $crumb === '' ? ' aria-current="page"' : '') . '>' . esc($i['label']) . '</a></li>';
        }
        $snb = '<nav class="snb" aria-label="' . esc($g['label'], 'attr') . ' 하위 메뉴"><ul>' . $lis . '</ul></nav>';
    }
    $chrome = '<div class="subVisual" style="background-image:url(\'@/' . $g['visual'] . '\')"><div class="inner"><p class="en">' . esc($g['en']) . '</p><p class="ko">' . esc($g['label']) . '</p></div></div>'
        . '<div class="subBar"><nav class="crumb" aria-label="현재 위치"><ol>' . $crumbs . '</ol></nav></div>' . $snb;
    $jsonld[] = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => array_map(
        static fn ($t, $n) => ['@type' => 'ListItem', 'position' => $n + 1, 'name' => $t['label']] + (isset($t['href']) ? ['item' => $baseUrl . '/' . $t['href']] : []),
        $trail, array_keys($trail)
    )];
}
?>
<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= esc($title) ?></title>
<meta name="description" content="<?= esc($page['desc'], 'attr') ?>">
<?php if (! empty($page['noindex'])): ?>
<meta name="robots" content="noindex">
<?php else: ?>
<link rel="canonical" href="<?= esc($url, 'attr') ?>">
<?php endif ?>
<meta property="og:type" content="<?= esc($page['ogType'] ?? 'website', 'attr') ?>">
<meta property="og:site_name" content="<?= esc($site['name'] . ' ' . $site['legalName'], 'attr') ?>">
<meta property="og:title" content="<?= esc($title, 'attr') ?>">
<meta property="og:description" content="<?= esc($page['desc'], 'attr') ?>">
<meta property="og:url" content="<?= esc($url, 'attr') ?>">
<meta property="og:image" content="<?= esc($baseUrl . '/' . (($page['ogImage'] ?? '') ?: 'images/og-default.png'), 'attr') ?>">
<meta property="og:locale" content="ko_KR">
<meta name="csrf-token" content="<?= csrf_hash() ?>">
<link rel="icon" href="@/favicon.ico" sizes="any">
<link rel="icon" type="image/png" sizes="32x32" href="@/images/favicon-32.png">
<link rel="apple-touch-icon" href="@/images/apple-touch-icon.png">
<link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/orioncactus/pretendard@v1.3.9/dist/web/variable/pretendardvariable-dynamic-subset.min.css">
<link rel="stylesheet" href="@/css/main.css">
<?php if (! $isMain): ?>
<link rel="stylesheet" href="@/css/sub.css">
<?php endif ?>
<?php foreach ($jsonld as $o): ?>
<script type="application/ld+json"><?= str_replace('<', '<', json_encode($o, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) ?></script>
<?php endforeach ?>
<?php if (! empty($page['redirect'])): ?>
<meta http-equiv="refresh" content="0; url=<?= esc($page['redirect'], 'attr') ?>">
<?php endif ?>
</head>
<body<?= ! empty($page['bodyClass']) ? ' class="' . esc($page['bodyClass'], 'attr') . '"' : '' ?>>
<a class="skip-link" href="#main">본문 바로가기</a>
<header id="header">
  <div class="inner">
    <a class="logo" href="@/index.html" aria-label="PLBNB 홈"><img src="@/images/logo.svg" alt="PLBNB 주식회사 피엘비앤비" width="164" height="72"></a>
    <nav id="gnb" aria-label="주 메뉴">
      <ul>
<?php foreach ($site['menu'] as $g): $gOn = $group === $g['key']; ?>
        <li<?= $gOn ? ' class="on"' : '' ?>>
          <a href="@/<?= $g['href'] ?>"<?= $gOn ? ' aria-current="true"' : '' ?>><?= esc($g['label']) ?></a>
          <ul class="dep2">
<?php foreach ($g['items'] as $i): ?>
            <li><a href="@/<?= $i['href'] ?>"<?= $gOn && $item === $i['key'] ? ' class="on" aria-current="page"' : '' ?>><?= esc($i['label']) ?></a></li>
<?php endforeach ?>
          </ul>
        </li>
<?php endforeach ?>
        <li class="shop<?= $group === 'shop' ? ' on' : '' ?>"><?= $shopLink() ?></li>
      </ul>
    </nav>
    <div class="util">
      <a class="contact-link" href="@/support/contact.html">온라인 문의</a>
      <button type="button" class="mobileMenuBtn" aria-label="전체 메뉴 열기" aria-expanded="false" aria-controls="mNav"><span></span><span></span><span></span></button>
    </div>
  </div>
  <div class="gnbBg" aria-hidden="true"></div>
</header>
<div class="mNav" id="mNav" hidden>
  <div class="mNavHead">
    <img src="@/images/logo.svg" alt="PLBNB 주식회사 피엘비앤비" width="120" height="53">
    <button type="button" class="mNavClose" aria-label="전체 메뉴 닫기"></button>
  </div>
  <nav aria-label="모바일 메뉴">
    <ul class="mNavList">
<?php foreach ($site['menu'] as $n => $g): $gOn = $group === $g['key']; ?>
      <li>
        <button type="button" class="mDep1" aria-expanded="<?= $gOn ? 'true' : 'false' ?>" aria-controls="mDep2-<?= $n ?>"><?= esc($g['label']) ?></button>
        <ul class="mDep2" id="mDep2-<?= $n ?>"<?= $gOn ? '' : ' hidden' ?>>
<?php foreach ($g['items'] as $i): ?>
          <li><a href="@/<?= $i['href'] ?>"<?= $gOn && $item === $i['key'] ? ' aria-current="page"' : '' ?>><?= esc($i['label']) ?></a></li>
<?php endforeach ?>
        </ul>
      </li>
<?php endforeach ?>
    </ul>
  </nav>
  <div class="mNavFoot">
    <a class="btn" href="@/support/contact.html">온라인 문의 <?= icon_arrow() ?></a>
    <?= $shopLink('btn btn--line') ?>
  </div>
</div>
<?= $chrome ?>

<?php if ($isMain): ?>
<main id="main"><?= $body ?></main>
<?php else: ?>
<main id="main" class="sub<?= ! empty($page['wide']) ? ' sub--wide' : '' ?>">
  <div class="pageHead">
<?php if (! empty($page['eyebrow'])): ?>
    <p class="eyebrow"><?= esc($page['eyebrow']) ?></p>
<?php endif ?>
    <h1><?= esc(($page['h1'] ?? '') ?: $page['title']) ?></h1>
<?php if (! empty($page['lead'])): ?>
    <p class="lead"><?= esc($page['lead']) ?></p>
<?php endif ?>
  </div>
  <?= $body ?>
</main>
<?php endif ?>

<footer id="footer">
  <div class="container">
    <div class="ftMain">
      <div class="ftLogo">
        <img src="@/images/logo.svg" alt="PLBNB 주식회사 피엘비앤비" width="150" height="66" loading="lazy">
        <p class="ftState"><?= esc($site['slogan']) ?></p>
        <p class="ftStateEn"><?= esc($site['sloganEn']) ?></p>
      </div>
      <nav class="ftNav" aria-label="사이트맵">
<?php foreach ($site['menu'] as $g): ?>
        <div>
          <h2><?= esc($g['label']) ?></h2>
          <ul><?php foreach ($g['items'] as $i): ?><li><a href="@/<?= $i['href'] ?>"><?= esc($i['label']) ?></a></li><?php endforeach ?></ul>
        </div>
<?php endforeach ?>
        <div>
          <h2>고객지원</h2>
          <ul>
            <li><a href="@/support/contact.html">온라인 문의</a></li>
            <li><?= $shopLink() ?></li>
            <li><a href="@/support/privacy.html">개인정보처리방침</a></li>
          </ul>
        </div>
      </nav>
    </div>
    <address class="ftAddr">
      <strong><?= esc($site['legalNameShort']) ?></strong> <span>대표 <?= esc($site['ceo']) ?></span> <span>사업자등록번호 <?= esc($site['bizNo']) ?></span><br>
      <span><?= esc($site['address']) ?></span> <span>TEL <a href="tel:<?= esc($site['tel'], 'attr') ?>"><?= esc($site['tel']) ?></a></span> <span>E-MAIL <a href="mailto:<?= esc($site['email'], 'attr') ?>"><?= esc($site['email']) ?></a></span>
    </address>
    <p class="ftCopy">COPYRIGHT © <?= esc($site['name']) ?>. ALL RIGHTS RESERVED.</p>
  </div>
  <a class="topBtn" href="#header" aria-label="맨 위로"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20V5M5 12l7-7 7 7"/></svg></a>
</footer>
<script src="@/js/main.js" defer></script>
<?php foreach ($page['scripts'] ?? [] as $s): ?>
<script src="@/js/<?= esc($s, 'attr') ?>" defer></script>
<?php endforeach ?>
</body>
</html>
