<?php
/**
 * 쇼핑몰 안내
 * @var array  $site
 * @var string $shop_url 공식 쇼핑몰 주소 (없으면 준비 중 안내)
 */
?>
<?php if ($shop_url !== ''): ?>
<section><p class="prose">아래 버튼을 누르면 <?= esc($site['name']) ?> 공식 쇼핑몰이 새 창으로 열립니다.</p><div class="btnRow"><?= ext_link($shop_url, '공식 쇼핑몰 바로가기', 'btn') ?></div></section>
<?php else: ?>
<section><p class="prose"><?= esc($site['name']) ?> 공식 쇼핑몰은 현재 준비 중입니다. 문을 여는 대로 이 메뉴에서 바로 연결됩니다.</p><p class="prose">기업 고객의 균주 공급과 사업 제휴 문의는 온라인 문의를 이용해 주세요.</p><div class="btnRow"><?= btn('@/support/contact.html', '온라인 문의') ?><?= btn('@/board/notice.html', '공지사항 보기', 'btn btn--line') ?></div></section>
<?php endif ?>
