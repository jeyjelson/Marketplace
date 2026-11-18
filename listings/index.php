<?php
$q = trim($_GET['q'] ?? '');
$cat = (int)($_GET['category'] ?? 0);
$sort = $_GET['sort'] ?? 'new';
render('listings/index', [
    'title'      => 'Browse listings',
    'listings'   => listings_search($q, $cat, $sort),
    'categories' => categories_all(),
    'q' => $q, 'cat' => $cat, 'sort' => $sort,
]);
