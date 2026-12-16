<?php
/**
 * 협력 사례
 * @var array $db
 */
?>
<section class="caseList">
<?php foreach ($db['cases'] as $n => $c): $r = rel_of('cases', $c['id']); ?>
  <article class="case" id="<?= esc($c['id'], 'attr') ?>">
    <header><span class="no">CASE <?= sprintf('%02d', $n + 1) ?></span><h2><?= esc($c['title']) ?></h2><p><?= esc($c['partner']) ?> · <?= esc($c['year']) ?></p></header>
    <dl>
      <div><dt>협력 배경</dt><dd><?= esc($c['background']) ?></dd></div>
      <div><dt>협력 내용</dt><dd><?= esc($c['content']) ?></dd></div>
      <div><dt>협력 성과</dt><dd><?= esc($c['result']) ?></dd></div>
<?php if (! empty($r['strains'])): ?>
      <div><dt>관련 균주</dt><dd><?php foreach ($r['strains'] as $s): ?><a class="chip" href="@/business/strains/<?= esc($s['id'], 'attr') ?>.html"><?= esc($s['name']) ?></a><?php endforeach ?></dd></div>
<?php endif ?>
<?php if (! empty($r['products'])): ?>
      <div><dt>관련 적용 제품</dt><dd><?php foreach ($r['products'] as $s): ?><a class="chip" href="@/business/products/<?= esc($s['id'], 'attr') ?>.html"><?= esc($s['company']) ?> <?= esc($s['name']) ?></a><?php endforeach ?></dd></div>
<?php endif ?>
<?php if (! empty($r['patents'])): ?>
      <div><dt>관련 특허</dt><dd><?php foreach ($r['patents'] as $s): ?><a class="chip" href="@/business/patents/<?= esc($s['id'], 'attr') ?>.html">제 <?= esc($s['number']) ?> 호</a><?php endforeach ?></dd></div>
<?php endif ?>
<?php if (! empty($r['media'])): ?>
      <div><dt>관련 보도</dt><dd><?php foreach ($r['media'] as $i => $s): ?><?= $i > 0 ? '<br>' : '' ?><a class="textLink" href="@/board/media/<?= esc($s['id'], 'attr') ?>.html"><?= esc($s['press']) ?> · <?= esc($s['title']) ?> <?= icon_arrow() ?></a><?php endforeach ?></dd></div>
<?php endif ?>
    </dl>
  </article>
<?php endforeach ?>
</section>
<?= inquiry_cta('함께 만들 다음 사례를 기다립니다.', '협력 방식과 범위는 협의를 통해 정합니다.', '사업 제휴 문의') ?>
