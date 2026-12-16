<?php
/**
 * 온라인 문의와 사업 제휴 문의가 함께 쓰는 양식. $defaultType 으로 문의 유형 기본값만 다르게 한다.
 * @var array  $site
 * @var string $defaultType
 */
$defaultType = $defaultType ?? '';
$cfg         = $site['inquiry'];
?>
<section class="contactGrid">
  <form class="inqForm" id="inquiryForm" novalidate data-endpoint="@/api/contact" data-mailto="<?= esc($site['email'], 'attr') ?>">
    <?= csrf_field() ?>

    <p class="req-note"><span class="req" aria-hidden="true">*</span> 표시는 필수 입력 항목입니다.</p>
    <div class="row2">
      <div class="f"><label for="company">기업명 <span class="req" aria-hidden="true">*</span></label><input id="company" name="company" type="text" required autocomplete="organization" aria-describedby="e-company"><p class="err" id="e-company" role="alert"></p></div>
      <div class="f"><label for="name">담당자명 <span class="req" aria-hidden="true">*</span></label><input id="name" name="name" type="text" required autocomplete="name" aria-describedby="e-name"><p class="err" id="e-name" role="alert"></p></div>
    </div>
    <div class="row2">
      <div class="f"><label for="phone">연락처 <span class="req" aria-hidden="true">*</span></label><input id="phone" name="phone" type="tel" required autocomplete="tel" inputmode="tel" placeholder="010-0000-0000" aria-describedby="e-phone"><p class="err" id="e-phone" role="alert"></p></div>
      <div class="f"><label for="email">이메일 <span class="req" aria-hidden="true">*</span></label><input id="email" name="email" type="email" required autocomplete="email" placeholder="name@company.com" aria-describedby="e-email"><p class="err" id="e-email" role="alert"></p></div>
    </div>
    <div class="f"><label for="type">문의 유형 <span class="req" aria-hidden="true">*</span></label>
      <select id="type" name="type" required aria-describedby="e-type"><option value="">선택해 주세요</option><?php foreach ($cfg['types'] as $t): ?><option<?= $t === $defaultType ? ' selected' : '' ?>><?= esc($t) ?></option><?php endforeach ?></select><p class="err" id="e-type" role="alert"></p></div>
    <div class="f"><label for="subject">문의 제목 <span class="req" aria-hidden="true">*</span></label><input id="subject" name="subject" type="text" required maxlength="100" aria-describedby="e-subject"><p class="err" id="e-subject" role="alert"></p></div>
    <div class="f"><label for="message">문의 내용 <span class="req" aria-hidden="true">*</span></label><textarea id="message" name="message" rows="8" required maxlength="3000" aria-describedby="e-message"></textarea><p class="err" id="e-message" role="alert"></p></div>
    <div class="f" data-file-field><label for="file">첨부파일</label><input id="file" name="file" type="file" accept=".pdf,.jpg,.jpeg,.png" aria-describedby="h-file"><p class="hint" id="h-file">PDF, JPG, PNG 파일 1개 (최대 5MB)</p></div>
    <fieldset class="agree">
      <legend>개인정보 수집 및 이용 동의 <span class="req" aria-hidden="true">*</span></legend>
      <dl>
        <div><dt>수집 항목</dt><dd><?= esc($site['privacy']['items']) ?></dd></div>
        <div><dt>수집 목적</dt><dd><?= esc($site['privacy']['purpose']) ?></dd></div>
        <div><dt>보유 기간</dt><dd><?= esc($site['privacy']['retention']) ?></dd></div>
      </dl>
      <p class="small">동의를 거부하실 수 있으나, 거부 시 문의 접수가 제한됩니다. 자세한 내용은 <a href="@/support/privacy.html" target="_blank" rel="noopener">개인정보처리방침</a>을 확인해 주세요.</p>
      <label class="check"><input type="checkbox" id="agree" name="agree" required aria-describedby="e-agree"> <span>개인정보 수집 및 이용에 동의합니다.</span></label>
      <p class="err" id="e-agree" role="alert"></p>
    </fieldset>
    <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
    <button type="submit" class="btn btn--lg">문의 보내기 <?= icon_arrow() ?></button>
    <div class="formStatus" id="formStatus" role="status" aria-live="polite"></div>
  </form>
  <aside class="contactSide" aria-label="연락처">
    <h2>직접 연락하기</h2>
    <dl>
      <div><dt>전화</dt><dd><a href="tel:<?= esc($site['tel'], 'attr') ?>"><?= esc($site['tel']) ?></a></dd></div>
      <div><dt>이메일</dt><dd><a href="mailto:<?= esc($site['email'], 'attr') ?>"><?= esc($site['email']) ?></a></dd></div>
      <div><dt>업무 시간</dt><dd><?= implode('<br>', explode('|', esc($site['businessHours']), 2)) ?></dd></div>
      <div><dt>주소</dt><dd><?= esc($site['address']) ?></dd></div>
    </dl>
    <a class="textLink" href="@/company/location.html">오시는 길 <?= icon_arrow() ?></a>
  </aside>
</section>
