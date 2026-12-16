<?php
/**
 * 관리자 공통 레이아웃
 * @var string $title @var string $content @var array $menu @var array $types @var string $current
 */
$nav = static fn (string $href, string $label, string $key, string $badge = ''): string
    => '<li><a href="' . site_url($href) . '"' . ($current === $key ? ' class="on" aria-current="page"' : '') . '>' . esc($label) . $badge . '</a></li>';
?>
<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= esc($title) ?> | PLBNB 관리자</title>
<link rel="icon" href="<?= base_url('favicon.ico') ?>" sizes="any">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/orioncactus/pretendard@v1.3.9/dist/web/variable/pretendardvariable-dynamic-subset.min.css">
<link rel="stylesheet" href="<?= base_url('css/admin.css') ?>">
</head>
<body>
<header class="top">
  <a class="brand" href="<?= site_url('admin/dashboard') ?>"><img src="<?= base_url('images/logo.svg') ?>" alt="PLBNB" width="96" height="42"><span>관리자</span></a>
  <button type="button" class="navBtn" aria-controls="side" aria-expanded="false">메뉴</button>
  <div class="who">
    <a href="<?= base_url() ?>" target="_blank" rel="noopener">홈페이지 보기</a>
    <a href="<?= site_url('admin/account') ?>"><?= esc($adminName) ?></a>
    <a href="<?= site_url('admin/logout') ?>">로그아웃</a>
  </div>
</header>
<div class="wrap">
  <nav class="side" id="side" aria-label="관리자 메뉴">
    <ul><?= $nav('admin/dashboard', '대시보드', 'dashboard') ?></ul>
    <h2>회사소개</h2>
    <ul>
      <?= $nav('admin/company-info', '회사 정보 · 대표이사 · 스토리', 'company-info') ?>
      <?= $nav('admin/history', '회사 연혁', 'history') ?>
    </ul>
<?php foreach ($menu as $group => $keys): ?>
    <h2><?= esc($group) ?></h2>
    <ul><?php foreach ($keys as $k): ?><?= $nav('admin/content/' . $k, $types[$k]['label'], $k) ?><?php endforeach ?></ul>
<?php endforeach ?>
    <h2>운영</h2>
    <ul>
      <?= $nav('admin/inquiry', '온라인 문의', 'inquiry', $newInquiry ? ' <span class="badge">' . (int) $newInquiry . '</span>' : '') ?>
      <?= $nav('admin/setting', '홈페이지 기본 설정', 'setting') ?>
      <?= $nav('admin/account', '계정', 'account') ?>
    </ul>
  </nav>
  <main class="main">
    <h1><?= esc($title) ?></h1>
<?php if ($m = session()->getFlashdata('message')): ?>
    <p class="flash" role="status"><?= esc($m) ?></p>
<?php endif ?>
<?php $errs = $errors ?? (session()->getFlashdata('errors') ?? []); if ($errs): ?>
    <ul class="errors" role="alert"><?php foreach ((array) $errs as $e): ?><li><?= esc($e) ?></li><?php endforeach ?></ul>
<?php endif ?>
    <?= $content ?>
  </main>
</div>
<script src="<?= base_url('js/admin.js') ?>" defer></script>
</body>
</html>
