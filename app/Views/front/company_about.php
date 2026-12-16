<?php
/**
 * 회사소개 > 회사 개요
 * @var array  $db
 * @var array  $site
 * @var array  $company
 * @var int    $reg         등록 특허 수
 * @var int    $app         출원 특허 수
 * @var string $story_label 메뉴의 「스토리」 항목 이름
 */
?>
<section class="split">
  <div class="split__text">
    <h2 class="secTit">연구에서 출발한 기업</h2>
    <p><?= esc($site['legalName']) ?>는 미생물 학자가 30년 넘게 수집하고 검증해 온 유산균을 산업 현장에 연결하기 위해 <?= esc($site['founded']) ?>년 설립되었습니다.</p>
    <p>회사의 뿌리는 1999년 설립한 항생제내성균주은행(CCARM)과 2001년 설립한 프로바이오틱 연구소에 있습니다. 균주를 발굴하고, 기능을 실험으로 검증하고, 특허와 논문으로 근거를 남기는 연구 방식이 지금의 균주와 기술을 만들었습니다.</p>
    <p><?= esc($company['vision']) ?></p>
  </div>
  <div class="split__media"><?= img_tag('images/hero/research.jpg', 'DNA 이중나선 그래픽', '', 1200, 900) ?></div>
</section>

<section>
  <h2 class="secTit">연구개발 전문성</h2>
  <p class="secLead">피엘비앤비가 보유한 유산균 자원과 특허입니다.</p>
  <dl class="statRow">
<?php foreach ($company['holdings'] as $h): ?>
    <div><dt><?= esc($h['label']) ?></dt><dd><strong><?= esc($h['value']) ?></strong><span><?= esc($h['note']) ?></span></dd></div>
<?php endforeach ?>
    <div><dt>특허</dt><dd><strong>등록 <?= $reg ?>건</strong><span>출원 <?= $app ?>건 · 홈페이지 공개 기준</span></dd></div>
  </dl>
</section>

<section>
  <h2 class="secTit">주요 경쟁력</h2>
  <ol class="numList">
    <li><h3>연구자가 국내에서 직접 발굴한 균주</h3><p>국내 장수마을, 모유 등 한국인에게서 분리한 균주를 직접 선발하고 보존합니다.</p></li>
    <li><h3>논문과 특허로 남긴 근거</h3><p>균주별 연구 결과를 국제 학술지 논문과 특허로 공개해 왔습니다. 연구 단계와 적용 범위를 구분해 안내합니다.</p></li>
    <li><h3>균주은행 운영과 BSL2 실험실</h3><p>ISO 20387과 ISO 24088-1에 따라 균주은행을 운영하고 있습니다.</p></li>
    <li><h3>제품 적용 실적</h3><p>PLBNB의 균주는 유제품, 건강기능식품, 화장품 분야 고객사 제품에 적용되었습니다.</p></li>
  </ol>
  <div class="btnRow"><?= btn('@/business/strains.html', '균주 정보 보기') ?><?= btn('@/business/patents.html', '특허 현황 보기', 'btn btn--line') ?><?= btn('@/business/products.html', '적용 제품 보기', 'btn btn--line') ?></div>
</section>

<section>
  <h2 class="secTit">핵심 가치</h2>
  <ul class="valueList">
<?php foreach ($company['values'] as $v): ?>
    <li><span class="en"><?= esc($v['en']) ?></span><strong><?= esc($v['ko']) ?></strong><p><?= esc($v['text']) ?></p></li>
<?php endforeach ?>
  </ul>
</section>

<section>
  <h2 class="secTit">기업 정보</h2>
  <dl class="infoTable">
    <div><dt>회사명</dt><dd><?= esc($site['legalName']) ?> (<?= esc($site['name']) ?>)</dd></div>
    <div><dt>대표이사</dt><dd><?= esc($site['ceo']) ?></dd></div>
    <div><dt>설립</dt><dd><?= esc($site['founded']) ?>년</dd></div>
    <div><dt>사업자등록번호</dt><dd><?= esc($site['bizNo']) ?></dd></div>
    <div><dt>주소</dt><dd><?= esc($site['address']) ?></dd></div>
    <div><dt>전화</dt><dd><a href="tel:<?= esc($site['tel'], 'attr') ?>"><?= esc($site['tel']) ?></a></dd></div>
    <div><dt>이메일</dt><dd><a href="mailto:<?= esc($site['email'], 'attr') ?>"><?= esc($site['email']) ?></a></dd></div>
  </dl>
</section>

<nav class="nextLinks" aria-label="관련 페이지">
  <a href="@/business/business.html"><span>사업소개</span><strong>주요 연구 분야</strong><?= icon_arrow() ?></a>
  <a href="@/business/technology.html"><span>사업소개</span><strong>보유 기술</strong><?= icon_arrow() ?></a>
  <a href="@/company/story.html"><span>회사소개</span><strong><?= esc($story_label) ?></strong><?= icon_arrow() ?></a>
</nav>
