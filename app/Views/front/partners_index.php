<?php
/**
 * 협력사 소개
 * @var array $db
 * @var array $fields 협력 분야 (중복 제거, 등록순)
 */
?>
<section>
  <table class="partnerTable">
    <caption class="sr-only">협력사 목록: 기업명, 협력 분야, 제품 브랜드, 협력 내용</caption>
    <thead><tr><th scope="col">기업명</th><th scope="col">협력 분야</th><th scope="col">제품 브랜드</th><th scope="col">협력 내용</th></tr></thead>
    <tbody>
<?php foreach ($db['partners'] as $p):
    $p_logo    = $p['logo'] ?? '';
    $p_summary = $p['summary'] ?? '';
    $p_url     = $p['url'] ?? '';
    $p_brands  = $p['brands'] ?? [];
?>
      <tr id="<?= esc($p['id'], 'attr') ?>">
        <th scope="row"><?php if ($p_logo !== ''): ?><img src="@/<?= esc($p_logo, 'attr') ?>" alt="" loading="lazy"><?php endif ?><span class="wordmark"><?= esc($p['company']) ?></span></th>
        <td data-th="협력 분야"><?= esc($p['field']) ?></td>
        <td data-th="제품 브랜드"><?php if ($p_brands): ?><?php foreach ($p_brands as $i => $b): ?><?php if (! empty($p['products'][$i])): ?><a class="chip" href="@/business/products/<?= esc($p['products'][$i], 'attr') ?>.html"><?= esc($b) ?></a><?php else: ?><span class="chip"><?= esc($b) ?></span><?php endif ?><?php endforeach ?><?php else: ?>—<?php endif ?></td>
        <td data-th="협력 내용"><?php if ($p_summary !== ''): ?><span class="sum"><?= esc($p_summary) ?></span><?php endif ?><?= $p_url !== '' ? ext_link($p_url, '공식 홈페이지', 'textLink') : '' ?><?= $p_summary === '' && $p_url === '' ? '—' : '' ?></td>
      </tr>
<?php endforeach ?>
    </tbody>
  </table>
  <p class="note">기업명과 제품 브랜드를 구분해 표기했습니다. 협력사 정보는 가나다순이 아닌 등록순이며, 각 회사의 상호와 브랜드는 해당 회사의 자산입니다.</p>
</section>
<section>
  <h2 class="secTit">협력 분야</h2>
  <ul class="tagRow"><?php foreach ($fields as $f): ?><li><?= esc($f) ?></li><?php endforeach ?></ul>
  <div class="btnRow"><?= btn('@/partners/cases.html', '협력 사례 보기') ?><?= btn('@/business/products.html', '적용 제품 보기', 'btn btn--line') ?></div>
</section>
<?= inquiry_cta('새로운 협력을 기다립니다.', '균주 공급, 공동 연구, 기술 협력 등 협력 방식을 함께 찾겠습니다.', '사업 제휴 문의') ?>
