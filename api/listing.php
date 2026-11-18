<?php
// GET /api/listing?id=
header('Content-Type: application/json');

$listing = listing_find((int)($_GET['id'] ?? 0));
if (!$listing) {
    http_response_code(404);
    echo json_encode(['error' => 'Listing not found']);
    exit;
}

$images = array_map(fn($i) => image_url($i['filename']), listing_images((int)$listing['id']));
$reviews = array_map(fn($r) => [
    'user' => $r['user_name'], 'rating' => (int)$r['rating'], 'body' => $r['body'], 'created_at' => $r['created_at'],
], reviews_for_listing((int)$listing['id']));

echo json_encode([
    'id' => (int)$listing['id'], 'title' => $listing['title'], 'description' => $listing['description'],
    'price' => (float)$listing['price'], 'quantity' => (int)$listing['quantity'], 'condition' => $listing['item_condition'],
    'location' => $listing['location'], 'status' => $listing['status'], 'featured' => (bool)$listing['featured'],
    'category' => $listing['category_name'], 'seller' => $listing['seller_name'], 'seller_id' => (int)$listing['seller_id'],
    'images' => $images, 'avg_rating' => $listing['avg_rating'] ? (float)$listing['avg_rating'] : null,
    'reviews' => $reviews, 'created_at' => $listing['created_at'],
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
