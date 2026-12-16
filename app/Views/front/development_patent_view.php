<?php
/**
 * 특허 상세
 * @var array $patent
 * @var array $rel    연결된 콘텐츠 (rel_of 결과)
 * @var bool  $is_reg 등록 특허 여부
 */
$p       = $patent;
$strains = $rel['strains'] ?? [];
?>
<section>
  <h2 class="secTit">특허 정보</h2>
  <dl class="infoTable">
    <div><dt>특허명</dt><dd><?= esc($p['title']) ?><?php if (! empty($p['titleEn'])): ?><br><span class="sub"><?= esc($p['titleEn']) ?></span><?php endif ?></dd></div>
    <div><dt>상태</dt><dd><span class="badge badge--<?= $is_reg ? 'reg' : 'app' ?>"><?= esc($p['status']) ?></span></dd></div>
    <div><dt><?= $is_reg ? '특허번호' : '출원번호' ?></dt><dd>제 <?= esc($p['number']) ?> 호</dd></div>
    <div><dt><?= $is_reg ? '등록일' : '출원일' ?></dt><dd><time datetime="<?= esc($p['date'], 'attr') ?>"><?= esc(fmt_date($p['date'])) ?></time></dd></div>
<?php if (! empty($p['appNumber'])): ?>
    <div><dt>출원번호</dt><dd>제 <?= esc($p['appNumber']) ?> 호 (<?= esc(fmt_date($p['appDate'])) ?> 출원)</dd></div>
<?php endif ?>
<?php if (! empty($p['holder'])): ?>
    <div><dt>특허권자</dt><dd><?= esc($p['holder']) ?> <span class="sub">(특허증 기재)</span></dd></div>
<?php endif ?>
    <div><dt>관련 균주</dt><dd><?php if ($strains): ?><?php foreach ($strains as $s): ?><a class="chip" href="@/business/strains/<?= esc($s['id'], 'attr') ?>.html"><?= esc($s['name']) ?></a><?php endforeach ?><?php else: ?><?= esc($p['strainText'] !== '' ? $p['strainText'] : '—') ?><?php endif ?></dd></div>
  </dl>
</section>
<section>
  <h2 class="secTit">특허 개요</h2>
  <p class="prose"><?= esc($p['summary']) ?></p>
</section>
<?php if (! empty($p['certImage'])): ?>
<section>
  <h2 class="secTit">특허증</h2>
  <figure class="cert">
    <button type="button" data-zoom="@/<?= esc($p['certImage'], 'attr') ?>" aria-label="특허증 크게 보기"><?= img_tag($p['certImage'], "특허 제 {$p['number']} 호 특허증", '', 1190, 1682) ?><span>크게 보기</span></button>
  </figure>
<?php if (! empty($p['certPdf'])): ?>
  <?php // 내부 파일 주소는 '@/' 가 그대로 남아야 하므로 ext_link() 대신 같은 마크업을 직접 적는다 ?>
  <div class="btnRow"><a class="btn btn--line" href="@/<?= esc($p['certPdf'], 'attr') ?>" target="_blank" rel="noopener noreferrer">특허증 PDF 열기 <?= icon_ext() ?><span class="sr-only">(새 창)</span></a></div>
<?php endif ?>
</section>
<?php endif ?>
<?= related_block($rel, ['strains', 'products', 'achievements', 'media', 'columns', 'cases']) ?>
<?php if (! empty($p['links'])): ?>
<section><h2 class="secTit">외부 자료</h2><div class="btnRow"><?php foreach ($p['links'] as $l): ?><?= ext_link($l['url'], $l['label']) ?><?php endforeach ?></div></section>
<?php endif ?>
<div class="detailFoot"><a class="btn btn--line" href="@/business/patents.html">특허 현황 목록으로</a></div>
