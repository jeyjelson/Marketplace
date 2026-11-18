<?php
function cart_items(int $userId): array
{
    return q_all('SELECT c.quantity AS cart_qty, l.*, u.name AS seller_name,
            (SELECT filename FROM listing_images i WHERE i.listing_id = l.id ORDER BY i.id LIMIT 1) AS image
        FROM cart_items c
        JOIN listings l ON l.id = c.listing_id
        JOIN users u ON u.id = l.seller_id
        WHERE c.user_id = ? ORDER BY l.title', [$userId]);
}

function cart_count(int $userId): int
{
    return (int)q_val('SELECT COALESCE(SUM(quantity),0) FROM cart_items WHERE user_id=?', [$userId]);
}

function cart_add(int $userId, int $listingId, int $qty): void
{
    q('INSERT INTO cart_items (user_id, listing_id, quantity) VALUES (?,?,?)
       ON DUPLICATE KEY UPDATE quantity = quantity + VALUES(quantity)', [$userId, $listingId, $qty]);
}

function cart_set(int $userId, int $listingId, int $qty): void
{
    if ($qty <= 0) {
        cart_remove($userId, $listingId);
        return;
    }
    q('UPDATE cart_items SET quantity=? WHERE user_id=? AND listing_id=?', [$qty, $userId, $listingId]);
}

function cart_remove(int $userId, int $listingId): void
{
    q('DELETE FROM cart_items WHERE user_id=? AND listing_id=?', [$userId, $listingId]);
}
