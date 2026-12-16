<?php
/**
 * 회사소개 > 오시는 길
 * @var array  $site
 * @var string $map_q 지도 검색어 (rawurlencode 처리된 값)
 */
?>
<section class="locGrid">
  <div class="map">
    <iframe title="<?= esc($site['legalName'], 'attr') ?> 위치 지도" src="https://maps.google.com/maps?q=<?= $map_q ?>&z=16&hl=ko&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
  </div>
  <div>
    <dl class="infoTable infoTable--stack">
      <div><dt>주소</dt><dd><?= esc($site['address']) ?></dd></div>
      <div><dt>전화</dt><dd><a href="tel:<?= esc($site['tel'], 'attr') ?>"><?= esc($site['tel']) ?></a></dd></div>
      <div><dt>이메일</dt><dd><a href="mailto:<?= esc($site['email'], 'attr') ?>"><?= esc($site['email']) ?></a></dd></div>
      <div><dt>업무 시간</dt><dd><?= preg_replace('/\|/', '<br>', esc($site['businessHours']), 1) ?></dd></div>
    </dl>
    <div class="btnRow">
      <?= ext_link('https://map.naver.com/p/search/' . $map_q, '네이버 지도에서 보기') ?>
      <?= ext_link('https://map.kakao.com/?q=' . $map_q, '카카오맵에서 보기') ?>
    </div>
  </div>
</section>
<section>
  <h2 class="secTit">교통 안내</h2>
  <dl class="infoTable">
    <div><dt>대중교통</dt><dd>지도 앱의 길찾기에서 도착지를 「<?= esc($site['addressMapQuery']) ?>」로 검색해 주세요. 가까운 정류장과 노선은 방문 일정에 맞춰 전화로도 안내해 드립니다.</dd></div>
    <div><dt>자동차</dt><dd>내비게이션에 「<?= esc($site['addressMapQuery']) ?>」를 입력해 주세요. 주차는 방문 전에 전화로 문의해 주시기 바랍니다.</dd></div>
  </dl>
</section>
