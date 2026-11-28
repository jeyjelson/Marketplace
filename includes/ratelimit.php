<?php
// Login brute-force protection. Failed attempts are counted per account (email) and per
// client IP inside a sliding window; once a limit is hit, login is refused until the
// oldest counted failure ages out. A successful login clears that account's failures.
const LOGIN_MAX_PER_EMAIL = 5;
const LOGIN_MAX_PER_IP    = 20;
const LOGIN_WINDOW_MIN    = 15;

function login_client_ip(): string
{
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

/** Minutes the caller must wait before trying again, or 0 if not locked out. */
function login_locked_minutes(string $email): int
{
    $email = mb_substr($email, 0, 160);
    $ip = login_client_ip();
    $wait = 0;
    foreach ([['email', $email, LOGIN_MAX_PER_EMAIL], ['ip', $ip, LOGIN_MAX_PER_IP]] as [$col, $val, $max]) {
        $rows = q_all("SELECT attempted_at FROM login_attempts
                       WHERE $col = ? AND attempted_at > NOW() - INTERVAL " . LOGIN_WINDOW_MIN . " MINUTE
                       ORDER BY attempted_at DESC LIMIT $max", [$val]);
        if (count($rows) >= $max) {
            // lock lifts when the oldest counted failure leaves the window
            $oldest = strtotime(end($rows)['attempted_at']);
            $secs = $oldest + LOGIN_WINDOW_MIN * 60 - time();
            $wait = max($wait, (int)ceil(max($secs, 1) / 60));
        }
    }
    return $wait;
}

function login_record_failure(string $email): void
{
    q('INSERT INTO login_attempts (email, ip) VALUES (?, ?)', [mb_substr($email, 0, 160), login_client_ip()]);
    // opportunistic cleanup of old rows
    q('DELETE FROM login_attempts WHERE attempted_at < NOW() - INTERVAL 1 DAY');
}

function login_clear_failures(string $email): void
{
    q('DELETE FROM login_attempts WHERE email = ?', [mb_substr($email, 0, 160)]);
}
