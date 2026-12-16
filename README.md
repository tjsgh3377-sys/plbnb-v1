# PLBNB 공식 홈페이지

주식회사 피엘비앤비(PLBNB) 공식 홈페이지입니다. **PHP 8.2 + CodeIgniter 4 + MySQL** 로 동작하며, 관리자 페이지에서 콘텐츠를 직접 등록·수정할 수 있습니다.

> 이 브랜치(`ci4-migration`)는 정적 사이트(`main` 브랜치, GitHub Pages)를 CodeIgniter 4 로 옮긴 판입니다. 화면과 주소는 정적 사이트와 같습니다. PHP 를 실행할 수 있는 호스팅이 필요하며 GitHub Pages 에서는 열리지 않습니다.

## 구성

| 위치 | 내용 |
| --- | --- |
| `app/Controllers/` | 프론트 페이지 (Home, Company, Business, Development, Partners, Board, Support, Seo) |
| `app/Controllers/Admin/` | 관리자 (Auth, Dashboard, Content, History, Inquiry, Setting) |
| `app/Controllers/Api/` | 문의 접수 API (`POST /api/contact`) |
| `app/Views/front/` | 프론트 화면. 공통 틀은 `layout.php` |
| `app/Views/admin/` | 관리자 화면. 공통 틀은 `layout.php` |
| `app/Models/` | 모델 |
| `app/Config/ContentTypes.php` | 콘텐츠 종류 정의 (테이블, 화면용 키 이름, 관리자 입력 항목) |
| `app/Config/Routes.php` | 주소 설정. 프론트 주소는 정적 사이트 시절의 `.html` 주소를 그대로 유지 |
| `app/Filters/AdminAuth.php` | 관리자 로그인 확인 |
| `app/Database/Migrations/` | 테이블 생성 |
| `app/Database/Seeds/` | 정적 사이트 시절 데이터(`data/*.json`)를 DB 로 옮기는 시더 |
| `public/` | 사이트 루트. `css/`, `js/`, `images/`, `assets/`, `uploads/`(관리자가 올린 파일) |
| `writable/` | 캐시·로그·세션, 문의 첨부파일(`uploads/inquiries/`, 웹에서 직접 열 수 없음) |

## 설치

```bash
composer install
```

```bash
cp .env.example .env
```

`.env` 에 도메인과 DB 접속 정보를 적은 뒤 아래를 순서대로 실행합니다.

```bash
php spark migrate
```

```bash
php spark db:seed ContentSeeder
```

```bash
php spark admin:create 아이디
```

마지막 명령은 관리자 계정을 만듭니다. 비밀번호(10자 이상)는 실행 중에 직접 입력하며 소스나 저장소에 남지 않습니다. 같은 명령을 다시 실행하면 비밀번호를 다시 정할 수 있습니다.

```bash
chmod -R 775 writable/ public/uploads/
```

웹 서버의 문서 루트는 `public/` 폴더로 지정합니다.

- `php spark db:seed ContentSeeder` 는 콘텐츠 테이블을 비우고 `app/Database/Seeds/data/*.json` 내용으로 다시 채웁니다. **운영 중에 다시 실행하면 관리자에서 입력한 내용이 사라집니다.** 최초 설치 때 한 번만 실행하세요.
- MySQL 5.6 은 2021년에 지원이 끝난 버전입니다. 호스팅이 허용하면 더 높은 버전을 쓰세요. 마이그레이션은 5.6 에서도 동작하는 구문만 사용합니다.

### 로컬에서 실행 (MySQL 없이)

`.env.example` 아래쪽의 "로컬 테스트" 부분 주석을 풀면 SQLite 로 실행됩니다. 세션은 파일 방식으로 바뀝니다(운영은 DB 세션).

```bash
php spark serve
```

브라우저에서 `http://localhost:8080` 을 엽니다. 관리자는 `http://localhost:8080/admin/login` 입니다.

## 관리자 사용법

`/admin/login` 으로 들어갑니다.

| 메뉴 | 할 수 있는 일 |
| --- | --- |
| 회사 정보 · 대표이사 · 스토리 | 비전, 보유 자원 수치, 핵심 가치, 대표이사 인사말·경력·수상, 각자 대표, 스토리 본문과 사진 |
| 회사 연혁 | 연혁 추가·수정·삭제 (연도·월 순 자동 정렬) |
| 균주 / 특허 / 적용 제품 / 기타 연구 성과 | 등록·수정·삭제, 공개·비공개, 이미지·PDF 올리기, 관련 콘텐츠 연결 |
| 협력사 / 협력 사례 | 등록·수정·삭제, 로고 올리기, 노출 순서 |
| 공지사항 / 연구 칼럼 / 언론 보도 | 등록·수정·삭제. 메인페이지 「연구 소식」에 최신 글이 자동으로 나옴 |
| 온라인 문의 | 접수 내역 확인, 처리 상태·메모, 첨부파일 내려받기, 삭제 |
| 홈페이지 기본 설정 | 회사 정보·연락처, 쇼핑몰 주소, 메뉴 이름, 문의 유형, 개인정보 항목, 분류 목록 |
| 계정 | 이름과 비밀번호 변경 |

알아 둘 점:

- **식별자(slug)** 는 상세페이지 주소이자 콘텐츠를 서로 연결하는 기준입니다. 등록할 때 한 번 정하면 바꿀 수 없습니다. 제목은 언제든 바꿔도 연결이 유지됩니다.
- **관련 콘텐츠 연결** 은 한쪽에서만 하면 됩니다. 특허에 균주를 연결하면 균주 상세페이지에도 그 특허가 나타납니다. 비공개·삭제한 항목은 연결에서 자동으로 빠집니다.
- **이미지·파일** 은 JPG, PNG, PDF 만, 5MB 까지 올릴 수 있습니다. 특허증에 발명자 주민등록번호나 자택 주소가 보이면 가린 뒤 올려 주세요.
- **본문** 은 빈 줄로 문단을 나눕니다. 연구 칼럼의 소제목은 줄 맨 앞에 `## ` 를 붙입니다.
- **여러 항목을 한 칸에 적는 곳** (경력, 수상, 보유 자원 수치 등)은 한 줄에 하나씩 `A | B` 형식으로 적습니다. 칸 아래 안내를 따르세요.
- **문의를 삭제하면** 첨부파일과 기록이 완전히 지워집니다. 개인정보 보유 기간이 지난 문의는 삭제해 주세요.

## 온라인 문의

방문자가 양식을 보내면 서버가 내용을 검증하고 DB 에 저장합니다. 저장이 확인된 경우에만 화면에 「문의가 접수되었습니다」가 표시됩니다.

- `.env` 의 `inquiry.notifyEmail` 에 메일 주소를 넣고 `email.*` 값을 채우면 접수 알림 메일이 갑니다. 알림 메일에는 문의 본문과 연락처를 넣지 않습니다(관리자 페이지 링크만).
- 메일 발송이 실패해도 문의는 이미 저장되어 있으므로 접수 결과에는 영향이 없습니다.

## 보안

- 관리자 주소 전체에 로그인 필터(`adminAuth`) 적용, 로그인은 같은 주소에서 1분에 5번까지
- 비밀번호는 `password_hash()` 로 저장
- 모든 POST 요청에 CSRF 검사 (문의 API 포함)
- 출력은 `esc()`, DB 는 Query Builder 사용
- 업로드는 확장자·MIME 화이트리스트, 5MB 제한, 파일명 재생성
- DB 계정·메일 계정은 `.env` 에만 두고 저장소에는 `.env.example` 만 올림

## 문서

- [docs/고객사_확인_요청.md](docs/고객사_확인_요청.md) — 공개 전 고객사가 확인할 항목
- [docs/변경사항_및_구현범위.md](docs/변경사항_및_구현범위.md) — 변경 이력, 구현 범위, 테스트 결과
