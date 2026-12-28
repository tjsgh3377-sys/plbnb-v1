<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * 콘텐츠 종류 정의 — DB 테이블, 화면에서 쓰는 키 이름, 관리자 입력 양식을 한곳에서 관리한다.
 *
 * map : 화면(뷰)에서 쓰는 키 => DB 컬럼.  컬럼 뒤 기호:  * = JSON 배열,  ? = 참/거짓,  @ = 빈 줄로 문단을 나눈 글
 * form: 관리자 입력 항목 [컬럼, 라벨, 종류, 옵션]
 *       종류: text | textarea | date | number | bool | select | lines(한 줄에 하나) | image | pdf | body(문단 글)
 * relations: 연결할 수 있는 다른 콘텐츠 종류
 */
class ContentTypes extends BaseConfig
{
    /** @var array<string, array<string, mixed>> */
    public array $types = [
        'strains' => [
            'table' => 'strains', 'label' => '균주', 'title' => 'name', 'order' => 'sort_order ASC, id ASC',
            'map' => ['name' => 'name', 'species' => 'species', 'speciesKo' => 'species_ko', 'formerName' => 'former_name', 'code' => 'code',
                'category' => 'category', 'fields' => 'fields*', 'origin' => 'origin', 'summary' => 'summary', 'research' => 'research*', 'note' => 'note'],
            'form' => [
                ['name', '균주명', 'text', ['required' => true]], ['species', '학명', 'text'], ['species_ko', '학명(한글)', 'text'],
                ['former_name', '이전 학명', 'text'], ['code', '균주 식별번호', 'text'],
                ['category', '균주 분류', 'select', ['setting' => 'strain_categories']],
                ['fields', '연구 분야', 'lines', ['help' => '한 줄에 하나씩. 「홈페이지 기본 설정」의 연구 분야 목록과 같은 이름으로 적어야 필터에 걸립니다.']],
                ['origin', '분리원', 'text'], ['summary', '요약', 'textarea'],
                ['research', '연구 내용', 'lines', ['help' => '한 줄이 한 항목입니다.']], ['note', '안내 문구', 'textarea'],
            ],
            'relations' => ['patents', 'products', 'achievements', 'media', 'columns', 'cases'],
        ],
        'patents' => [
            'table' => 'patents', 'label' => '특허', 'title' => 'title', 'order' => 'reg_date DESC, sort_order ASC, id ASC',
            'map' => ['status' => 'status', 'number' => 'number', 'date' => 'reg_date', 'appNumber' => 'app_number', 'appDate' => 'app_date',
                'title' => 'title', 'titleEn' => 'title_en', 'summary' => 'summary', 'holder' => 'holder', 'strainText' => 'strain_text',
                'certImage' => 'cert_image', 'certPdf' => 'cert_pdf', 'links' => 'links*'],
            'form' => [
                ['title', '특허명', 'textarea', ['required' => true]], ['title_en', '특허명(영문)', 'text'],
                ['status', '상태', 'select', ['options' => ['등록', '출원'], 'required' => true]],
                ['number', '특허번호 또는 출원번호', 'text', ['required' => true]], ['reg_date', '등록일 또는 출원일', 'date'],
                ['app_number', '출원번호 (등록 특허인 경우)', 'text'], ['app_date', '출원일 (등록 특허인 경우)', 'date'],
                ['summary', '특허 설명', 'textarea'], ['holder', '특허권자', 'text'],
                ['strain_text', '관련 균주 표기 (연결할 균주가 없을 때)', 'text'],
                ['cert_image', '특허증 이미지', 'image', ['help' => '발명자 주민등록번호·자택 주소가 보이면 가린 뒤 올려 주세요.']], ['cert_pdf', '특허증 PDF', 'pdf'],
            ],
            'relations' => ['strains', 'products', 'achievements', 'media', 'columns', 'cases'],
        ],
        'products' => [
            'table' => 'products', 'label' => '적용 제품', 'title' => 'name', 'order' => 'sort_order ASC, id ASC',
            'map' => ['name' => 'name', 'nameEn' => 'name_en', 'company' => 'company', 'category' => 'category', 'own' => 'is_own?',
                'summary' => 'summary', 'techText' => 'tech_text', 'image' => 'image', 'officialUrl' => 'official_url', 'buyUrl' => 'buy_url'],
            'form' => [
                ['name', '제품명', 'text', ['required' => true]], ['name_en', '제품명(영문)', 'text'], ['company', '고객사 또는 제조사', 'text'],
                ['category', '분류', 'text'], ['is_own', '자체 개발 제품', 'bool'], ['summary', '제품 소개', 'textarea'],
                ['tech_text', '적용 기술', 'text'], ['image', '제품 이미지', 'image'], ['official_url', '공식 제품 페이지 주소', 'text'],
                ['buy_url', '구매 링크', 'text', ['help' => '쇼핑몰의 제품 주소를 넣으면 목록과 상세페이지에 「구매하기」 버튼이 나옵니다. 비워 두면 버튼이 나오지 않습니다.']],
            ],
            'relations' => ['strains', 'patents', 'media', 'achievements', 'cases', 'columns'],
        ],
        'achievements' => [
            'table' => 'achievements', 'label' => '기타 연구 성과', 'title' => 'title', 'order' => 'year DESC, sort_order ASC, id ASC',
            'map' => ['type' => 'type', 'year' => 'year', 'title' => 'title', 'source' => 'source', 'summary' => 'summary', 'url' => 'url', 'files' => 'files*'],
            'form' => [
                ['title', '제목', 'textarea', ['required' => true]], ['type', '분류', 'select', ['setting' => 'achievement_types', 'required' => true]],
                ['year', '연도', 'number'], ['source', '게재지 또는 기관', 'text'], ['summary', '내용', 'textarea'], ['url', '외부 링크', 'text'],
            ],
            'relations' => ['strains', 'patents', 'products', 'media', 'columns'],
        ],
        'partners' => [
            'table' => 'partners', 'label' => '협력사', 'title' => 'company', 'order' => 'sort_order ASC, id ASC',
            'map' => ['company' => 'company', 'field' => 'field', 'brands' => 'brands*', 'summary' => 'summary', 'logo' => 'logo', 'url' => 'url', 'products' => 'product_slugs*'],
            'form' => [
                ['company', '기업명', 'text', ['required' => true]], ['field', '협력 분야', 'text'],
                ['brands', '제품 브랜드', 'lines', ['help' => '한 줄에 하나씩']], ['summary', '협력 내용', 'textarea'],
                ['logo', '로고', 'image'], ['url', '공식 홈페이지 주소', 'text'],
                ['product_slugs', '브랜드와 연결할 적용 제품', 'lines', ['help' => '제품 브랜드와 같은 순서로 적용 제품의 식별자(slug)를 한 줄에 하나씩']],
            ],
            'relations' => [],
        ],
        'cases' => [
            'table' => 'partner_cases', 'label' => '협력 사례', 'title' => 'title', 'order' => 'sort_order ASC, id ASC',
            'map' => ['partner' => 'partner', 'title' => 'title', 'year' => 'year', 'background' => 'background', 'content' => 'content', 'result' => 'result'],
            'form' => [
                ['title', '프로젝트명', 'text', ['required' => true]], ['partner', '협력 기업명', 'text'], ['year', '시기', 'text'],
                ['background', '협력 배경', 'textarea'], ['content', '협력 내용', 'textarea'], ['result', '협력 성과', 'textarea'],
            ],
            'relations' => ['strains', 'products', 'patents', 'media'],
        ],
        'notices' => [
            'table' => 'notices', 'label' => '공지사항', 'title' => 'title', 'order' => 'is_pinned DESC, post_date DESC, sort_order ASC, id DESC',
            'map' => ['title' => 'title', 'date' => 'post_date', 'updated' => 'updated_date', 'pinned' => 'is_pinned?', 'body' => 'body@', 'files' => 'files*'],
            'form' => [
                ['title', '제목', 'text', ['required' => true]], ['post_date', '등록일', 'date', ['required' => true]],
                ['is_pinned', '상단 고정', 'bool'], ['body', '본문', 'body', ['help' => '빈 줄로 문단을 나눕니다.']],
            ],
            'relations' => [],
        ],
        'columns' => [
            'table' => 'research_columns', 'label' => '연구 칼럼', 'title' => 'title', 'order' => 'post_date DESC, sort_order ASC, id DESC',
            'map' => ['title' => 'title', 'date' => 'post_date', 'updated' => 'updated_date', 'category' => 'category', 'author' => 'author',
                'summary' => 'summary', 'thumb' => 'thumb', 'thumbAlt' => 'thumb_alt', 'body' => 'body@', 'references' => 'ref_list*'],
            'form' => [
                ['title', '제목', 'text', ['required' => true]], ['post_date', '최초 등록일', 'date', ['required' => true]], ['updated_date', '수정일', 'date'],
                ['category', '카테고리', 'select', ['setting' => 'column_categories']], ['author', '작성자 또는 작성 기관', 'text'],
                ['summary', '요약 설명', 'textarea'], ['thumb', '썸네일', 'image'], ['thumb_alt', '썸네일 설명', 'text'],
                ['body', '본문', 'body', ['help' => '빈 줄로 문단을 나눕니다. 소제목은 줄 맨 앞에 「## 」를 붙입니다.']],
                ['ref_list', '참고 자료', 'lines', ['help' => '한 줄에 하나씩. 「제목 | 주소」 형식 (주소는 생략 가능)']],
            ],
            'relations' => ['strains', 'patents', 'products', 'achievements', 'media'],
        ],
        'media' => [
            'table' => 'media_articles', 'label' => '언론 보도', 'title' => 'title', 'order' => 'post_date DESC, sort_order ASC, id DESC',
            'map' => ['press' => 'press', 'title' => 'title', 'date' => 'post_date', 'summary' => 'summary', 'url' => 'url', 'thumb' => 'thumb'],
            'form' => [
                ['title', '기사 제목', 'text', ['required' => true]], ['press', '언론사명', 'text'], ['post_date', '보도일', 'date', ['required' => true]],
                ['summary', '기사 요약', 'textarea', ['help' => '저작권 때문에 기사 본문 전체를 옮기지 말고 요약만 적어 주세요.']],
                ['url', '기사 원문 링크', 'text'], ['thumb', '썸네일', 'image'],
            ],
            'relations' => ['strains', 'patents', 'products', 'achievements', 'cases', 'columns'],
        ],
    ];

    /** 관리자 메뉴 묶음 */
    public array $menu = [
        '개발현황' => ['strains', 'patents', 'products', 'achievements'],
        '협력사'   => ['partners', 'cases'],
        '게시판'   => ['notices', 'columns', 'media'],
    ];
}
