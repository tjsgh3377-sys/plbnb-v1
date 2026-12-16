<?php
/**
 * 공지사항 상세
 * @var array      $notice
 * @var array      $paragraphs 본문 문단 (문자열 배열)
 * @var array|null $next_post 다음 글 (더 최근 글)
 * @var array|null $prev_post 이전 글
 */
$n = $notice;
?>
<article class="post">
  <div class="prose"><?= paras($paragraphs) ?></div>
<?php if (! empty($n['files'])): ?>
  <div class="files"><h2>첨부파일</h2><ul><?php foreach ($n['files'] as $f): ?><li><a href="@/<?= esc($f['path'], 'attr') ?>" download><?= esc($f['label']) ?></a></li><?php endforeach ?></ul></div>
<?php endif ?>
</article>
<nav class="prevNext" aria-label="이전 글, 다음 글">
<?php if ($next_post): ?>
  <a href="@/board/notice/<?= esc($next_post['id'], 'attr') ?>.html"><span>다음 글</span><strong><?= esc($next_post['title']) ?></strong></a>
<?php else: ?>
  <span class="none"><span>다음 글</span>다음 글이 없습니다.</span>
<?php endif ?>
<?php if ($prev_post): ?>
  <a href="@/board/notice/<?= esc($prev_post['id'], 'attr') ?>.html"><span>이전 글</span><strong><?= esc($prev_post['title']) ?></strong></a>
<?php else: ?>
  <span class="none"><span>이전 글</span>이전 글이 없습니다.</span>
<?php endif ?>
</nav>
<div class="detailFoot"><a class="btn btn--line" href="@/board/notice.html">공지사항 목록으로</a></div>
