<?php
function thread_get_or_create(?int $listingId, int $buyerId, int $sellerId): int
{
    $row = q_one('SELECT id FROM threads WHERE listing_id <=> ? AND buyer_id = ? AND seller_id = ?',
        [$listingId, $buyerId, $sellerId]);
    if ($row) {
        return (int)$row['id'];
    }
    q('INSERT INTO threads (listing_id, buyer_id, seller_id) VALUES (?,?,?)', [$listingId, $buyerId, $sellerId]);
    return (int)db()->lastInsertId();
}

function thread_find(int $id): ?array
{
    return q_one('SELECT t.*, l.title AS listing_title, b.name AS buyer_name, s.name AS seller_name
        FROM threads t
        LEFT JOIN listings l ON l.id = t.listing_id
        JOIN users b ON b.id = t.buyer_id
        JOIN users s ON s.id = t.seller_id
        WHERE t.id = ?', [$id]);
}

function threads_for_user(int $userId): array
{
    return q_all('SELECT t.*, l.title AS listing_title, b.name AS buyer_name, s.name AS seller_name,
            (SELECT body FROM messages m WHERE m.thread_id = t.id ORDER BY m.id DESC LIMIT 1) AS last_body,
            (SELECT created_at FROM messages m WHERE m.thread_id = t.id ORDER BY m.id DESC LIMIT 1) AS last_at,
            (SELECT COUNT(*) FROM messages m WHERE m.thread_id = t.id AND m.sender_id <> ? AND m.is_read = 0) AS unread
        FROM threads t
        LEFT JOIN listings l ON l.id = t.listing_id
        JOIN users b ON b.id = t.buyer_id
        JOIN users s ON s.id = t.seller_id
        WHERE t.buyer_id = ? OR t.seller_id = ?
        ORDER BY last_at DESC, t.id DESC', [$userId, $userId, $userId]);
}

function messages_in_thread(int $threadId): array
{
    return q_all('SELECT m.*, u.name AS sender_name FROM messages m
        JOIN users u ON u.id = m.sender_id WHERE m.thread_id = ? ORDER BY m.id', [$threadId]);
}

function message_add(int $threadId, int $senderId, string $body): void
{
    q('INSERT INTO messages (thread_id, sender_id, body) VALUES (?,?,?)', [$threadId, $senderId, $body]);
}

function thread_mark_read(int $threadId, int $readerId): void
{
    q('UPDATE messages SET is_read=1 WHERE thread_id=? AND sender_id<>?', [$threadId, $readerId]);
}

function unread_count(int $userId): int
{
    return (int)q_val('SELECT COUNT(*) FROM messages m JOIN threads t ON t.id = m.thread_id
        WHERE m.is_read = 0 AND m.sender_id <> ? AND (t.buyer_id = ? OR t.seller_id = ?)', [$userId, $userId, $userId]);
}
