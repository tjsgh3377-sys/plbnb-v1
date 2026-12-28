<?php
/**
 * 적용 제품 목록
 * @var array $db
 * @var array $strains_of 제품 id => 적용 균주 목록
 */
?>
<section>
  <ul class="productList">
<?php foreach ($db['products'] as $p): ?>
<?php $img_label = "{$p['company']} {$p['name']}"; ?>
    <li>
      <div class="product__img"><?= ! empty($p['image']) ? img_tag($p['image'], $img_label) : img_slot($img_label) ?></div>
      <div class="product__body">
        <p class="company"><?= esc($p['company']) ?> <span><?= esc($p['category']) ?></span></p>
        <h2><a href="@/business/products/<?= esc($p['id'], 'attr') ?>.html"><?= esc($p['name']) ?></a><?php if (! empty($p['nameEn'])): ?> <small><?= esc($p['nameEn']) ?></small><?php endif ?></h2>
        <dl>
          <div><dt>적용 균주</dt><dd><?php if ($strains_of[$p['id']]): ?><?php foreach ($strains_of[$p['id']] as $s): ?><a class="chip" href="@/business/strains/<?= esc($s['id'], 'attr') ?>.html"><?= esc($s['name']) ?></a><?php endforeach ?><?php else: ?>—<?php endif ?></dd></div>
          <div><dt>관련 연구·기술</dt><dd><?= esc($p['techText']) ?></dd></div>
        </dl>
        <div class="prodBtns">
          <a class="btn btn--line btn--sm" href="@/business/products/<?= esc($p['id'], 'attr') ?>.html" aria-label="<?= esc($p['name'], 'attr') ?> 상세보기">상세보기 <?= icon_arrow() ?></a>
<?php if (! empty($p['buyUrl'])): ?>
          <a class="btn btn--sm" href="<?= esc($p['buyUrl'], 'attr') ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= esc($p['name'], 'attr') ?> 구매하기 (새 창)">구매하기 <?= icon_arrow() ?></a>
<?php endif ?>
        </div>
      </div>
    </li>
<?php endforeach ?>
  </ul>
  <p class="note">제품명과 브랜드는 각 회사의 자산입니다. 제품의 구성과 판매 여부는 시점에 따라 달라질 수 있으며, 정확한 정보는 각 회사의 공식 안내를 확인해 주시기 바랍니다.</p>
</section>
<?= inquiry_cta('제품에 적용할 균주를 찾고 계신가요?', '제품 유형에 맞는 균주와 적용 연구를 안내해 드리겠습니다.', '적용 제품 관련 문의') ?>
