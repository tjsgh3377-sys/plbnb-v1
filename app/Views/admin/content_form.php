<?php /** @var string $type @var array $def @var array|null $row @var array $fields @var array $choices @var array $related */ ?>
<form method="post" enctype="multipart/form-data" class="form" action="<?= site_url('admin/content/' . $type . '/store' . ($row ? '/' . $row['id'] : '')) ?>">
  <?= csrf_field() ?>
<?php if ($row): ?>
  <div class="field"><span class="label">식별자</span><p><code><?= esc($row['slug']) ?></code> <span class="muted">상세페이지 주소와 연결 기준이라 바꿀 수 없습니다.</span></p></div>
<?php else: ?>
  <div class="field">
    <label for="f-slug">식별자</label>
    <input type="text" id="f-slug" name="slug" value="<?= esc((string) old('slug'), 'attr') ?>" pattern="[a-z0-9][a-z0-9-]*" placeholder="예: pl9988, 10-2973622, 2026-12-notice">
    <p class="help">상세페이지 주소에 쓰입니다. 영문 소문자·숫자·하이픈만. 비워 두면 자동으로 정해집니다. 등록 후에는 바꿀 수 없습니다.</p>
  </div>
<?php endif ?>
<?php foreach ($fields as [$f, $value]): ?>
  <?= admin_field($f, $value) ?>
<?php endforeach ?>

<?php if ($choices): ?>
  <fieldset class="relations">
    <legend>관련 콘텐츠 연결</legend>
    <p class="help">여기서 연결하면 상대 항목의 상세페이지에도 자동으로 나타납니다.</p>
<?php foreach ($choices as $rt => $c): if (! $c['items']) { continue; } $sel = old('related_' . $rt, $related[$rt] ?? []); ?>
    <details<?= $sel ? ' open' : '' ?>>
      <summary><?= esc($c['label']) ?> <span class="muted">(<?= count((array) $sel) ?>건 연결)</span></summary>
      <input type="search" class="relFilter" placeholder="<?= esc($c['label'], 'attr') ?> 검색" aria-label="<?= esc($c['label'], 'attr') ?> 검색">
      <ul class="checks">
<?php foreach ($c['items'] as $i): ?>
        <li><label><input type="checkbox" name="related_<?= esc($rt, 'attr') ?>[]" value="<?= esc($i['slug'], 'attr') ?>"<?= in_array($i['slug'], (array) $sel, true) ? ' checked' : '' ?>>
          <?= esc(mb_strimwidth((string) $i['label'], 0, 80, '…')) ?> <code><?= esc($i['slug']) ?></code><?= $i['is_published'] ? '' : ' <span class="muted">비공개</span>' ?></label></li>
<?php endforeach ?>
      </ul>
    </details>
<?php endforeach ?>
  </fieldset>
<?php endif ?>

  <div class="field field--check"><label><input type="checkbox" name="is_published" value="1"<?= old('is_published', $row ? $row['is_published'] : 1) ? ' checked' : '' ?>> 홈페이지에 공개</label></div>
  <div class="actions">
    <button type="submit" class="btn btn--primary">저장</button>
    <a class="btn" href="<?= site_url('admin/content/' . $type) ?>">목록으로</a>
  </div>
</form>
