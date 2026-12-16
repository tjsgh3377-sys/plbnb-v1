<?php
/**
 * 공지사항 목록
 * @var array $db
 */
$notices = $db['notices'];
$total   = count($notices);
?>
<?php if ($notices): ?>
<section data-list data-page-size="10">
  <form class="filterBar" role="search" aria-label="공지사항 검색" onsubmit="return false">
    <div class="field"><label for="q-notice">공지사항 검색</label><input type="search" id="q-notice" data-search placeholder="검색어를 입력하세요" autocomplete="off"></div>
    <p class="count" aria-live="polite">전체 <strong data-count></strong>건</p>
  </form>
  <table class="boardTable">
    <caption class="sr-only">공지사항 목록: 번호, 제목, 첨부, 등록일</caption>
    <thead><tr><th scope="col" class="c-no">번호</th><th scope="col">제목</th><th scope="col" class="c-file">첨부</th><th scope="col" class="c-date">등록일</th></tr></thead>
    <tbody>
<?php foreach ($notices as $i => $n): ?>
      <tr data-item data-text="<?= esc(mb_strtolower($n['title']), 'attr') ?>"<?= ! empty($n['pinned']) ? ' class="pinned"' : '' ?>>
        <td class="c-no"><?php if (! empty($n['pinned'])): ?><span class="badge badge--reg">공지</span><?php else: ?><?= $total - $i ?><?php endif ?></td>
        <td class="c-tit"><a href="@/board/notice/<?= esc($n['id'], 'attr') ?>.html"><?= esc($n['title']) ?></a></td>
        <td class="c-file"><?php if (! empty($n['files'])): ?><span aria-label="첨부파일 <?= count($n['files']) ?>개">📎 <?= count($n['files']) ?></span><?php else: ?><span class="sr-only">없음</span><?php endif ?></td>
        <td class="c-date"><time datetime="<?= esc($n['date'], 'attr') ?>"><?= esc(fmt_date($n['date'])) ?></time></td>
      </tr>
<?php endforeach ?>
    </tbody>
  </table>
  <p class="listEmpty" data-empty hidden>검색 결과가 없습니다.</p><nav class="pager" data-pager aria-label="페이지 이동" hidden></nav>
</section>
<?php else: ?>
<div class="boardEmpty"><p>등록된 공지사항이 없습니다.</p></div>
<?php endif ?>
