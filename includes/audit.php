<?php
/**
 * Append one row to the audit trail. Never throws: a logging failure must not break
 * the request, so on DB errors it falls back to PHP's error_log.
 *
 * $actor overrides the logged-in user (used for failed logins, where nobody is logged in yet).
 */
function audit(string $event, string $detail = '', ?int $userId = null, ?string $actor = null): void
{
    $u = ($userId === null && $actor === null) ? current_user() : null;
    $userId = $userId ?? ($u['id'] ?? null);
    $actor  = $actor  ?? ($u['email'] ?? null);
    $ip     = $_SERVER['REMOTE_ADDR'] ?? null;
    $detail = mb_substr(preg_replace('/[\x00-\x1f\x7f]/u', ' ', $detail), 0, 500);
    try {
        q('INSERT INTO audit_log (user_id, actor, event, detail, ip) VALUES (?,?,?,?,?)',
          [$userId, $actor !== null ? mb_substr($actor, 0, 160) : null, $event, $detail, $ip]);
    } catch (Throwable $e) {
        error_log("AUDIT-FALLBACK event=$event user=$userId actor=$actor ip=$ip detail=$detail (" . $e->getMessage() . ')');
    }
}
