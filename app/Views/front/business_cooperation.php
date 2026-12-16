<?php
/**
 * 협력 분야
 * @var array $coop 협력 방식 (title, type, text, flow[])
 */
?>
<section class="coopList">
<?php foreach ($coop as $n => $c): ?>
  <article class="coop">
    <div class="coop__head"><span class="no"><?= sprintf('%02d', $n + 1) ?></span><h2><?= esc($c['title']) ?></h2></div>
    <div class="coop__body">
      <p><?= esc($c['text']) ?></p>
      <ol class="flow" aria-label="<?= esc($c['title'], 'attr') ?> 진행 절차"><?php foreach ($c['flow'] as $f): ?><li><?= esc($f) ?></li><?php endforeach ?></ol>
      <a class="textLink" href="@/support/contact.html?type=<?= rawurlencode($c['type']) ?>"><?= esc($c['type']) ?> <?= icon_arrow() ?></a>
    </div>
  </article>
<?php endforeach ?>
</section>
<section>
  <h2 class="secTit">적용 산업</h2>
  <dl class="infoTable">
    <div><dt>건강기능식품</dt><dd>프로바이오틱스 제품용 기능성 균주 공급</dd></div>
    <div><dt>유제품</dt><dd>발효유 제품용 균주 공급</dd></div>
    <div><dt>화장품</dt><dd>유산균 배양액의 화장품 소재 적용 연구</dd></div>
    <div><dt>의약</dt><dd>유산균 연구 성과를 바탕으로 한 신약 공동 개발</dd></div>
    <div><dt>식품보존제</dt><dd>식품 보존 소재로의 유산균 적용</dd></div>
    <div><dt>축산사료</dt><dd>축산 사료용 유산균 적용</dd></div>
  </dl>
  <div class="btnRow"><?= btn('@/business/products.html', '적용 제품 보기', 'btn btn--line') ?><?= btn('@/partners/cases.html', '협력 사례 보기', 'btn btn--line') ?></div>
</section>
<?= inquiry_cta('사업 제휴를 검토하고 계신가요?', '협력 방식과 범위는 협의를 통해 정합니다. 편하게 문의해 주세요.', '사업 제휴 문의') ?>
