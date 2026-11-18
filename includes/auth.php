<?php
function current_user(): ?array
{
    static $user = false;
    if ($user === false) {
        $user = null;
        if (!empty($_SESSION['user_id'])) {
            $user = user_find((int)$_SESSION['user_id']);
            if ($user && !$user['is_active']) {
                $user = null;
            }
        }
    }
    return $user;
}

function login_user(int $id): void
{
    session_regenerate_id(true);
    $_SESSION['user_id'] = $id;
}

function logout_user(): void
{
    $_SESSION = [];
    session_destroy();
}

function has_role(string ...$roles): bool
{
    $u = current_user();
    return $u && in_array($u['role'], $roles, true);
}

/** Redirect to login unless the user holds one of $roles (empty = any logged-in user). */
function require_role(string ...$roles): array
{
    $u = current_user();
    if (!$u) {
        flash('error', 'Please log in to continue.');
        redirect('/login?next=' . urlencode($_SERVER['REQUEST_URI']));
    }
    if ($roles && !in_array($u['role'], $roles, true)) {
        http_response_code(403);
        render('403', ['title' => 'Forbidden']);
        exit;
    }
    return $u;
}
