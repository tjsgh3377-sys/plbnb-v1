<?php
/**
 * 기타 연구 성과 상세
 * @var array $achievement
 * @var array $rel         연결된 콘텐츠 (rel_of 결과)
 */
$a        = $achievement;
$is_paper = $a['type'] === '연구 논문';
?>
<section>
  <dl class="infoTable">
    <div><dt>분류</dt><dd><?= esc($a['type']) ?></dd></div>
    <div><dt>연도</dt><dd><?= esc($a['year']) ?></dd></div>
<?php if (! empty($a['source'])): ?>
    <div><dt><?= $is_paper ? '게재지' : '기관' ?></dt><dd><?= esc($a['source']) ?></dd></div>
<?php endif ?>
  </dl>
</section>
<section>
  <h2 class="secTit">내용</h2>
  <p class="prose"><?= esc($a['summary']) ?></p>
  <?php // 첨부 파일은 내부 주소('@/')가 그대로 남아야 하므로 ext_link() 대신 같은 마크업을 직접 적는다 ?>
  <div class="btnRow"><?php if (! empty($a['url'])): ?><?= ext_link($a['url'], $is_paper ? '논문 원문 보기' : '관련 자료 보기') ?><?php endif ?><?php foreach ($a['files'] as $f): ?><a class="btn btn--line" href="@/<?= esc($f['path'], 'attr') ?>" target="_blank" rel="noopener noreferrer"><?= esc($f['label']) ?> <?= icon_ext() ?><span class="sr-only">(새 창)</span></a><?php endforeach ?></div>
</section>
<?= related_block($rel, ['strains', 'patents', 'products', 'media', 'columns']) ?>
<div class="detailFoot"><a class="btn btn--line" href="@/business/achievements.html">연구 성과 목록으로</a></div>
