<?php /** @var array $company */
$ceo = $company['ceo'] ?? []; $co = $company['coCeo'] ?? []; $story = $company['story'] ?? ['chapters' => []];
$chapters = $story['chapters'] ?? []; $chapters[] = []; // 마지막은 새 장 추가용 빈 칸
?>
<form method="post" enctype="multipart/form-data" action="<?= site_url('admin/company-info/store') ?>" class="form">
  <?= csrf_field() ?>
  <fieldset><legend>회사 개요</legend>
    <?= admin_field(['vision', '비전 문구', 'textarea'], $company['vision'] ?? '') ?>
    <?= admin_field(['holdings', '보유 자원 수치 (메인 · 회사 개요)', 'lines', ['help' => '한 줄에 하나씩 「항목명 | 수치 | 보조 설명」. 예: 보유 유산균 | 약 3,000주 | 유산균 12개 속(genus)']], explode("\n", rows_to_pairs($company['holdings'] ?? [], ['label', 'value', 'note']))) ?>
    <?= admin_field(['values', '핵심 가치', 'lines', ['help' => '한 줄에 하나씩 「한글 | 영문 | 설명」']], explode("\n", rows_to_pairs($company['values'] ?? [], ['ko', 'en', 'text']))) ?>
  </fieldset>
  <fieldset><legend>대표이사</legend>
    <?= admin_field(['ceo_name', '이름', 'text'], $ceo['name'] ?? '') ?>
    <?= admin_field(['ceo_nameEn', '영문 이름', 'text'], $ceo['nameEn'] ?? '') ?>
    <?= admin_field(['ceo_title', '직함', 'text'], $ceo['title'] ?? '') ?>
    <?= admin_field(['ceo_photo', '사진', 'image'], $ceo['photo'] ?? '') ?>
    <?= admin_field(['ceo_greeting', '인사말', 'body', ['rows' => 10, 'help' => '빈 줄로 문단을 나눕니다.']], implode("\n\n", $ceo['greeting'] ?? [])) ?>
    <?= admin_field(['ceo_education', '학력', 'lines'], $ceo['education'] ?? []) ?>
    <?= admin_field(['ceo_fields', '연구 분야', 'lines'], $ceo['fields'] ?? []) ?>
    <?= admin_field(['ceo_career', '주요 경력', 'lines', ['rows' => 10, 'help' => '한 줄에 하나씩 「기간 | 내용」']], explode("\n", rows_to_pairs($ceo['career'] ?? [], ['period', 'text']))) ?>
    <?= admin_field(['ceo_awards', '수상 실적', 'lines', ['rows' => 8, 'help' => '한 줄에 하나씩 「연도 | 내용」']], explode("\n", rows_to_pairs($ceo['awards'] ?? [], ['year', 'text']))) ?>
  </fieldset>
  <fieldset><legend>각자 대표</legend>
    <?= admin_field(['co_name', '이름', 'text', ['help' => '비워 두면 이 영역이 화면에서 빠집니다.']], $co['name'] ?? '') ?>
    <?= admin_field(['co_title', '직함', 'text'], $co['title'] ?? '') ?>
    <?= admin_field(['co_since', '취임 시기', 'text'], $co['since'] ?? '') ?>
    <?= admin_field(['co_education', '학력', 'lines'], $co['education'] ?? []) ?>
  </fieldset>
  <fieldset><legend>스토리</legend>
    <?= admin_field(['story_title', '제목', 'text'], $story['title'] ?? '') ?>
    <?= admin_field(['story_lead', '소개 문구', 'textarea'], $story['lead'] ?? '') ?>
<?php foreach ($chapters as $n => $ch): ?>
    <fieldset class="sub"><legend><?= $ch ? ($n + 1) . '장' : '새 장 추가' ?></legend>
      <div class="field"><label for="ch_period_<?= $n ?>">시기</label><input type="text" id="ch_period_<?= $n ?>" name="ch_period[<?= $n ?>]" value="<?= esc($ch['period'] ?? '', 'attr') ?>" placeholder="예: 1999 ~"></div>
      <div class="field"><label for="ch_title_<?= $n ?>">제목</label><input type="text" id="ch_title_<?= $n ?>" name="ch_title[<?= $n ?>]" value="<?= esc($ch['title'] ?? '', 'attr') ?>"><p class="help">제목을 비우고 저장하면 이 장이 삭제됩니다.</p></div>
      <div class="field"><label for="ch_text_<?= $n ?>">본문</label><textarea id="ch_text_<?= $n ?>" name="ch_text[<?= $n ?>]" rows="7"><?= esc(implode("\n\n", $ch['text'] ?? [])) ?></textarea><p class="help">빈 줄로 문단을 나눕니다.</p></div>
      <div class="field"><label for="ch_image_file_<?= $n ?>">사진</label>
<?php if (! empty($ch['image'])): ?>
        <p class="current"><img src="<?= base_url($ch['image']) ?>" alt="현재 사진"></p>
<?php endif ?>
        <input type="file" id="ch_image_file_<?= $n ?>" name="ch_image_file[<?= $n ?>]" accept=".jpg,.jpeg,.png">
        <input type="text" name="ch_image[<?= $n ?>]" value="<?= esc($ch['image'] ?? '', 'attr') ?>" aria-label="사진 경로" placeholder="사진 경로 (지우면 사진이 빠집니다)">
      </div>
      <div class="field"><label for="ch_caption_<?= $n ?>">사진 설명</label><input type="text" id="ch_caption_<?= $n ?>" name="ch_caption[<?= $n ?>]" value="<?= esc($ch['caption'] ?? '', 'attr') ?>"></div>
      <div class="field"><label for="ch_gallery_<?= $n ?>">추가 사진 묶음</label><textarea id="ch_gallery_<?= $n ?>" name="ch_gallery[<?= $n ?>]" rows="3"><?= esc(rows_to_pairs($ch['gallery'] ?? [], ['image', 'caption'])) ?></textarea><p class="help">한 줄에 하나씩 「사진 경로 | 설명」</p></div>
    </fieldset>
<?php endforeach ?>
  </fieldset>
  <div class="actions"><button type="submit" class="btn btn--primary">저장</button></div>
</form>
