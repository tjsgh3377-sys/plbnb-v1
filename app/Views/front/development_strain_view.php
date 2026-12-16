<?php
/**
 * 균주 상세
 * @var array $strain
 * @var array $rel    연결된 콘텐츠 (rel_of 결과)
 */
$s = $strain;
?>
<section>
  <h2 class="secTit">기본 정보</h2>
  <dl class="infoTable">
    <div><dt>균주명</dt><dd><?= esc($s['name']) ?></dd></div>
    <div><dt>학명</dt><dd><em><?= esc($s['species']) ?></em> (<?= esc($s['speciesKo']) ?>)<?php if (! empty($s['formerName'])): ?><br><span class="sub">이전 학명: <em><?= esc($s['formerName']) ?></em></span><?php endif ?></dd></div>
    <div><dt>균주 식별번호</dt><dd><?= esc($s['code']) ?></dd></div>
    <div><dt>균주 분류</dt><dd><?= esc($s['category']) ?></dd></div>
<?php if (! empty($s['origin'])): ?>
    <div><dt>분리원</dt><dd><?= esc($s['origin']) ?></dd></div>
<?php endif ?>
    <div><dt>연구 분야</dt><dd class="chips"><?php foreach ($s['fields'] as $f): ?><a class="chip" href="@/business/strains.html?field=<?= esc(rawurlencode($f), 'attr') ?>"><?= esc($f) ?></a><?php endforeach ?></dd></div>
  </dl>
</section>
<section>
  <h2 class="secTit">연구 내용</h2>
  <ul class="researchList"><?php foreach ($s['research'] as $t): ?><li><?= esc($t) ?></li><?php endforeach ?></ul>
<?php if (! empty($s['note'])): ?>
  <p class="note"><?= esc($s['note']) ?></p>
<?php endif ?>
</section>
<?= related_block($rel, ['patents', 'products', 'achievements', 'media', 'columns', 'cases']) ?>
<?= inquiry_cta("{$s['name']} 균주가 필요하신가요?", '공급 조건과 시료 제공은 문의를 통해 안내해 드립니다.', '균주 공급 문의') ?>
<div class="detailFoot"><a class="btn btn--line" href="@/business/strains.html">균주 정보 목록으로</a></div>
