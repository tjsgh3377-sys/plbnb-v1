<?php /** @var array $row @var array $statuses */ ?>
<dl class="detail">
  <div><dt>접수일</dt><dd><?= esc($row['created_at']) ?></dd></div>
  <div><dt>문의 유형</dt><dd><?= esc($row['type']) ?></dd></div>
  <div><dt>기업명</dt><dd><?= esc($row['company']) ?></dd></div>
  <div><dt>담당자명</dt><dd><?= esc($row['name']) ?></dd></div>
  <div><dt>연락처</dt><dd><a href="tel:<?= esc($row['phone'], 'attr') ?>"><?= esc($row['phone']) ?></a></dd></div>
  <div><dt>이메일</dt><dd><a href="mailto:<?= esc($row['email'], 'attr') ?>"><?= esc($row['email']) ?></a></dd></div>
  <div><dt>제목</dt><dd><?= esc($row['subject']) ?></dd></div>
  <div><dt>내용</dt><dd class="pre"><?= esc($row['message']) ?></dd></div>
  <div><dt>첨부파일</dt><dd><?= $row['file_path'] ? '<a href="' . site_url('admin/inquiry/file/' . $row['id']) . '">' . esc($row['file_name'] ?: '첨부파일') . ' 내려받기</a>' : '없음' ?></dd></div>
  <div><dt>개인정보 동의</dt><dd><?= esc($row['agreed_at']) ?></dd></div>
</dl>
<form method="post" action="<?= site_url('admin/inquiry/update/' . $row['id']) ?>" class="form">
  <?= csrf_field() ?>
  <div class="field"><label for="status">처리 상태</label>
    <select id="status" name="status"><?php foreach ($statuses as $k => $l): ?><option value="<?= $k ?>"<?= $row['status'] === $k ? ' selected' : '' ?>><?= esc($l) ?></option><?php endforeach ?></select></div>
  <div class="field"><label for="memo">처리 메모 (방문자에게 보이지 않습니다)</label><textarea id="memo" name="memo" rows="4"><?= esc((string) $row['memo']) ?></textarea></div>
  <div class="actions">
    <button type="submit" class="btn btn--primary">저장</button>
    <a class="btn" href="<?= site_url('admin/inquiry') ?>">목록으로</a>
    <button type="submit" class="btn btn--danger" formaction="<?= site_url('admin/inquiry/delete/' . $row['id']) ?>" data-confirm="이 문의와 첨부파일을 완전히 삭제할까요? 되돌릴 수 없습니다.">삭제</button>
  </div>
</form>
