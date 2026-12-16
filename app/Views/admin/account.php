<?php /** @var array $user */ ?>
<form method="post" action="<?= site_url('admin/account') ?>" class="form" autocomplete="off">
  <?= csrf_field() ?>
  <div class="field"><span class="label">아이디</span><p><code><?= esc($user['login_id']) ?></code></p></div>
  <?= admin_field(['name', '이름', 'text', ['required' => true]], $user['name']) ?>
  <div class="field"><label for="current_password">현재 비밀번호 <span class="req" aria-hidden="true">*</span></label><input type="password" id="current_password" name="current_password" required autocomplete="current-password"></div>
  <div class="field"><label for="new_password">새 비밀번호</label><input type="password" id="new_password" name="new_password" minlength="10" autocomplete="new-password"><p class="help">바꿀 때만 입력하세요. 10자 이상.</p></div>
  <div class="field"><label for="new_password2">새 비밀번호 확인</label><input type="password" id="new_password2" name="new_password2" autocomplete="new-password"></div>
  <div class="actions"><button type="submit" class="btn btn--primary">저장</button></div>
</form>
