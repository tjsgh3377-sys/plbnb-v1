<?php
/**
 * 균주 정보 목록
 * @var array $db
 * @var array $rel_counts 균주 id => ['patents' => 관련 특허 수, 'products' => 적용 제품 수]
 */
?>
<section data-list>
  <form class="filterBar" role="search" aria-label="균주 검색" onsubmit="return false">
    <div class="field">
      <label for="q-strain">균주명 검색</label>
      <input type="search" id="q-strain" data-search placeholder="예: PL9988, fermentum" autocomplete="off">
    </div>
    <div class="field">
      <label for="f-cat">균주 분류</label>
      <select id="f-cat" data-filter="cat"><option value="">전체</option><?php foreach ($db['strainMeta']['categories'] as $o): ?><option><?= esc($o) ?></option><?php endforeach ?></select>
    </div>
    <div class="field">
      <label for="f-field">연구 분야</label>
      <select id="f-field" data-filter="field"><option value="">전체</option><?php foreach ($db['strainMeta']['fields'] as $o): ?><option><?= esc($o) ?></option><?php endforeach ?></select>
    </div>
    <p class="count" aria-live="polite">전체 <strong data-count><?= count($db['strains']) ?></strong>종</p>
  </form>
  <ul class="strainList">
<?php foreach ($db['strains'] as $s): ?>
    <li data-item data-text="<?= esc(mb_strtolower(implode(' ', [$s['name'], $s['species'], $s['speciesKo'], $s['formerName'], $s['code']])), 'attr') ?>" data-cat="<?= esc($s['category'], 'attr') ?>" data-field="<?= esc(implode('|', $s['fields']), 'attr') ?>">
      <a href="@/business/strains/<?= esc($s['id'], 'attr') ?>.html">
        <div class="strain__name"><strong><?= esc($s['name']) ?></strong><em><?= esc($s['species']) ?></em><span><?= esc($s['speciesKo']) ?></span></div>
        <div class="strain__body">
          <p><?= esc($s['summary']) ?></p>
          <p class="chips"><?php foreach ($s['fields'] as $f): ?><span class="chip"><?= esc($f) ?></span><?php endforeach ?></p>
        </div>
        <dl class="strain__meta"><div><dt>관련 특허</dt><dd><?= $rel_counts[$s['id']]['patents'] ?>건</dd></div><div><dt>적용 제품</dt><dd><?= $rel_counts[$s['id']]['products'] ?>건</dd></div></dl>
        <span class="go">상세보기 <?= icon_arrow() ?></span>
      </a>
    </li>
<?php endforeach ?>
  </ul>
  <p class="listEmpty" data-empty hidden>조건에 맞는 항목이 없습니다. 검색어나 분류를 바꿔 보세요.</p>
  <p class="note">공개된 균주는 보유 균주의 일부입니다. 균주별 연구 내용은 세포·동물·인체 연구 단계의 결과이며, 완제품의 효능이나 기능성 인정과는 구분됩니다.</p>
</section>
<?= inquiry_cta('균주 공급을 검토하고 계신가요?', '용도와 제형을 알려 주시면 적합한 균주를 안내해 드리겠습니다.', '균주 공급 문의') ?>
