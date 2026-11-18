<?php
$profile = user_find((int)($_GET['id'] ?? 0));
if (!$profile || $profile['role'] !== 'seller') not_found();
$listings = array_values(array_filter(listings_by_seller((int)$profile['id']), fn($l) => $l['status'] === 'active'));
render('auth/seller', [
    'title'    => $profile['name'],
    'profile'  => $profile,
    'listings' => $listings,
    'rating'   => seller_rating((int)$profile['id']),
]);
