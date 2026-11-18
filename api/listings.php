<?php
// GET /api/listings?q=&category=&sort=
header('Content-Type: application/json');

$rows = listings_search(trim($_GET['q'] ?? ''), (int)($_GET['category'] ?? 0), $_GET['sort'] ?? 'new');
$out = array_map(function ($l) {
    return [
        'id' => (int)$l['id'], 'title' => $l['title'], 'description' => $l['description'],
        'price' => (float)$l['price'], 'quantity' => (int)$l['quantity'], 'condition' => $l['item_condition'],
        'location' => $l['location'], 'status' => $l['status'], 'featured' => (bool)$l['featured'],
        'category' => $l['category_name'], 'seller' => $l['seller_name'],
        'image' => image_url($l['image']), 'avg_rating' => $l['avg_rating'] ? (float)$l['avg_rating'] : null,
        'review_count' => (int)$l['review_count'], 'created_at' => $l['created_at'],
    ];
}, $rows);

echo json_encode(['count' => count($out), 'listings' => $out], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
