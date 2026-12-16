<?php
/**
 * 언론 보도 상세
 * @var array      $article
 * @var array      $rel       연결된 콘텐츠 (rel_of 결과)
 * @var array|null $next_post 다음 글 (더 최근 글)
 * @var array|null $prev_post 이전 글
 */
$m = $article;
?>
<article class="post">
  <dl class="infoTable">
    <div><dt>언론사</dt><dd><?= esc($m['press']) ?></dd></div>
    <div><dt>보도일</dt><dd><time datetime="<?= esc($m['date'], 'attr') ?>"><?= esc(fmt_date($m['date'])) ?></time></dd></div>
  </dl>
  <h2 class="secTit">기사 요약</h2>
  <p class="prose"><?= esc($m['summary']) ?></p>
<?php if (! empty($m['thumb'])): ?>
  <figure class="clip"><img src="@/<?= esc($m['thumb'], 'attr') ?>" alt="<?= esc($m['press'] . ' ' . fmt_date($m['date']), 'attr') ?> 지면 기사 미리보기" loading="lazy"><figcaption>지면 기사 미리보기 (저작권 보호를 위해 작은 크기로만 제공합니다)</figcaption></figure>
<?php endif ?>
<?php if (! empty($m['url'])): ?>
  <div class="btnRow"><?= ext_link($m['url'], '기사 원문 보기', 'btn') ?></div>
<?php else: ?>
  <p class="note">이 보도는 온라인 원문 링크가 확인되지 않아 요약만 제공합니다.</p>
<?php endif ?>
</article>
<?= related_block($rel, ['strains', 'patents', 'products', 'achievements', 'cases', 'columns']) ?>
<nav class="prevNext" aria-label="이전 글, 다음 글">
<?php if ($next_post): ?>
  <a href="@/board/media/<?= esc($next_post['id'], 'attr') ?>.html"><span>다음 글</span><strong><?= esc($next_post['title']) ?></strong></a>
<?php else: ?>
  <span class="none"><span>다음 글</span>다음 글이 없습니다.</span>
<?php endif ?>
<?php if ($prev_post): ?>
  <a href="@/board/media/<?= esc($prev_post['id'], 'attr') ?>.html"><span>이전 글</span><strong><?= esc($prev_post['title']) ?></strong></a>
<?php else: ?>
  <span class="none"><span>이전 글</span>이전 글이 없습니다.</span>
<?php endif ?>
</nav>
<div class="detailFoot"><a class="btn btn--line" href="@/board/media.html">언론 보도 목록으로</a></div>
