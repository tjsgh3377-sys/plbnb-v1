<?php
/**
 * 기타 연구 성과 목록
 * @var array $db
 * @var array $type_counts 분류 이름 => 항목 수 (항목이 있는 분류만, 설정 순서대로)
 */
?>
<section data-list>
  <div class="tabs" role="group" aria-label="연구 성과 분류 선택">
    <button type="button" class="on" data-tab="type" data-value="" aria-pressed="true">전체 <span><?= count($db['achievements']) ?></span></button>
<?php foreach ($type_counts as $t => $n): ?>
    <button type="button" data-tab="type" data-value="<?= esc($t, 'attr') ?>" aria-pressed="false"><?= esc($t) ?> <span><?= $n ?></span></button>
<?php endforeach ?>
  </div>
  <ol class="achList">
<?php foreach ($db['achievements'] as $a): ?>
    <li data-item data-type="<?= esc($a['type'], 'attr') ?>" data-text="<?= esc(mb_strtolower(implode(' ', [$a['title'], $a['source']])), 'attr') ?>">
      <span class="year"><?= esc($a['year']) ?></span>
      <div>
        <p class="kind"><?= esc($a['type']) ?></p>
        <h2><a href="@/business/achievements/<?= esc($a['id'], 'attr') ?>.html"><?= esc($a['title']) ?></a></h2>
<?php if (! empty($a['source'])): ?>
        <p class="src"><?= esc($a['source']) ?></p>
<?php endif ?>
      </div>
      <a class="btn btn--line btn--sm" href="@/business/achievements/<?= esc($a['id'], 'attr') ?>.html" aria-label="<?= esc($a['title'], 'attr') ?> 상세보기">상세보기 <?= icon_arrow() ?></a>
    </li>
<?php endforeach ?>
  </ol>
  <p class="listEmpty" data-empty hidden>조건에 맞는 항목이 없습니다. 검색어나 분류를 바꿔 보세요.</p>
</section>
