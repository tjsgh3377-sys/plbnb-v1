<?php
/**
 * 특허 현황 목록
 * @var array $db
 * @var int   $reg_count    등록 특허 수
 * @var int   $app_count    출원 특허 수
 * @var array $strain_names 특허 id => 관련 균주 표기
 */
?>
<section data-list>
  <div class="tabs" role="group" aria-label="특허 상태 선택">
    <button type="button" class="on" data-tab="status" data-value="" aria-pressed="true">전체 <span><?= count($db['patents']) ?></span></button>
    <button type="button" data-tab="status" data-value="등록" aria-pressed="false">등록 특허 <span><?= $reg_count ?></span></button>
    <button type="button" data-tab="status" data-value="출원" aria-pressed="false">출원 <span><?= $app_count ?></span></button>
  </div>
  <form class="filterBar" role="search" aria-label="특허 검색" onsubmit="return false">
    <div class="field">
      <label for="q-patent">특허명 · 특허번호 · 관련 균주 검색</label>
      <input type="search" id="q-patent" data-search placeholder="예: 비타민, 10-2973622, PL186" autocomplete="off">
    </div>
    <p class="count" aria-live="polite">검색 결과 <strong data-count><?= count($db['patents']) ?></strong>건</p>
  </form>
  <ol class="patentList">
<?php foreach ($db['patents'] as $p): ?>
<?php
    $is_reg = $p['status'] === '등록';
    $names  = $strain_names[$p['id']];
    $text   = mb_strtolower(implode(' ', [$p['title'], $p['titleEn'], $p['number'], str_replace('-', '', $p['number']), $names]));
?>
    <li data-item data-status="<?= esc($p['status'], 'attr') ?>" data-text="<?= esc($text, 'attr') ?>">
      <span class="badge badge--<?= $is_reg ? 'reg' : 'app' ?>"><?= esc($p['status']) ?></span>
      <div class="patent__main">
        <h2><a href="@/business/patents/<?= esc($p['id'], 'attr') ?>.html"><?= esc($p['title']) ?></a></h2>
        <dl>
          <div><dt><?= $is_reg ? '특허번호' : '출원번호' ?></dt><dd>제 <?= esc($p['number']) ?> 호</dd></div>
          <div><dt><?= $is_reg ? '등록일' : '출원일' ?></dt><dd><time datetime="<?= esc($p['date'], 'attr') ?>"><?= esc(fmt_date($p['date'])) ?></time></dd></div>
          <div><dt>관련 균주</dt><dd><?= esc($names) ?></dd></div>
        </dl>
      </div>
      <a class="btn btn--line btn--sm" href="@/business/patents/<?= esc($p['id'], 'attr') ?>.html" aria-label="<?= esc($p['title'], 'attr') ?> 상세보기">상세보기 <?= icon_arrow() ?></a>
    </li>
<?php endforeach ?>
  </ol>
  <p class="listEmpty" data-empty hidden>조건에 맞는 항목이 없습니다. 검색어나 분류를 바꿔 보세요.</p>
  <p class="note">출원 정보는 공개 가능한 범위만 게시합니다. 권리 관계와 실시 조건은 문의해 주시기 바랍니다.</p>
</section>
<?= inquiry_cta('특허 기술의 활용을 검토하고 계신가요?', '기술이전과 기술 협력 방안을 안내해 드리겠습니다.', '기술 협력 문의') ?>
