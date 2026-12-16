<?php /** @var string $type @var array $def @var array $rows @var string $q @var bool $sortable */ ?>
<div class="toolbar">
  <form method="get" action="<?= site_url('admin/content/' . $type) ?>" role="search">
    <label class="sr-only" for="q">검색</label>
    <input type="search" id="q" name="q" value="<?= esc($q, 'attr') ?>" placeholder="제목 또는 식별자 검색">
    <button type="submit" class="btn">검색</button>
  </form>
  <a class="btn btn--primary" href="<?= site_url('admin/content/' . $type . '/create') ?>"><?= esc($def['label']) ?> 등록</a>
</div>
<?php if (! $rows): ?>
<p class="empty">등록된 항목이 없습니다.</p>
<?php else: ?>
<form method="post" action="<?= site_url('admin/content/' . $type . '/sort') ?>" id="sortForm">
  <?= csrf_field() ?>
  <table class="list">
    <thead><tr>
<?php if ($sortable): ?><th scope="col" class="c-sort">순서</th><?php endif ?>
      <th scope="col">제목</th><th scope="col">식별자</th><th scope="col">공개</th><th scope="col">수정일</th><th scope="col">관리</th>
    </tr></thead>
    <tbody<?= $sortable ? ' data-sortable' : '' ?>>
<?php foreach ($rows as $r): ?>
      <tr<?= $r['is_published'] ? '' : ' class="off"' ?>>
<?php if ($sortable): ?>
        <td class="c-sort"><input type="hidden" name="order[]" value="<?= (int) $r['id'] ?>">
          <button type="button" class="mv" data-move="up" aria-label="위로">▲</button><button type="button" class="mv" data-move="down" aria-label="아래로">▼</button></td>
<?php endif ?>
        <td><a href="<?= site_url('admin/content/' . $type . '/edit/' . $r['id']) ?>"><?= esc(mb_strimwidth((string) $r[$def['title']], 0, 90, '…')) ?></a></td>
        <td><code><?= esc($r['slug']) ?></code></td>
        <td><?= $r['is_published'] ? '공개' : '<span class="muted">비공개</span>' ?></td>
        <td><?= esc(substr((string) $r['updated_at'], 0, 10)) ?></td>
        <td class="acts">
          <a class="btn btn--sm" href="<?= site_url('admin/content/' . $type . '/edit/' . $r['id']) ?>">수정</a>
          <button type="submit" class="btn btn--sm" formaction="<?= site_url('admin/content/' . $type . '/toggle/' . $r['id']) ?>"><?= $r['is_published'] ? '비공개로' : '공개로' ?></button>
          <button type="submit" class="btn btn--sm btn--danger" formaction="<?= site_url('admin/content/' . $type . '/delete/' . $r['id']) ?>" data-confirm="이 항목을 삭제할까요?">삭제</button>
        </td>
      </tr>
<?php endforeach ?>
    </tbody>
  </table>
<?php if ($sortable): ?>
  <p><button type="submit" class="btn">순서 저장</button> <span class="muted">▲▼ 로 순서를 바꾼 뒤 저장하세요. 홈페이지에 이 순서대로 나옵니다.</span></p>
<?php endif ?>
</form>
<?php endif ?>
