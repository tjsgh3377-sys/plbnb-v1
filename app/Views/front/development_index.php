<?php
/**
 * 개발현황 개요
 * @var array $db
 * @var int   $reg_count 등록 특허 수
 * @var int   $app_count 출원 특허 수
 */
?>
<section>
  <ul class="hubList">
    <li><a href="@/business/strains.html"><span class="no">01</span><h2>균주 정보</h2><p>공개 균주 <?= count($db['strains']) ?>종의 학명, 분리원, 연구 내용</p><strong>균주 정보 보기 <?= icon_arrow() ?></strong></a></li>
    <li><a href="@/business/patents.html"><span class="no">02</span><h2>특허 현황</h2><p>등록 <?= $reg_count ?>건, 출원 <?= $app_count ?>건의 특허 목록과 상세 정보</p><strong>특허 현황 보기 <?= icon_arrow() ?></strong></a></li>
    <li><a href="@/business/products.html"><span class="no">03</span><h2>적용 제품</h2><p>PLBNB 균주·기술이 적용된 고객사 제품 <?= count($db['products']) ?>건</p><strong>적용 제품 보기 <?= icon_arrow() ?></strong></a></li>
    <li><a href="@/business/achievements.html"><span class="no">04</span><h2>기타 연구 성과</h2><p>연구 논문, 연구 과제, 인증 <?= count($db['achievements']) ?>건</p><strong>연구 성과 보기 <?= icon_arrow() ?></strong></a></li>
  </ul>
</section>
<section>
  <h2 class="secTit">정보가 연결되는 방식</h2>
  <p class="secLead">하나의 균주에서 관련 특허와 적용 제품, 논문, 언론 보도까지 이어서 확인할 수 있습니다.</p>
  <ol class="process process--link" aria-label="콘텐츠 연결 구조"><li>균주</li><li>특허</li><li>적용 제품</li><li>논문·연구 자료</li><li>언론 보도</li></ol>
</section>
<?= inquiry_cta('찾으시는 균주나 기술이 있으신가요?', '공개되지 않은 균주와 자료는 문의를 통해 안내해 드립니다.', '균주 공급 문의') ?>
