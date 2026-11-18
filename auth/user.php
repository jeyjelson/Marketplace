<?php
$profile = user_find((int)($_GET['id'] ?? 0));
if (!$profile) not_found();
$listings = $profile['role'] === 'seller'
    ? array_values(array_filter(listings_by_seller((int)$profile['id']), fn($l) => $l['status'] === 'active'))
    : [];
render('auth/user', ['title' => $profile['name'], 'profile' => $profile, 'listings' => $listings]);
