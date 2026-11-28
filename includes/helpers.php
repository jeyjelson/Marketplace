<?php
function e($s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

function money($n): string
{
    return '$' . number_format((float)$n, 2);
}

function nice_date(string $ts): string
{
    return date('M j, Y', strtotime($ts));
}

function is_post(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

function redirect(string $to): never
{
    header('Location: ' . $to);
    exit;
}

function flash(string $type, string $msg): void
{
    $_SESSION['flash'][] = ['type' => $type, 'msg' => $msg];
}

function pull_flashes(): array
{
    $f = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $f;
}

function not_found(): never
{
    http_response_code(404);
    render('404', ['title' => 'Not found']);
    exit;
}

/** Render templates/<tpl>.php inside the shared layout. */
function render(string $tpl, array $data = []): void
{
    extract($data);
    ob_start();
    require TEMPLATES . "/$tpl.php";
    $content = ob_get_clean();
    $title = $title ?? $GLOBALS['config']['app_name'];
    require TEMPLATES . '/layout.php';
}

function partial(string $name, array $data = []): void
{
    extract($data);
    require TEMPLATES . "/partials/$name.php";
}

function image_url(?string $file): string
{
    return $file ? '/uploads/' . rawurlencode($file) : '';
}

/** Save an uploaded image; returns stored filename or null. */
function save_image(array $file): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return null;
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
        return null;
    }
    $name = bin2hex(random_bytes(8)) . '.' . $ext;
    $dest = $GLOBALS['config']['upload_dir'] . '/' . $name;
    return move_uploaded_file($file['tmp_name'], $dest) ? $name : null;
}

/** Normalise a multi-file input ($_FILES['photos']) into a list of single files. */
function collect_files(string $field): array
{
    if (empty($_FILES[$field]['name'])) {
        return [];
    }
    $out = [];
    foreach ((array)$_FILES[$field]['name'] as $i => $n) {
        $out[] = [
            'name'     => $n,
            'tmp_name' => $_FILES[$field]['tmp_name'][$i],
            'error'    => $_FILES[$field]['error'][$i],
        ];
    }
    return $out;
}

function delete_upload(?string $file): void
{
    if ($file) {
        @unlink($GLOBALS['config']['upload_dir'] . '/' . basename($file));
    }
}

function stars(float $r): string
{
    $full = (int)round($r);
    return str_repeat('★', $full) . str_repeat('☆', 5 - $full);
}

/** Per-session CSRF token (created on first use). */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

/** Hidden input to place inside every state-changing form. */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/** Reject any POST whose token is missing or does not match the session's. */
function csrf_verify(): void
{
    $sent = $_POST['csrf_token'] ?? '';
    $real = $_SESSION['csrf'] ?? '';
    if (!is_string($sent) || $real === '' || !hash_equals($real, $sent)) {
        http_response_code(403);
        render('403', ['title' => 'Forbidden']);
        exit;
    }
}
