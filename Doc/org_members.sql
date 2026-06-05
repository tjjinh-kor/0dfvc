-- ============================================================
--  조직도 담당자 테이블
--  대상 DB: MySQL 5.7+ / MariaDB 10.3+
-- ============================================================

CREATE TABLE IF NOT EXISTS organization_members (
    id          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    dept        VARCHAR(30)   NOT NULL                    COMMENT '부서명 (과일부/채소부/관리부 등)',
    name        VARCHAR(30)   NOT NULL                    COMMENT '성명',
    position    VARCHAR(50)   NOT NULL DEFAULT ''         COMMENT '직위/직책',
    charge      VARCHAR(100)  NOT NULL DEFAULT ''         COMMENT '담당 품목/업무',
    phone       VARCHAR(20)   NOT NULL DEFAULT ''         COMMENT '연락처',
    photo       VARCHAR(200)  NOT NULL DEFAULT ''         COMMENT '사진 파일명',
    sort_order  TINYINT UNSIGNED NOT NULL DEFAULT 0,
    is_active   TINYINT(1)    NOT NULL DEFAULT 1,
    created_at  DATETIME      DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME      DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_dept_sort (dept, sort_order)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='조직도 담당자';

-- ──────────────────────────────────────────────────────────
-- 샘플 데이터
-- ──────────────────────────────────────────────────────────

INSERT INTO organization_members (dept, name, position, charge, phone, photo, sort_order) VALUES
('과일부', '전인봉', '이사', '사과수입과일', '010-7724-3907', '', 1);
