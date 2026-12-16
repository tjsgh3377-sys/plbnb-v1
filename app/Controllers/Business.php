<?php

namespace App\Controllers;

/**
 * 사업소개 — 주요 연구 분야 · 보유 기술 · 협력 분야
 */
class Business extends BaseController
{
    /** 연구 분야 정의. 균주 자체(개발현황 > 균주 정보)와 구분해, 분야별 연구 목적과 내용을 설명한다. */
    private const AREAS = [
        ['key' => '장 건강·면역', 'en' => 'Gut Health & Immunity', 'purpose' => '한국인에게서 분리한 균주 가운데 장에 잘 부착하고 안전한 균주를 찾습니다.', 'content' => '국내 장수마을 8곳의 건강한 고령자와 한국인 모유, 영유아, 건강한 성인, 각종 식품에서 유산균을 분리하고, 병원균 억제·항생제 감수성·내산성·내담즙성·장 세포 부착능을 평가해 균주를 선발합니다.'],
        ['key' => '장뇌축·GABA', 'en' => 'Gut-Brain Axis & GABA', 'purpose' => '유산균이 발효 과정에서 만드는 GABA(감마 아미노부티르산)를 연구합니다.', 'content' => 'GABA를 생성하는 균주를 선발하고, 부추를 이용해 GABA 생산량을 높이는 발효 방법을 개발하고 있습니다. 생쥐와 사람을 대상으로 한 연구 결과를 학술지에 발표했습니다.'],
        ['key' => '비타민 생성', 'en' => 'Vitamin Production', 'purpose' => '비타민을 스스로 생성하는 균주를 찾습니다.', 'content' => '비타민 B9(엽산)을 생성하는 균주와 비타민 B12를 생성하는 균주를 발굴해 각각 특허로 등록했습니다.'],
        ['key' => '체지방·대사', 'en' => 'Metabolism', 'purpose' => '기능성 대사산물을 만드는 유산균과 대사의 관계를 연구합니다.', 'content' => '공액리놀레산(CLA)을 생성하는 사람 유래 균주를 선발하고, 비만 동물 모델과 사람의 혈중 CLA 변화를 살펴본 연구를 발표했습니다.'],
        ['key' => '위 건강', 'en' => 'Gastric Health', 'purpose' => '헬리코박터 파일로리의 위세포 부착을 방해하는 유산균을 연구합니다.', 'content' => '사람 위세포주에서 헬리코박터의 부착과 성장을 억제하는 균주를 선발해 2002년 국제 학술지에 발표했습니다.'],
        ['key' => '여성 건강', 'en' => "Women's Health", 'purpose' => '여성 건강에 적합한 후보 균주를 찾습니다.', 'content' => '과산화수소 생성능이 높은 균주를 선발하고, 질 유래 유해균의 성장과 부착 억제를 평가했습니다.'],
        ['key' => '구강건강·골형성 촉진', 'en' => 'Oral Health & Bone Formation', 'purpose' => '유산균이 구강과 골세포에 미치는 영향을 연구합니다.', 'content' => '골세포에서의 골결절 형성과 충치균 억제를 함께 살펴본 세포 연구를 발표했습니다.'],
    ];

    private const ONGOING = ['글루텐 저감 유산균', 'GABA 유제품 유산균', '곰팡이 억제 유산균'];

    private const TECH = [
        ['title' => '항생제내성균주은행', 'en' => 'Culture Collection of Antimicrobial Resistant Microbes', 'url' => 'http://knrrb.ccarm-bio.or.kr', 'text' => '1999년부터 항생제내성균주은행을 ISO 20387과 ISO 24088-1에 따라 운영하여|균주의 수집, 동정, 보존, 분양을 수행하고 있습니다.', 'points' => ['17종 총 14,000주 보유', '신약 개발에 필요한 내성 균주 분양', '개발된 신약의 MIC 측정 서비스']],
        ['title' => '마이크로바이옴 은행', 'en' => 'Microbiome Bank', 'text' => '', 'points' => ['유산균 약 3,000주 보유', 'GRAS 유산균 약 400주 보유']],
        ['title' => '균주 분리·보존', 'en' => 'Isolation & Preservation', 'text' => '사람과 식품에서 유산균을 분리하고, 장기간 활성을 유지하도록 보존합니다.', 'points' => ['인체(피부, 장, 질, 모유 등), 식품, 동물에서 균주 분리', '16S 염기서열 분석으로 균주 동정', '장기 보존']],
        ['title' => '균주 분석', 'en' => 'Analysis', 'text' => '식약처 안전성 기준에 따라 균주의 안전성과 특성을 실험으로 확인합니다.', 'points' => ['안전성 검사: 항생제 내성, 용혈, 유해물질 생산, 세포 독성', '유산균 항생제 내성 검사 (MIC, MBC)', '추출물·합성물의 세균 억제 측정', '내성 기전 연구 (베타락타메이즈, 항생제 배출·변형, 내성 유전자 확인)', 'RAPD 분석']],
        ['title' => '배양·발효', 'en' => 'Culture & Fermentation', 'text' => '균주 특성에 맞는 배양 조건을 찾고, 발효를 통해 유용한 대사산물을 얻습니다.', 'points' => ['GABA 생산을 높이는 부추 발효 방법 (특허 출원)', '연구용 특수 배지 제조']],
        ['title' => '기능성 연구개발', 'en' => 'Functional R&D', 'text' => '균주의 기능을 세포·동물·인체 수준에서 단계적으로 검증합니다.', 'points' => ['기능성 유산균 개발 연구', '시험관(in vitro)·동물(in vivo) 실험을 통한 안전성과 기능성 확인', '장 정착성, 병원균 억제능 등 평가', 'BSL2 실험실 보유']],
    ];

    private const PROCESS = ['시료 수집', '균주 분리', '동정·안전성 확인', '기능 검증', '특허·논문', '보존·공급'];

    private const SERVICES = ['유산균 내성 검사', 'B2B 유산균 공급', '기능성 유산균 개발 연구', '연구용 특수 배지 공급'];

    private const COOP = [
        ['title' => '균주 개발 및 공급', 'type' => '균주 공급 문의', 'text' => '보유 균주 가운데 제품 목적에 맞는 균주를 제안하고 공급합니다.', 'flow' => ['용도·제형 협의', '후보 균주 제안', '시료 제공', '공급']],
        ['title' => '공동 연구개발', 'type' => '공동 연구 문의', 'text' => '기능성 유산균의 발굴과 검증을 기업·기관과 함께 수행합니다.', 'flow' => ['연구 주제 협의', '연구 계획 수립', '공동 연구', '성과 공유']],
        ['title' => '제품 적용 연구', 'type' => '적용 제품 관련 문의', 'text' => '균주를 실제 제품에 적용하기 위한 연구를 지원합니다.', 'flow' => ['제품 요건 확인', '적용 조건 검토', '적용 시험', '자료 제공']],
        ['title' => '기술이전 및 기술 협력', 'type' => '기술 협력 문의', 'text' => '특허와 배양·발효 기술의 활용 방안을 협의합니다.', 'flow' => ['기술 소개', '활용 범위 협의', '계약', '기술 지원']],
        ['title' => '연구 및 분석 서비스', 'type' => '기술 협력 문의', 'text' => '항생제 내성 검사, 세균 억제 측정 등 분석 서비스를 제공합니다.', 'flow' => ['분석 항목 협의', '시료 접수', '분석', '결과 제공']],
    ];

    /** 주요 연구 분야 — business/business.html */
    public function research(): string
    {
        $areas = [];
        foreach (self::AREAS as $a) {
            $ss     = array_values(array_filter($this->db['strains'] ?? [], static fn ($s) => in_array($a['key'], $s['fields'] ?? [], true)));
            $pats   = [];
            $papers = [];
            foreach ($ss as $s) {
                $r = rel_of('strains', $s['id']);
                foreach ($r['patents'] ?? [] as $p) {
                    $pats[$p['id']] = $p;
                }
                foreach ($r['achievements'] ?? [] as $p) {
                    $papers[$p['id']] = $p;
                }
            }
            $areas[] = $a + ['strains' => $ss, 'patentCount' => count($pats), 'paperCount' => count($papers)];
        }

        return $this->page([
            'path'  => 'business/business.html',
            'group' => 'business',
            'item'  => 'research',
            'title' => '주요 연구 분야',
            'desc'  => 'PLBNB의 주요 연구 분야. 장 건강·면역, 장뇌축·GABA, 비타민 생성, 체지방·대사, 위 건강, 여성 건강, 구강건강·골형성 촉진 분야의 연구 목적과 내용, 관련 균주를 소개합니다.',
            'lead'  => '균주마다 무엇을 하는지 실험으로 확인하고, 그 결과를 논문과 특허로 남깁니다.',
        ], 'business_research', ['areas' => $areas, 'ongoing' => self::ONGOING]);
    }

    /** 보유 기술 — business/technology.html */
    public function technology(): string
    {
        return $this->page([
            'path'  => 'business/technology.html',
            'group' => 'business',
            'item'  => 'technology',
            'title' => '보유 기술',
            'desc'  => 'PLBNB의 보유 기술. 항생제내성균주은행과 마이크로바이옴 은행 운영, 균주 분리·보존, 균주 분석, 배양·발효, 기능성 연구개발 역량과 연구 서비스를 소개합니다.',
            'lead'  => '균주 자체가 아니라, 균주를 찾고 지키고 검증하는 기술을 소개합니다.',
        ], 'business_technology', ['tech' => self::TECH, 'process' => self::PROCESS, 'services' => self::SERVICES]);
    }

    /** 협력 분야 — business/cooperation.html */
    public function cooperation(): string
    {
        return $this->page([
            'path'  => 'business/cooperation.html',
            'group' => 'business',
            'item'  => 'cooperation',
            'title' => '협력 분야',
            'desc'  => 'PLBNB와 협력하는 방법. 균주 개발 및 공급, 공동 연구개발, 제품 적용 연구, 기술이전 및 기술 협력, 연구·분석 서비스를 안내합니다.',
            'lead'  => '기업 고객이 PLBNB와 함께할 수 있는 다섯 가지 방식입니다.',
        ], 'business_cooperation', ['coop' => self::COOP]);
    }
}
