<?php
render('admin/index', [
    'title' => 'Admin dashboard',
    'stats' => [
        'users'    => (int)q_val('SELECT COUNT(*) FROM users'),
        'listings' => (int)q_val('SELECT COUNT(*) FROM listings'),
        'orders'   => (int)q_val('SELECT COUNT(*) FROM orders'),
        'revenue'  => (float)q_val('SELECT COALESCE(SUM(total),0) FROM orders'),
        'reports'  => reports_open_count(),
    ],
]);
