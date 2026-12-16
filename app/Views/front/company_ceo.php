<?php
/**
 * 회사소개 > 대표이사 소개
 * @var array  $site
 * @var array  $company
 * @var array  $ceo         = $company['ceo']
 * @var array  $story       = $company['story']
 * @var string $story_label 메뉴의 「스토리」 항목 이름
 */
$co_ceo = $company['coCeo'] ?? null;
?>
<section class="profile">
  <figure class="profile__photo">
    <?= img_tag($ceo['photo'], $ceo['name'] . ' ' . $ceo['title'], '', 900, 1350) ?>
    <figcaption><strong><?= esc($ceo['name']) ?></strong> <?= esc($ceo['title']) ?><span><?= esc($ceo['nameEn']) ?></span></figcaption>
  </figure>
  <div class="profile__body">
    <h2 class="secTit">인사말</h2>
    <div class="prose"><?= paras($ceo['greeting']) ?></div>
    <p class="sign"><?= esc($site['legalName']) ?> <?= esc($ceo['title']) ?> <strong><?= esc($ceo['name']) ?></strong></p>
  </div>
</section>

<section class="cvGrid">
  <div>
    <h2 class="secTit">학력</h2>
    <ul class="dotList"><?php foreach ($ceo['education'] as $e): ?><li><?= esc($e) ?></li><?php endforeach ?></ul>
    <h2 class="secTit">연구 분야</h2>
    <ul class="dotList"><?php foreach ($ceo['fields'] as $e): ?><li><?= esc($e) ?></li><?php endforeach ?></ul>
  </div>
  <div>
    <h2 class="secTit">주요 경력</h2>
    <dl class="cvList"><?php foreach ($ceo['career'] as $c): ?><div><dt><?= esc($c['period']) ?></dt><dd><?= esc($c['text']) ?></dd></div><?php endforeach ?></dl>
  </div>
</section>

<section>
  <h2 class="secTit">수상 실적</h2>
  <dl class="cvList cvList--wide"><?php foreach ($ceo['awards'] as $c): ?><div><dt><?= esc($c['year']) ?></dt><dd><?= esc($c['text']) ?></dd></div><?php endforeach ?></dl>
</section>
<?php if (! empty($co_ceo)): ?>

<section>
  <h2 class="secTit"><?= esc($co_ceo['title']) ?></h2>
  <dl class="infoTable">
    <div><dt>성명</dt><dd><strong><?= esc($co_ceo['name']) ?></strong> <span class="sub"><?= esc($co_ceo['since']) ?></span></dd></div>
    <div><dt>학력</dt><dd><?= implode('<br>', array_map(static fn ($e) => esc($e), $co_ceo['education'])) ?></dd></div>
  </dl>
</section>
<?php endif ?>

<section class="cta">
  <div><h2><?= esc($story_label) ?></h2><p><?= esc($story['lead']) ?></p></div>
  <a class="btn btn--white" href="@/company/story.html"><?= esc($story_label) ?> 보기 <?= icon_arrow() ?></a>
</section>
