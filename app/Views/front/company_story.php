<?php
/**
 * 회사소개 > 스토리
 * @var array $site
 * @var array $ceo    = $company['ceo']
 * @var array $story  = $company['story']
 * @var array $papers 연구 논문 (최대 5건)
 * @var array $press  언론 보도 (최대 5건)
 */
?>
<article class="story">
  <header class="story__intro">
    <?= img_tag($ceo['photo'], $ceo['name'] . ' ' . $ceo['title'], '', 900, 1350) ?>
    <div>
      <p class="name"><strong><?= esc($ceo['name']) ?></strong> <?= esc($ceo['nameEn']) ?></p>
      <p><?= esc($site['legalName']) ?> <?= esc($ceo['title']) ?></p>
      <ul class="dotList"><?php foreach ($ceo['fields'] as $f): ?><li><?= esc($f) ?></li><?php endforeach ?></ul>
    </div>
  </header>
<?php foreach ($story['chapters'] as $n => $c): ?>
  <section class="chapter">
    <div class="chapter__head"><span class="no"><?= str_pad((string) ($n + 1), 2, '0', STR_PAD_LEFT) ?></span><p class="period"><?= esc($c['period']) ?></p><h2><?= esc($c['title']) ?></h2></div>
    <div class="chapter__body">
      <div class="prose"><?= paras($c['text']) ?></div>
<?php if (! empty($c['image'])): ?>
      <figure><?= img_tag($c['image'], $c['caption'] ?? '') ?><figcaption><?= esc($c['caption'] ?? '') ?></figcaption></figure>
<?php endif ?>
<?php if (isset($c['gallery'])): ?>
      <div class="gallery"><?php foreach ($c['gallery'] as $g): ?><figure><?= img_tag($g['image'], $g['caption'] ?? '') ?><figcaption><?= esc($g['caption'] ?? '') ?></figcaption></figure><?php endforeach ?></div>
<?php endif ?>
    </div>
  </section>
<?php endforeach ?>

  <section class="chapter chapter--list">
    <div class="chapter__head"><span class="no">★</span><p class="period">Awards</p><h2>주요 수상</h2></div>
    <div class="chapter__body"><dl class="cvList cvList--wide"><?php foreach ($ceo['awards'] as $c): ?><div><dt><?= esc($c['year']) ?></dt><dd><?= esc($c['text']) ?></dd></div><?php endforeach ?></dl></div>
  </section>

  <section class="chapter chapter--list">
    <div class="chapter__head"><span class="no">★</span><p class="period">Research</p><h2>대표 연구 성과</h2></div>
    <div class="chapter__body">
      <ul class="lineList"><?php foreach ($papers as $p): ?><li><a href="@/business/achievements/<?= esc($p['id'], 'attr') ?>.html"><span class="meta"><?= esc($p['year']) ?></span><span class="t"><?= esc($p['title']) ?></span><?= icon_arrow() ?></a></li><?php endforeach ?></ul>
      <div class="btnRow"><?= btn('@/business/achievements.html', '연구 성과 전체 보기', 'btn btn--line') ?><?= btn('@/business/patents.html', '특허 현황 보기', 'btn btn--line') ?></div>
    </div>
  </section>

  <section class="chapter chapter--list">
    <div class="chapter__head"><span class="no">★</span><p class="period">Press</p><h2>주요 언론 보도</h2></div>
    <div class="chapter__body">
      <ul class="lineList"><?php foreach ($press as $p): ?><li><a href="@/board/media/<?= esc($p['id'], 'attr') ?>.html"><span class="meta"><?= esc($p['press']) ?></span><span class="t"><?= esc($p['title']) ?></span><?= icon_arrow() ?></a></li><?php endforeach ?></ul>
      <div class="btnRow"><?= btn('@/board/media.html', '언론 보도 전체 보기', 'btn btn--line') ?></div>
    </div>
  </section>
</article>
