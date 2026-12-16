<?php
/**
 * 개인정보처리방침
 * @var array  $site
 * @var array  $pv             site.privacy
 * @var string $effective_date 시행일 (YYYY.MM.DD)
 */
?>
<section class="policy">
  <h2 class="secTit">1. 수집하는 개인정보 항목</h2>
  <p><?= esc($pv['items']) ?></p>
  <h2 class="secTit">2. 개인정보의 수집 및 이용 목적</h2>
  <p><?= esc($pv['purpose']) ?></p>
  <h2 class="secTit">3. 개인정보의 보유 및 이용 기간</h2>
  <p><?= esc($pv['retention']) ?>. 보유 기간이 지나거나 처리 목적이 달성되면 지체 없이 파기합니다.</p>
  <h2 class="secTit">4. 개인정보의 제3자 제공</h2>
  <p>수집한 개인정보를 이용자의 동의 없이 제3자에게 제공하지 않습니다. 다만 법령에 따라 요구되는 경우는 예외로 합니다.</p>
  <h2 class="secTit">5. 이용자의 권리</h2>
  <p>이용자는 언제든지 본인의 개인정보에 대한 열람, 정정, 삭제, 처리 정지를 요청할 수 있습니다. 아래 연락처로 요청하시면 지체 없이 조치하겠습니다.</p>
  <h2 class="secTit">6. 개인정보 보호책임자</h2>
  <dl class="infoTable">
    <div><dt>책임자</dt><dd><?= esc($pv['officer']) ?></dd></div>
    <div><dt>전화</dt><dd><a href="tel:<?= esc($site['tel'], 'attr') ?>"><?= esc($site['tel']) ?></a></dd></div>
    <div><dt>이메일</dt><dd><a href="mailto:<?= esc($site['email'], 'attr') ?>"><?= esc($site['email']) ?></a></dd></div>
  </dl>
  <p class="note">시행일: <?= esc($effective_date) ?></p>
</section>
