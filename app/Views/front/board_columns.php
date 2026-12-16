<?php
/**
 * 연구 칼럼 목록
 * @var array $db
 * @var array $site
 */
$columns = $db['columns'];
?>
<?php if ($columns): ?>
<section data-list data-page-size="9">
  <form class="filterBar" role="search" aria-label="연구 칼럼 검색" onsubmit="return false">
    <div class="field"><label for="q-column">연구 칼럼 검색</label><input type="search" id="q-column" data-search placeholder="검색어를 입력하세요" autocomplete="off"></div>
    <p class="count" aria-live="polite">전체 <strong data-count></strong>건</p>
  </form>
  <ul class="columnList">
<?php foreach ($columns as $c): ?>
    <li data-item data-text="<?= esc(mb_strtolower(implode(' ', [$c['title'], $c['summary'], $c['category']])), 'attr') ?>">
      <a href="@/board/column/<?= esc($c['id'], 'attr') ?>.html">
<?php if (! empty($c['thumb'])): ?>
        <span class="thumb"><img src="@/<?= esc($c['thumb'], 'attr') ?>" alt="" loading="lazy"></span>
<?php else: ?>
        <span class="thumb thumb--text" aria-hidden="true"><?= esc($c['category'] !== '' ? $c['category'] : '연구 칼럼') ?></span>
<?php endif ?>
        <span class="kind"><?= esc($c['category']) ?></span>
        <strong><?= esc($c['title']) ?></strong>
        <span class="sum"><?= esc($c['summary']) ?></span>
        <span class="meta"><?= esc($c['author'] !== '' ? $c['author'] : $site['name']) ?> · <time datetime="<?= esc($c['date'], 'attr') ?>"><?= esc(fmt_date($c['date'])) ?></time></span>
      </a>
    </li>
<?php endforeach ?>
  </ul>
  <p class="listEmpty" data-empty hidden>검색 결과가 없습니다.</p><nav class="pager" data-pager aria-label="페이지 이동" hidden></nav>
</section>
<?php else: ?>
<div class="boardEmpty"><p>연구 칼럼을 준비하고 있습니다. 유산균 연구 정보와 PLBNB의 연구 성과를 차례로 소개해 드리겠습니다.</p></div><div class="btnRow btnRow--center"><?= btn('@/business/achievements.html', '연구 성과 보기', 'btn btn--line') ?><?= btn('@/board/media.html', '언론 보도 보기', 'btn btn--line') ?></div>
<?php endif ?>
