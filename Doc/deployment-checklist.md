# 대전청과(주) 가비아 배포 체크리스트

## 가비아 호스팅 디렉터리 구조

```
가비아 FTP 루트/
├── www/            ← www.djcg.co.kr 웹루트 (0dfvc/ 내용)
└── api/            ← api.djcg.co.kr 웹루트 (0dfvc_api/ 내용)
                       가비아 서브도메인 설정에서 /api/ 경로로 연결
```

---

## STEP 1. 배포 전 준비 (로컬)

### 1-1. DB 비밀번호 설정
- `0dfvc/config/env.php` 열기 → `YOUR_DB_PASSWORD` 를 실제 비밀번호로 교체
- `0dfvc_api/config/db.php` 열기 → `YOUR_DB_PASSWORD` 를 실제 비밀번호로 교체

### 1-2. 관리자 초기 비밀번호 설정 (보안 필수)
로컬 PHP 또는 가비아 SSH 터미널에서 해시 생성:
```php
<?php echo password_hash('원하는비밀번호', PASSWORD_BCRYPT); ?>
```
생성된 해시값을 `0dfvc/admin/_config.php` 의 `ADMIN_PASS_HASH` 에 붙여넣기:
```php
define('ADMIN_PASS_HASH', '$2y$10$...(생성된해시)...');
```
> `ADMIN_PASS_HASH` 가 설정되면 `ADMIN_PASS_DEV` 는 자동으로 무시됨.

### 1-3. API env 확인
`0dfvc_api/config/config.php` 에서 `APP_ENV` 가 `'production'` 으로 되어 있는지 확인.

---

## STEP 2. 기존 사이트 백업

### FTP 접속 후 백업
1. 가비아 FTP 접속 (FileZilla 사용 권장)
2. 기존 파일 전체를 로컬에 다운로드 → `backup_YYYYMMDD/` 폴더에 저장
3. 가비아 MySQL 백업: **가비아 호스팅 관리** > **MySQL 관리** > **백업 다운로드**

---

## STEP 3. DB 마이그레이션

1. 가비아 관리자 패널 → **MySQL 관리** → **phpMyAdmin** 접속
2. DB 선택 (`djcg_db`)
3. 상단 **가져오기(Import)** 탭 클릭
4. `0dfvc_api/db/schema.sql` 파일 업로드 후 실행
   > `CREATE TABLE IF NOT EXISTS` 사용 중이므로 재실행해도 안전함
5. 실행 후 테이블 8개 생성 확인:
   - `prices`, `price_trend`, `auction_status`, `receipt_volume`
   - `notice`, `contact_inquiry`, `unclaimed_products`, `unfit_products`

---

## STEP 4. 가비아 FTP 업로드 순서

### 4-1. API 서버 업로드 (`api.djcg.co.kr`)
```
가비아 /api/ 디렉터리에 0dfvc_api/ 내용 전체 업로드
├── .htaccess
├── .user.ini
├── index.php
├── config/
├── includes/
├── api/
└── db/
```
> `logs/` 디렉터리가 없으면 FTP에서 수동 생성 후 권한 755 설정

### 4-2. 프론트엔드 업로드 (`www.djcg.co.kr`)
```
가비아 /www/ 디렉터리에 0dfvc/ 내용 전체 업로드
(기존 파일과 겹치는 경우 덮어쓰기)
├── .htaccess          ← 신규
├── .user.ini          ← 신규
├── config/            ← 신규 (env.php)
├── error/             ← 신규 (403, 404, 500)
├── index.php
├── assets/
├── common/
├── includes/
├── admin/
└── (각 섹션 디렉터리들...)
```

### 4-3. 업로드 제외 목록 (올리지 않을 것)
- `Doc/` 디렉터리 (개발 문서)
- `.claude/` 디렉터리
- `*.md` 파일들

---

## STEP 5. 가비아 서브도메인 설정

1. 가비아 → **호스팅 관리** > **도메인/DNS 관리**
2. 서브도메인 추가: `api` → 디렉터리 `/api` 지정
3. 저장 후 DNS 전파 대기 (최대 24시간, 보통 1~2시간)

---

## STEP 6. 도메인 연결 확인

| 확인 항목 | 방법 |
|-----------|------|
| 메인 사이트 | 브라우저에서 `https://www.djcg.co.kr` 접속 |
| non-www 리다이렉트 | `http://djcg.co.kr` → `https://www.djcg.co.kr` 확인 |
| HTTP → HTTPS | `http://www.djcg.co.kr` → 자동 리다이렉트 확인 |
| API 응답 | `https://api.djcg.co.kr/api/prices` 접속 시 JSON 응답 확인 |
| API CORS | 브라우저 개발자도구 Network 탭에서 CORS 에러 없는지 확인 |
| 에러 페이지 | `https://www.djcg.co.kr/없는페이지` → 404 페이지 확인 |
| 내부 디렉터리 차단 | `https://www.djcg.co.kr/common/` → 403 확인 |
| 관리자 로그인 | `https://www.djcg.co.kr/admin/` 접속 후 로그인 테스트 |

---

## STEP 7. 배포 후 보안 점검

- [ ] `config/env.php` 에 `YOUR_DB_PASSWORD` 가 남아있지 않은지 확인
- [ ] `admin/_config.php` 에 `ADMIN_PASS_HASH` 가 설정되었는지 확인
- [ ] `admin/_config.php` 에 `ADMIN_PASS_DEV` 의 기본값 변경 권장
- [ ] `0dfvc_api/config/db.php` 비밀번호 교체 확인
- [ ] 가비아 FTP 비밀번호 강화 (영문+숫자+특수문자 12자 이상)
- [ ] PHP 에러 화면 노출 안 됨 확인 (`.user.ini` 의 `display_errors = Off`)

---

## 문제 발생 시

| 증상 | 확인 사항 |
|------|-----------|
| 500 Internal Server Error | `.htaccess` 문법 오류 / PHP 버전 불일치 |
| API 404 | `api.djcg.co.kr` 서브도메인 미설정 / `.htaccess` RewriteEngine 미지원 |
| CORS 에러 | `config/cors.php` 의 `ALLOWED_ORIGINS` 도메인 확인 |
| DB 연결 실패 | `env.php` / `db.php` 비밀번호, DB명, 사용자명 확인 |
| 이미지 안 보임 | `assets/` 업로드 누락 또는 대소문자 경로 불일치 |
| 관리자 로그인 불가 | `ADMIN_PASS_HASH` 미설정 (평문 `admin1234` 로 임시 접속 후 변경) |
