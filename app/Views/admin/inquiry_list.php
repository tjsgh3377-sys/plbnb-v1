<?php /** @var array $rows @var array $statuses @var string $status */ ?>
<div class="toolbar">
  <nav class="tabs" aria-label="문의 상태">
    <a href="<?= site_url('admin/inquiry') ?>"<?= $status === '' ? ' class="on"' : '' ?>>전체</a>
<?php foreach ($statuses as $k => $l): ?>
    <a href="<?= site_url('admin/inquiry') . '?status=' . $k ?>"<?= $status === $k ? ' class="on"' : '' ?>><?= esc($l) ?></a>
<?php endforeach ?>
  </nav>
</div>
<?php if (! $rows): ?>
<p class="empty">문의가 없습니다.</p>
<?php else: ?>
<table class="list">
  <thead><tr><th scope="col">접수일</th><th scope="col">유형</th><th scope="col">기업명</th><th scope="col">담당자</th><th scope="col">제목</th><th scope="col">첨부</th><th scope="col">상태</th></tr></thead>
  <tbody>
<?php foreach ($rows as $r): ?>
    <tr<?= $r['status'] === 'new' ? ' class="new"' : '' ?>>
      <td><?= esc(substr((string) $r['created_at'], 0, 16)) ?></td><td><?= esc($r['type']) ?></td><td><?= esc($r['company']) ?></td><td><?= esc($r['name']) ?></td>
      <td><a href="<?= site_url('admin/inquiry/view/' . $r['id']) ?>"><?= esc($r['subject']) ?></a></td>
      <td><?= $r['file_path'] ? '있음' : '' ?></td><td><?= esc($statuses[$r['status']] ?? $r['status']) ?></td>
    </tr>
<?php endforeach ?>
  </tbody>
</table>
<?= $pager->links() ?>
<?php endif ?>
