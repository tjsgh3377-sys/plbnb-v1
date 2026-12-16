<?php
/**
 * 보유 기술
 * @var array $tech     보유 기술 (title, en, url?, text, points[])
 * @var array $process  연구개발 과정
 * @var array $services 연구 서비스
 */
?>
<section>
  <h2 class="secTit">연구개발 과정</h2>
  <ol class="process" aria-label="균주 연구개발 과정"><?php foreach ($process as $i => $p): ?><li><span><?= $i + 1 ?></span><?= esc($p) ?></li><?php endforeach ?></ol>
</section>
<section class="techList">
<?php foreach ($tech as $n => $t): $t_url = $t['url'] ?? ''; ?>
  <article class="tech">
    <div class="tech__head"><span class="no"><?= sprintf('%02d', $n + 1) ?></span><h2><?= esc($t['title']) ?></h2><p class="en"><?= esc($t['en']) ?></p></div>
    <div class="tech__body"><?php if ($t['text'] !== ''): ?><p><?= implode(' <br class="pcBr">', explode('|', esc($t['text']), 2)) ?></p><?php endif ?><?php if ($t_url !== ''): ?><p><a class="textLink" href="<?= esc($t_url, 'attr') ?>" target="_blank" rel="noopener noreferrer"><?= esc(preg_replace('#^https?://#', '', $t_url)) ?> <span class="sr-only">(새 창)</span></a></p><?php endif ?><ul class="dotList"><?php foreach ($t['points'] as $p): ?><li><?= esc($p) ?></li><?php endforeach ?></ul></div>
  </article>
<?php endforeach ?>
</section>
<section class="split split--rev">
  <div class="split__text">
    <h2 class="secTit">연구 서비스</h2>
    <p>기업과 연구기관을 대상으로 다음 서비스를 제공합니다. 세부 범위와 일정은 문의 시 안내해 드립니다.</p>
    <ul class="checkList"><?php foreach ($services as $s): ?><li><?= esc($s) ?></li><?php endforeach ?></ul>
    <div class="btnRow"><?= btn('@/business/cooperation.html', '협력 분야 보기') ?><?= btn('@/business/strains.html', '균주 정보 보기', 'btn btn--line') ?></div>
  </div>
  <div class="split__media"><?= img_tag('images/hero/molecule.jpg', '분자 구조 그래픽', '', 1200, 800) ?></div>
</section>
<?= inquiry_cta('분석·연구 서비스가 필요하신가요?', '필요한 항목을 알려 주시면 가능 여부와 절차를 안내해 드리겠습니다.', '기술 협력 문의') ?>
