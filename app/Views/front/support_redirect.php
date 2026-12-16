<?php
/**
 * 이전 주소 연결 안내
 * @var string $to    새 주소 (현재 페이지 기준 상대 경로)
 * @var string $title 이동할 페이지 이름
 */
?>
<section><p class="prose">페이지 주소가 변경되었습니다. 자동으로 이동하지 않으면 아래 버튼을 눌러 주세요.</p><div class="btnRow"><?= btn(esc($to, 'attr'), $title . ' 바로가기') ?></div></section>
