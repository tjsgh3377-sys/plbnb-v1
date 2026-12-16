<?php
/**
 * 주요 연구 분야
 * @var array $areas   연구 분야 (key, en, purpose, content, strains[], patentCount, paperCount)
 * @var array $ongoing 진행 중인 연구
 */
?>
<section>
  <ol class="areaList">
<?php foreach ($areas as $n => $a): ?>
    <li class="area" id="area-<?= $n + 1 ?>">
      <div class="area__head"><span class="no"><?= sprintf('%02d', $n + 1) ?></span><h2><?= esc($a['key']) ?></h2><p class="en"><?= esc($a['en']) ?></p></div>
      <div class="area__body">
        <dl>
          <div><dt>연구 목적</dt><dd><?= esc($a['purpose']) ?></dd></div>
          <div><dt>주요 연구 내용</dt><dd><?= esc($a['content']) ?></dd></div>
          <div><dt>관련 균주</dt><dd class="chips"><?php if ($a['strains']): ?><?php foreach ($a['strains'] as $s): ?><a class="chip" href="@/business/strains/<?= esc($s['id'], 'attr') ?>.html"><?= esc($s['name']) ?></a><?php endforeach ?><?php else: ?>—<?php endif ?></dd></div>
          <div><dt>관련 성과</dt><dd>특허 <?= $a['patentCount'] ?>건 · 논문 <?= $a['paperCount'] ?>편 <a class="textLink" href="@/business/strains.html?field=<?= rawurlencode($a['key']) ?>">이 분야 균주 보기 <?= icon_arrow() ?></a></dd></div>
        </dl>
      </div>
    </li>
<?php endforeach ?>
  </ol>
  <p class="note">위 내용은 세포·동물·인체 연구 단계의 결과를 소개한 것이며, 완제품의 효능이나 기능성 인정과는 구분됩니다.</p>
</section>
<section>
  <h2 class="secTit">진행 중인 연구</h2>
  <ul class="tagRow"><?php foreach ($ongoing as $o): ?><li><?= esc($o) ?></li><?php endforeach ?></ul>
</section>
<?= inquiry_cta('함께 연구할 주제가 있으신가요?', '연구 분야와 목적을 알려 주시면 담당자가 검토 후 연락드리겠습니다.', '공동 연구 문의') ?>
