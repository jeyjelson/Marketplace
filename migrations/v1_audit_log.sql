-- v1: audit trail (who did what, when, from where)
CREATE TABLE IF NOT EXISTS audit_log (
    id         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    user_id    INT UNSIGNED NULL,          -- NULL when nobody is logged in (e.g. failed login)
    actor      VARCHAR(160) NULL,          -- email of the acting (or attempted) account
    event      VARCHAR(60)  NOT NULL,      -- e.g. login_success, admin_user_delete
    detail     VARCHAR(500) NULL,
    ip         VARCHAR(45)  NULL,
    INDEX idx_audit_time (created_at),
    INDEX idx_audit_event (event),
    INDEX idx_audit_user (user_id)
) ENGINE=InnoDB;
