<?php /** @var array $rows */
$kinds = ['company' => '회사 연혁', 'heritage' => '설립 이전의 연구 이력'];
$tags  = ['회사', '인증', '연구', '특허', '협력'];
$form  = static function (?array $r) use ($kinds, $tags): string {
    $id  = $r['id'] ?? 0;
    $act = site_url('admin/history/store' . ($id ? '/' . $id : ''));
    $h   = '<form method="post" action="' . $act . '" class="inline">' . csrf_field();
    $h  .= '<select name="kind" aria-label="구분">';
    foreach ($kinds as $k => $l) {
        $h .= '<option value="' . $k . '"' . (($r['kind'] ?? 'company') === $k ? ' selected' : '') . '>' . $l . '</option>';
    }
    $h .= '</select>';
    $h .= '<input type="text" name="year" value="' . esc($r['year'] ?? '', 'attr') . '" placeholder="연도" aria-label="연도" required class="w-s">';
    $h .= '<input type="text" name="month" value="' . esc($r['month'] ?? '', 'attr') . '" placeholder="월(01~12)" aria-label="월" pattern="(0[1-9]|1[0-2])?" class="w-s">';
    $h .= '<select name="tag" aria-label="분류"><option value="">분류 없음</option>';
    foreach ($tags as $t) {
        $h .= '<option' . (($r['tag'] ?? '') === $t ? ' selected' : '') . '>' . $t . '</option>';
    }
    $h .= '</select>';
    $h .= '<input type="text" name="text" value="' . esc($r['text'] ?? '', 'attr') . '" placeholder="내용" aria-label="내용" required class="w-l">';
    $h .= '<input type="hidden" name="sort_order" value="' . (int) ($r['sort_order'] ?? 0) . '">';
    $h .= '<button type="submit" class="btn btn--sm' . ($id ? '' : ' btn--primary') . '">' . ($id ? '저장' : '추가') . '</button>';
    if ($id) {
        $h .= '<button type="submit" class="btn btn--sm btn--danger" formaction="' . site_url('admin/history/delete/' . $id) . '" data-confirm="이 연혁을 삭제할까요?">삭제</button>';
    }

    return $h . '</form>';
};
?>
<section>
  <h2>새 연혁 추가</h2>
  <?= $form(null) ?>
  <p class="help">회사 연혁은 연도·월 순으로 자동 정렬됩니다. 메인페이지에는 최근 4개 연도, 연도별 위에서 3건이 나옵니다.</p>
</section>
<?php foreach ($kinds as $kind => $label): ?>
<section>
  <h2><?= esc($label) ?></h2>
  <ul class="rows">
<?php foreach ($rows as $r): if ($r['kind'] !== $kind) { continue; } ?>
    <li><?= $form($r) ?></li>
<?php endforeach ?>
  </ul>
</section>
<?php endforeach ?>
