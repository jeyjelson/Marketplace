<?php
// Loaded by every entry point: config, session, DB layer, helpers.
define('ROOT', dirname(__DIR__));
define('TEMPLATES', ROOT . '/templates');

$GLOBALS['config'] = require ROOT . '/config.php';

session_start();

require __DIR__ . '/helpers.php';
require __DIR__ . '/auth.php';
require __DIR__ . '/audit.php';
require __DIR__ . '/ratelimit.php';
require __DIR__ . '/db/connection.php';
foreach (['users', 'categories', 'listings', 'reviews', 'cart', 'orders', 'messages', 'reports',
          'favourites', 'discounts', 'addresses'] as $m) {
    require __DIR__ . "/db/$m.php";
}
