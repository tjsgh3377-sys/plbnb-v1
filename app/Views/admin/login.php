<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>로그인 | PLBNB 관리자</title>
<link rel="icon" href="<?= base_url('favicon.ico') ?>" sizes="any">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/orioncactus/pretendard@v1.3.9/dist/web/variable/pretendardvariable-dynamic-subset.min.css">
<link rel="stylesheet" href="<?= base_url('css/admin.css') ?>">
</head>
<body class="loginPage">
<main class="loginBox">
  <img src="<?= base_url('images/logo.svg') ?>" alt="PLBNB 주식회사 피엘비앤비" width="164" height="72">
  <h1>관리자 로그인</h1>
<?php if (! empty($error)): ?>
  <p class="errors" role="alert"><?= esc($error) ?></p>
<?php endif ?>
  <form method="post" action="<?= site_url('admin/login') ?>" autocomplete="off">
    <?= csrf_field() ?>
    <div class="field"><label for="login_id">아이디</label><input type="text" id="login_id" name="login_id" required autofocus autocomplete="username"></div>
    <div class="field"><label for="password">비밀번호</label><input type="password" id="password" name="password" required autocomplete="current-password"></div>
    <button type="submit" class="btn btn--primary btn--block">로그인</button>
  </form>
</main>
</body>
</html>
