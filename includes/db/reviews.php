<?php
function reviews_for_listing(int $listingId): array
{
    return q_all('SELECT r.*, u.name AS user_name, u.avatar AS user_avatar
        FROM reviews r JOIN users u ON u.id = r.user_id
        WHERE r.listing_id = ? ORDER BY r.created_at DESC, r.id DESC', [$listingId]);
}

function review_add(int $listingId, int $userId, int $rating, string $body): void
{
    q('INSERT INTO reviews (listing_id, user_id, rating, body) VALUES (?,?,?,?)',
        [$listingId, $userId, $rating, $body]);
}

function review_find(int $id): ?array
{
    return q_one('SELECT * FROM reviews WHERE id=?', [$id]);
}

function review_delete(int $id): void
{
    q('DELETE FROM reviews WHERE id=?', [$id]);
}
