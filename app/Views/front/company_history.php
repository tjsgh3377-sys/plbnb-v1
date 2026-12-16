<?php
/**
 * 회사소개 > 회사 연혁
 * @var array  $site
 * @var array  $company
 * @var string $story_label 메뉴의 「스토리」 항목 이름
 */
?>
<section>
  <h2 class="secTit"><?= esc($site['legalNameShort']) ?> 연혁</h2>
  <ol class="timeline">
<?php foreach ($company['history'] as $y): ?>
    <li>
      <h3 class="year"><?= esc($y['year']) ?></h3>
      <ul><?php foreach ($y['items'] as $i): ?><li><?php if (! empty($i['month'])): ?><span class="mon"><?= esc($i['month']) ?>월</span><?php endif ?><span class="tag tag--<?= esc($i['tag'], 'attr') ?>"><?= esc($i['tag']) ?></span><?= esc($i['text']) ?></li><?php endforeach ?></ul>
    </li>
<?php endforeach ?>
  </ol>
</section>
<section>
  <h2 class="secTit">설립 이전의 연구 이력</h2>
  <p class="secLead">PLBNB의 균주와 기술은 회사 설립 이전부터 이어진 연구에서 비롯되었습니다.</p>
  <ol class="timeline timeline--plain">
<?php foreach ($company['heritage'] as $y): ?>
    <li><h3 class="year"><?= esc($y['year']) ?></h3><ul><li><?= esc($y['text']) ?></li></ul></li>
<?php endforeach ?>
  </ol>
  <div class="btnRow"><?= btn('@/company/story.html', $story_label . ' 보기') ?><?= btn('@/business/achievements.html', '연구 성과 보기', 'btn btn--line') ?></div>
</section>
