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

const UPLOAD_MAX_BYTES  = 5 * 1024 * 1024;   // 5 MB
const UPLOAD_MAX_PIXELS = 6000;               // per side; guards against decompression bombs

/**
 * Verify $src really is a JPEG/PNG/GIF/WebP by its content (not its name), then decode it
 * and write a freshly encoded copy to $dest-base. Files containing script markers (<?php, <script)
 * are rejected outright; re-encoding then drops everything that is not pixel data.
 * Returns the extension written ('jpg','png','gif','webp') or null if rejected.
 */
function sanitize_image(string $src, string $destBase): ?string
{
    if (!function_exists('imagecreatefromstring')) {
        error_log('sanitize_image: PHP GD extension missing, refusing upload');
        return null;                                   // fail closed
    }
    $size = @filesize($src);
    if ($size === false || $size < 12 || $size > UPLOAD_MAX_BYTES) {
        return null;
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($src);
    $map = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];
    if (!isset($map[$mime])) {
        return null;
    }
    $info = @getimagesize($src);                       // second, independent check of the header
    if (!$info || $info['mime'] !== $mime || $info[0] < 1 || $info[1] < 1
        || $info[0] > UPLOAD_MAX_PIXELS || $info[1] > UPLOAD_MAX_PIXELS) {
        return null;
    }
    $raw = (string)file_get_contents($src);
    // Reject (don't clean) anything carrying server-side script markers, even inside a valid image.
    if (preg_match('/<\?php|<script/i', $raw)) {
        return null;
    }
    $img = @imagecreatefromstring($raw);
    unset($raw);
    if ($img === false) {
        return null;                                   // not decodable as a real image
    }
    $ext = $map[$mime];
    $dest = "$destBase.$ext";
    $ok = false;
    switch ($ext) {
        case 'jpg':
            $ok = imagejpeg($img, $dest, 88);
            break;
        case 'png':
            imagesavealpha($img, true);
            $ok = imagepng($img, $dest, 6);
            break;
        case 'gif':
            $ok = imagegif($img, $dest);               // animated GIFs keep only the first frame
            break;
        case 'webp':
            imagesavealpha($img, true);
            $ok = imagewebp($img, $dest, 88);
            break;
    }
    imagedestroy($img);
    if (!$ok) {
        @unlink($dest);
        return null;
    }
    @chmod($dest, 0644);
    return $ext;
}

/** Save an uploaded image; returns stored filename or null. */
function save_image(array $file): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        return null;
    }
    // Reject executable-looking names outright (shell.php, a.php.jpg, x.phtml, ...).
    if (isset($file['name']) && preg_match('/\.(php\d?|phtml|phar|pht|phps|inc|cgi|pl|py|sh|asp|aspx|jsp)(\.|$)/i', (string)$file['name'])) {
        return null;
    }
    $base = bin2hex(random_bytes(16));                 // name is ours; the client's filename is ignored
    $ext = sanitize_image($file['tmp_name'], $GLOBALS['config']['upload_dir'] . '/' . $base);
    return $ext ? "$base.$ext" : null;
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
