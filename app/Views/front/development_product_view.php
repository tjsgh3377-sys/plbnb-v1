<?php
/**
 * 적용 제품 상세
 * @var array $site
 * @var array $product
 * @var array $rel     연결된 콘텐츠 (rel_of 결과)
 */
$p         = $product;
$strains   = $rel['strains'] ?? [];
$img_label = "{$p['company']} {$p['name']}";
?>
<section class="split">
  <div class="split__media"><?= ! empty($p['image']) ? img_tag($p['image'], $img_label) : img_slot($img_label, 'imgSlot--lg') ?></div>
  <div class="split__text">
    <h2 class="secTit">제품 정보</h2>
    <dl class="infoTable infoTable--stack">
      <div><dt>제품명</dt><dd><?= esc($p['name']) ?></dd></div>
      <div><dt><?= ! empty($p['own']) ? '제조·판매' : '고객사' ?></dt><dd><?= esc($p['company']) ?></dd></div>
      <div><dt>분류</dt><dd><?= esc($p['category']) ?></dd></div>
      <div><dt>적용 균주</dt><dd><?php if ($strains): ?><?php foreach ($strains as $s): ?><a class="chip" href="@/business/strains/<?= esc($s['id'], 'attr') ?>.html"><?= esc($s['name']) ?> · <?= esc($s['species']) ?></a><?php endforeach ?><?php else: ?>—<?php endif ?></dd></div>
      <div><dt>적용 기술</dt><dd><?= esc($p['techText']) ?></dd></div>
    </dl>
<?php if (! empty($p['buyUrl']) || ! empty($p['officialUrl'])): ?>
    <div class="btnRow">
<?php if (! empty($p['buyUrl'])): ?>
      <a class="btn" href="<?= esc($p['buyUrl'], 'attr') ?>" target="_blank" rel="noopener noreferrer">구매하기 <?= icon_arrow() ?><span class="sr-only">(새 창)</span></a>
<?php endif ?>
<?php if (! empty($p['officialUrl'])): ?>
      <?= ext_link($p['officialUrl'], '공식 제품 페이지') ?>
<?php endif ?>
    </div>
<?php endif ?>
  </div>
</section>
<?php if (empty($p['own'])): ?>
<p class="note">이 제품은 <?= esc($p['company']) ?>의 제품입니다. <?= esc($site['name']) ?>는 균주와 관련 기술을 제공했으며, 완제품의 개발·제조·판매는 <?= esc($p['company']) ?>가 수행합니다.</p>
<?php endif ?>
<?= related_block($rel, ['strains', 'patents', 'media', 'achievements', 'cases', 'columns']) ?>
<div class="detailFoot"><a class="btn btn--line" href="@/business/products.html">적용 제품 목록으로</a></div>
