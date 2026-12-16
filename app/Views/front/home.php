<?php
/**
 * 메인페이지 — 확정된 B안(DNA 이중나선 히어로)의 구성을 유지한다.
 * @var array $db
 * @var array $site
 * @var array $company
 * @var int   $reg    등록 특허 수
 * @var int   $app    출원 특허 수
 * @var array $news   최근 소식 4건 (kind, title, date, meta, href, thumb). href 는 컨트롤러에서 이스케이프를 마친 '@/…' 주소
 * @var array $core   연구개발 핵심 경쟁력 카드
 * @var array $fields 주요 산업 분야
 */
?>
<!-- SECTION 01. Main Visual -->
<section class="heroSingle" aria-label="PLBNB 소개">
  <video class="bg" autoplay muted loop playsinline preload="metadata" poster="@/images/hero/poster.jpg" aria-hidden="true">
    <source src="@/assets/video/probiotics-hero.mp4" type="video/mp4">
  </video>
  <div class="inner">
    <p class="eyebrow">Research, Innovation and Microbial Technology</p>
    <h1>30년 이상의 연구 경험,<br>유산균 기술의 새로운 가능성을 연구합니다.</h1>
    <p class="sub">PLBNB는 균주를 발굴하고, 기능을 검증하고, <br>특허와 논문으로 근거를 남기는 프로바이오틱스 연구개발 기업입니다.</p>
    <div class="heroCards">
      <a class="hc hc--mfg" href="@/business/business.html">
        <span class="label">사업소개</span>
        <strong>연구 분야 · 보유 기술 · 협력</strong>
        <span class="go">사업소개 보기 <?= icon_arrow() ?></span>
      </a>
      <a class="hc hc--consult" href="@/business/development.html">
        <span class="label">개발현황</span>
        <strong>균주 · 특허 · 적용 제품</strong>
        <span class="go">개발현황 보기 <?= icon_arrow() ?></span>
      </a>
    </div>
  </div>
</section>

<!-- SECTION 02. 기업 및 사업 소개 -->
<section class="section" id="about">
  <div class="container introGrid">
    <div class="introText reveal">
      <p class="bluetext">About PLBNB</p>
      <h2 class="txt2">연구에서 출발한<br>프로바이오틱스 기업</h2>
      <p class="txt3"><?= esc($site['legalName']) ?>는 미생물 학자가 30년 넘게 수집하고 검증해 온 유산균을 바탕으로 설립되었습니다. 기업 고객에게 균주 공급, 공동 연구, 기술 협력을 제공합니다.</p>
      <div class="btnRow">
        <?= btn('@/business/business.html', '주요 연구 분야') ?>
        <?= btn('@/business/cooperation.html', '협력 분야', 'btn btn--line') ?>
      </div>
    </div>
    <dl class="figList reveal">
<?php foreach ($company['holdings'] as $h): ?>
      <div><dt><?= esc($h['label']) ?></dt><dd><strong><?= esc($h['value']) ?></strong><span><?= esc($h['note']) ?></span></dd></div>
<?php endforeach ?>
      <div><dt>특허</dt><dd><strong>등록 <?= $reg ?>건</strong><span>출원 <?= $app ?>건 · 홈페이지 공개 기준</span></dd></div>
    </dl>
  </div>
</section>

<!-- SECTION 03. 주요 협력사 -->
<section class="section section--soft mfgSec" id="partners">
  <div class="container">
    <div class="secHead">
      <div>
        <p class="bluetext">Partners</p>
        <h2 class="txt2">주요 협력사</h2>
      </div>
      <?= btn('@/partners/index.html', '협력사 전체 보기', 'add-button') ?>
    </div>
    <div class="matWrap">
      <button class="matArrow prev" type="button" aria-label="이전 협력사 보기"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg></button>
      <button class="matArrow next" type="button" aria-label="다음 협력사 보기"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
      <div class="matMarquee" aria-label="주요 협력사 목록">
        <div class="swiper-wrapper">
<?php foreach ($db['partners'] as $p): ?>
          <div class="matCard">
            <div class="logoBox"><?php if (! empty($p['logo'])): ?><img src="@/<?= esc($p['logo'], 'attr') ?>" alt="" loading="lazy"><?php else: ?><span><?= esc($p['company']) ?></span><?php endif ?></div>
            <p class="en"><?= esc($p['field']) ?></p>
            <h3><?= esc($p['company']) ?></h3>
            <dl class="brand"><dt>제품 브랜드</dt><dd><?= ! empty($p['brands']) ? esc(implode(' · ', $p['brands'])) : '—' ?></dd></dl>
          </div>
<?php endforeach ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- SECTION 04. 연구개발 핵심 경쟁력 -->
<section class="section" id="development">
  <div class="container">
    <div class="secHead consult">
      <div>
        <p class="bluetext">Research &amp; Development</p>
        <h2 class="txt2">연구개발 핵심 경쟁력</h2>
      </div>
    </div>
    <div class="consultGrid">
<?php foreach ($core as $c): ?>
      <article class="consultCard reveal">
        <div class="fig"><span class="no"><?= $c['no'] ?></span><strong><?= esc($c['fig']) ?></strong><span class="unit"><?= esc($c['unit']) ?></span></div>
        <div class="body">
          <h3><?= esc($c['title']) ?></h3>
          <p><?= esc($c['text']) ?></p>
          <a class="more" href="<?= $c['href'] ?>"><?= esc($c['cta']) ?> <?= icon_arrow() ?></a>
        </div>
      </article>
<?php endforeach ?>
    </div>
  </div>
</section>

<!-- SECTION 05. 연구자 스토리 -->
<section class="section section--tint" id="story">
  <div class="container">
    <div class="whyGrid">
      <div class="whyImg reveal"><img src="@/<?= esc($company['ceo']['photo'], 'attr') ?>" alt="<?= esc($company['ceo']['name'], 'attr') ?> <?= esc($company['ceo']['title'], 'attr') ?>" loading="lazy" width="900" height="1350"></div>
      <div class="reveal">
        <p class="bluetext">Researcher's Story</p>
        <h2 class="txt2">과학자가 직접 연구한<br>균주로 시작합니다.</h2>
        <p class="txt3"><?= esc($company['story']['lead']) ?> <?= esc($company['ceo']['name']) ?> 대표는 항생제내성균주은행과 연구소재중앙센터를 이끌며 미생물을 수집하고, 보존하고, 그 기능을 검증해 왔습니다.</p>
        <ul class="whyList">
<?php foreach (array_slice($company['ceo']['awards'], 0, 4) as $a): ?>
          <li><div class="whyRow"><span class="no"><?= esc($a['year']) ?></span><?= esc($a['text']) ?></div></li>
<?php endforeach ?>
        </ul>
        <div class="btnRow">
          <?= btn('@/company/story.html', menu_label($site, 'company', 'story') . ' 보기') ?>
          <?= btn('@/company/ceo.html', '대표이사 소개', 'btn btn--line') ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- SECTION 06. 주요 산업 및 협력 분야 -->
<section class="section" id="industries">
  <div class="container">
    <div class="secHead">
      <div>
        <p class="bluetext">Industries</p>
        <h2 class="txt2">주요 산업 및 협력 분야</h2>
      </div>
      <?= btn('@/business/cooperation.html', '협력 분야 보기', 'add-button') ?>
    </div>
    <ul class="indGrid">
<?php foreach ($fields as $i => $f): ?>
      <li class="indCard reveal">
        <span class="no">0<?= $i + 1 ?></span>
        <h3><?= esc($f['ko']) ?></h3>
        <span class="en"><?= esc($f['en']) ?></span>
        <p><?= esc($f['text']) ?></p>
      </li>
<?php endforeach ?>
    </ul>
  </div>
</section>

<!-- SECTION 07. 회사 연혁 -->
<section class="section section--soft" id="history">
  <div class="container">
    <div class="histWrap">
      <div class="histIntro">
        <p class="bluetext">History</p>
        <h2 class="txt2">PLBNB가<br>걸어온 길</h2>
        <p class="histLead">1999년 항생제내성균주은행에서 시작된 연구가 <?= esc($site['founded']) ?>년 <?= esc($site['legalNameShort']) ?> 설립으로 이어졌습니다.</p>
        <?= btn('@/company/history.html', '회사 연혁 전체 보기') ?>
      </div>
      <ol class="histYears">
<?php foreach (array_slice($company['history'], 0, 4) as $y): ?>
        <li>
          <p class="year"><?= esc($y['year']) ?></p>
          <ul><?php foreach (array_slice($y['items'], 0, 3) as $i): ?><li><?= esc($i['text']) ?></li><?php endforeach ?></ul>
        </li>
<?php endforeach ?>
      </ol>
    </div>
  </div>
</section>

<!-- SECTION 08. Research & News -->
<section class="section" id="news">
  <div class="container">
    <div class="secHead">
      <div>
        <p class="bluetext">Research &amp; News</p>
        <h2 class="txt2">연구 소식</h2>
      </div>
      <div class="btnRow">
        <?= btn('@/board/column.html', '연구 칼럼', 'add-button') ?>
        <?= btn('@/board/media.html', '언론 보도', 'add-button') ?>
        <?= btn('@/board/notice.html', '공지사항', 'add-button') ?>
      </div>
    </div>
    <ul class="newsGrid">
<?php foreach ($news as $n): ?>
      <li>
        <a class="newsCard" href="<?= $n['href'] ?>">
<?php if (! empty($n['thumb'])): ?>
          <span class="thumb"><img src="@/<?= esc($n['thumb'], 'attr') ?>" alt="" loading="lazy"></span>
<?php else: ?>
          <span class="thumb thumb--text" aria-hidden="true"><?= esc($n['meta'] ?: $n['kind']) ?></span>
<?php endif ?>
          <span class="kind"><?= esc($n['kind']) ?></span>
          <strong><?= esc($n['title']) ?></strong>
          <time datetime="<?= esc($n['date'], 'attr') ?>"><?= esc(fmt_date($n['date'])) ?></time>
        </a>
      </li>
<?php endforeach ?>
    </ul>
  </div>
</section>

<!-- SECTION 09. Business Inquiry -->
<section class="contactBand" id="contact">
  <div class="inner">
    <div>
      <p class="bluetext">Business Inquiry</p>
      <h2>균주 공급부터 공동 연구까지,<br>연구 파트너로 함께하겠습니다.</h2>
      <p>TEL <?= esc($site['tel']) ?> · <?= esc($site['address']) ?></p>
    </div>
    <ul class="inqList">
<?php foreach (['균주 공급 문의', '공동 연구 문의', '기술 협력 문의'] as $t): ?>
      <li><a href="@/support/contact.html?type=<?= rawurlencode($t) ?>"><?= esc($t) ?> <?= icon_arrow() ?></a></li>
<?php endforeach ?>
      <li><a class="primary" href="@/support/contact.html">온라인 문의하기 <?= icon_arrow() ?></a></li>
    </ul>
  </div>
</section>
