<?php /** @var array $site @var array $siteText @var array $lists @var array $listLabels */ ?>
<form method="post" action="<?= site_url('admin/setting/store') ?>" class="form">
  <?= csrf_field() ?>
  <fieldset><legend>기업 정보 · 연락처</legend>
<?php foreach ($siteText as $k => $label): ?>
    <?= admin_field([$k, $label, 'text', in_array($k, ['name', 'legalName', 'email', 'baseUrl'], true) ? ['required' => true] : []], $site[$k] ?? '') ?>
<?php endforeach ?>
    <?= admin_field(['description', '사이트 소개 (검색 결과에 보이는 설명)', 'textarea'], $site['description'] ?? '') ?>
    <?= admin_field(['businessHours', '업무 시간', 'lines', ['rows' => 2, 'help' => '두 줄까지. 줄을 바꾸면 화면에서도 줄이 바뀝니다.']], explode('|', (string) ($site['businessHours'] ?? ''))) ?>
  </fieldset>
  <fieldset><legend>쇼핑몰</legend>
    <?= admin_field(['shop_label', '메뉴 이름', 'text'], $site['shop']['label'] ?? '쇼핑몰') ?>
    <?= admin_field(['shop_url', '공식 쇼핑몰 주소', 'text', ['help' => '비워 두면 「준비 중」 안내 페이지로 연결됩니다. 주소를 넣으면 모든 페이지의 쇼핑몰 메뉴가 새 창으로 열리는 외부 링크가 됩니다.']], $site['shop']['url'] ?? '') ?>
  </fieldset>
  <fieldset><legend>메뉴 이름</legend>
<?php foreach ($site['menu'] as $g): ?>
    <?= admin_field(['menu_' . $g['key'], '대메뉴', 'text'], $g['label']) ?>
    <div class="indent">
<?php foreach ($g['items'] as $i): ?>
      <?= admin_field(['menu_' . $g['key'] . '_' . $i['key'], '서브메뉴', 'text'], $i['label']) ?>
<?php endforeach ?>
    </div>
<?php endforeach ?>
  </fieldset>
  <fieldset><legend>온라인 문의 · 개인정보</legend>
    <?= admin_field(['inquiry_types', '문의 유형', 'lines', ['help' => '한 줄에 하나씩']], $site['inquiry']['types'] ?? []) ?>
    <?= admin_field(['privacy_items', '수집 항목', 'text'], $site['privacy']['items'] ?? '') ?>
    <?= admin_field(['privacy_purpose', '수집 목적', 'text'], $site['privacy']['purpose'] ?? '') ?>
    <?= admin_field(['privacy_retention', '보유 기간', 'text'], $site['privacy']['retention'] ?? '') ?>
    <?= admin_field(['privacy_officer', '개인정보 보호책임자', 'text'], $site['privacy']['officer'] ?? '') ?>
    <?= admin_field(['privacy_effectiveDate', '개인정보처리방침 시행일', 'date'], $site['privacy']['effectiveDate'] ?? '') ?>
  </fieldset>
  <fieldset><legend>분류 목록</legend>
<?php foreach ($listLabels as $k => $label): ?>
    <?= admin_field([$k, $label, 'lines', ['help' => '한 줄에 하나씩. 이미 쓰고 있는 이름을 바꾸면 해당 콘텐츠의 분류도 같이 고쳐야 합니다.']], $lists[$k] ?? []) ?>
<?php endforeach ?>
  </fieldset>
  <div class="actions"><button type="submit" class="btn btn--primary">저장</button></div>
</form>
