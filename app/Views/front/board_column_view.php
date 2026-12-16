<?php
/**
 * 연구 칼럼 상세
 * @var array      $column
 * @var array      $references 참고 자료 [['label' => 제목, 'url' => 주소 또는 '']]
 * @var array      $rel        연결된 콘텐츠 (rel_of 결과)
 * @var array|null $next_post  다음 글 (더 최근 글)
 * @var array|null $prev_post  이전 글
 */
$c = $column;
?>
<article class="post">
  <p class="postMeta">최초 등록 <time datetime="<?= esc($c['date'], 'attr') ?>"><?= esc(fmt_date($c['date'])) ?></time><?php if (! empty($c['updated'])): ?> · 수정 <time datetime="<?= esc($c['updated'], 'attr') ?>"><?= esc(fmt_date($c['updated'])) ?></time><?php endif ?></p>
<?php if (! empty($c['thumb'])): ?>
  <figure><img src="@/<?= esc($c['thumb'], 'attr') ?>" alt="<?= esc($c['thumbAlt'], 'attr') ?>"></figure>
<?php endif ?>
  <div class="prose">
<?php foreach ($c['body'] as $b): ?>
<?php if (is_string($b)): ?>
<p><?= esc($b) ?></p>
<?php else: ?>
<h2><?= esc($b['h']) ?></h2>
<?php endif ?>
<?php endforeach ?>
  </div>
<?php if ($references): ?>
  <div class="files"><h2>참고 자료</h2><ul><?php foreach ($references as $r): ?><li><?php if ($r['url'] !== ''): ?><a href="<?= esc($r['url'], 'attr') ?>" target="_blank" rel="noopener noreferrer"><?= esc($r['label']) ?></a><?php else: ?><?= esc($r['label']) ?><?php endif ?></li><?php endforeach ?></ul></div>
<?php endif ?>
</article>
<?= related_block($rel, ['strains', 'patents', 'products', 'achievements', 'media']) ?>
<nav class="prevNext" aria-label="이전 글, 다음 글">
<?php if ($next_post): ?>
  <a href="@/board/column/<?= esc($next_post['id'], 'attr') ?>.html"><span>다음 글</span><strong><?= esc($next_post['title']) ?></strong></a>
<?php else: ?>
  <span class="none"><span>다음 글</span>다음 글이 없습니다.</span>
<?php endif ?>
<?php if ($prev_post): ?>
  <a href="@/board/column/<?= esc($prev_post['id'], 'attr') ?>.html"><span>이전 글</span><strong><?= esc($prev_post['title']) ?></strong></a>
<?php else: ?>
  <span class="none"><span>이전 글</span>이전 글이 없습니다.</span>
<?php endif ?>
</nav>
<div class="detailFoot"><a class="btn btn--line" href="@/board/column.html">연구 칼럼 목록으로</a></div>
