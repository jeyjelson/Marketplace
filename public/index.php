<?php
// Front controller. Run with:  php -S localhost:8000 -t public public/index.php
require dirname(__DIR__) . '/includes/bootstrap.php';

$path = rtrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/') ?: '/';

// Serve static files that live outside /public (assets + user uploads)
if (preg_match('#^/(assets|uploads)/#', $path)) {
    $file = realpath(ROOT . $path);
    $base = realpath(ROOT . '/' . explode('/', trim($path, '/'))[0]);
    if ($file && is_file($file) && str_starts_with($file, $base . DIRECTORY_SEPARATOR)) {
        $types = ['css' => 'text/css', 'js' => 'application/javascript', 'svg' => 'image/svg+xml',
                  'png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg',
                  'gif' => 'image/gif', 'webp' => 'image/webp'];
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        header('Content-Type: ' . ($types[$ext] ?? 'application/octet-stream'));
        header('X-Content-Type-Options: nosniff');
        header("Content-Security-Policy: default-src 'none'; style-src 'unsafe-inline'; sandbox");
        readfile($file);
        exit;
    }
    http_response_code(404);
    exit;
}

// path => [page logic file, allowed roles]  (null = public, [] = any logged-in user)
$routes = [
    '/'                  => ['listings/index.php', null],
    '/listing'           => ['listings/show.php', null],
    '/listing/new'       => ['listings/create.php', ['seller']],
    '/listing/edit'      => ['listings/edit.php', ['seller', 'admin']],
    '/listing/delete'    => ['listings/delete.php', ['seller', 'admin']],
    '/review'            => ['listings/review.php', ['buyer']],
    '/report'            => ['listings/report.php', []],
    '/seller/dashboard'  => ['listings/dashboard.php', ['seller']],

    '/register'          => ['auth/register.php', null],
    '/login'             => ['auth/login.php', null],
    '/logout'            => ['auth/logout.php', null],
    '/profile'           => ['auth/profile.php', []],
    '/user'              => ['auth/user.php', null],
    '/seller'            => ['auth/seller.php', null],
    '/settings'          => ['auth/settings.php', []],
    '/settings/password' => ['auth/settings_password.php', []],
    '/settings/address/add'    => ['auth/address_add.php', []],
    '/settings/address/delete' => ['auth/address_delete.php', []],
    '/settings/address/default' => ['auth/address_default.php', []],
    '/export'            => ['auth/export.php', []],

    '/favourites'        => ['listings/favourites.php', ['buyer']],
    '/favourites/toggle' => ['listings/favourite_toggle.php', ['buyer']],

    '/cart'              => ['orders/cart.php', ['buyer']],
    '/cart/add'          => ['orders/cart_add.php', ['buyer']],
    '/cart/update'       => ['orders/cart_update.php', ['buyer']],
    '/cart/remove'       => ['orders/cart_remove.php', ['buyer']],
    '/checkout'          => ['orders/checkout.php', ['buyer']],
    '/orders'            => ['orders/index.php', ['buyer']],
    '/order'             => ['orders/show.php', ['buyer']],
    '/order/status'      => ['orders/status.php', ['seller']],

    '/seller/discounts'        => ['listings/discounts.php', ['seller']],
    '/seller/discounts/create' => ['listings/discount_create.php', ['seller']],
    '/seller/discounts/toggle' => ['listings/discount_toggle.php', ['seller']],

    '/messages'          => ['messages/index.php', ['buyer', 'seller']],
    '/messages/thread'   => ['messages/thread.php', ['buyer', 'seller']],
    '/messages/start'    => ['messages/start.php', ['buyer']],

    '/admin'             => ['admin/index.php', ['admin']],
    '/admin/users'       => ['admin/users.php', ['admin']],
    '/admin/listings'    => ['admin/listings.php', ['admin']],
    '/admin/listings/feature' => ['admin/listing_feature.php', ['admin']],
    '/admin/categories'  => ['admin/categories.php', ['admin']],
    '/admin/reports'     => ['admin/reports.php', ['admin']],

    '/api/listings'      => ['api/listings.php', null],
    '/api/listing'       => ['api/listing.php', null],
];

if (!isset($routes[$path])) {
    not_found();
}
[$file, $roles] = $routes[$path];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();   // every state-changing request must carry the session's token
}
if ($roles !== null) {
    require_role(...$roles);
}
require ROOT . '/' . $file;
