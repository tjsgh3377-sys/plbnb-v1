<?php /** @var array $counts @var array $recent */ ?>
<section class="cards">
<?php foreach ($counts as $key => $c): ?>
  <a class="card" href="<?= site_url('admin/content/' . $key) ?>">
    <span class="label"><?= esc($c['label']) ?></span>
    <strong><?= (int) $c['total'] ?></strong>
    <span class="sub"><?= $c['hidden'] ? '비공개 ' . (int) $c['hidden'] . '건' : '모두 공개' ?></span>
  </a>
<?php endforeach ?>
</section>
<section>
  <h2>최근 문의</h2>
<?php if (! $recent): ?>
  <p class="empty">접수된 문의가 없습니다.</p>
<?php else: ?>
  <table class="list">
    <thead><tr><th scope="col">접수일</th><th scope="col">유형</th><th scope="col">기업명</th><th scope="col">제목</th><th scope="col">상태</th></tr></thead>
    <tbody>
<?php foreach ($recent as $r): ?>
      <tr>
        <td><?= esc(substr((string) $r['created_at'], 0, 16)) ?></td><td><?= esc($r['type']) ?></td><td><?= esc($r['company']) ?></td>
        <td><a href="<?= site_url('admin/inquiry/view/' . $r['id']) ?>"><?= esc($r['subject']) ?></a></td>
        <td><?= esc(\App\Controllers\Admin\Inquiry::STATUS[$r['status']] ?? $r['status']) ?></td>
      </tr>
<?php endforeach ?>
    </tbody>
  </table>
<?php endif ?>
  <p><a class="btn" href="<?= site_url('admin/inquiry') ?>">문의 전체 보기</a></p>
</section>
