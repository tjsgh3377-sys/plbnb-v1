<?php
/**
 * 언론 보도 목록
 * @var array $db
 */
?>
<section data-list data-page-size="10">
  <form class="filterBar" role="search" aria-label="언론 보도 검색" onsubmit="return false">
    <div class="field"><label for="q-media">언론 보도 검색</label><input type="search" id="q-media" data-search placeholder="검색어를 입력하세요" autocomplete="off"></div>
    <p class="count" aria-live="polite">전체 <strong data-count></strong>건</p>
  </form>
  <ol class="mediaList">
<?php foreach ($db['media'] as $m): ?>
<?php
    $href = '@/board/media/' . esc($m['id'], 'attr') . '.html';
    $year = substr($m['date'], 0, 4);
    $day  = str_replace('-', '.', substr($m['date'], 5));
?>
    <li data-item data-text="<?= esc(mb_strtolower(implode(' ', [$m['title'], $m['press'], $m['summary']])), 'attr') ?>">
      <div class="media__date"><time datetime="<?= esc($m['date'], 'attr') ?>"><strong><?= esc($year) ?></strong><?= esc($day) ?></time></div>
      <div class="media__body">
<?php if (! empty($m['thumb'])): ?>
        <a class="media__thumb" href="<?= $href ?>" tabindex="-1" aria-hidden="true"><img src="@/<?= esc($m['thumb'], 'attr') ?>" alt="" loading="lazy"></a>
<?php endif ?>
        <p class="press"><?= esc($m['press']) ?></p>
        <h2><a href="<?= $href ?>"><?= esc($m['title']) ?></a></h2>
        <p class="sum"><?= esc($m['summary']) ?></p>
      </div>
      <div class="media__act"><?php if (! empty($m['url'])): ?><?= ext_link($m['url'], '기사 원문', 'btn btn--line btn--sm') ?><?php endif ?><a class="btn btn--line btn--sm" href="<?= $href ?>" aria-label="<?= esc($m['title'], 'attr') ?> 상세보기">상세보기 <?= icon_arrow() ?></a></div>
    </li>
<?php endforeach ?>
  </ol>
  <p class="listEmpty" data-empty hidden>검색 결과가 없습니다.</p><nav class="pager" data-pager aria-label="페이지 이동" hidden></nav>
  <p class="note">기사의 저작권은 각 언론사에 있으며, 이곳에는 요약과 원문 링크만 게시합니다.</p>
</section>
