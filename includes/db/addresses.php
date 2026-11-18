<?php
function addresses_for_user(int $userId): array
{
    return q_all('SELECT * FROM addresses WHERE user_id = ? ORDER BY is_default DESC, id DESC', [$userId]);
}

function address_find(int $id): ?array
{
    return q_one('SELECT * FROM addresses WHERE id=?', [$id]);
}

function address_create(int $userId, array $d): int
{
    $pdo = db();
    if (!empty($d['is_default'])) {
        q('UPDATE addresses SET is_default=0 WHERE user_id=?', [$userId]);
    }
    q('INSERT INTO addresses (user_id, label, line1, line2, city, postcode, country, is_default) VALUES (?,?,?,?,?,?,?,?)',
        [$userId, $d['label'], $d['line1'], $d['line2'], $d['city'], $d['postcode'], $d['country'], !empty($d['is_default']) ? 1 : 0]);
    return (int)$pdo->lastInsertId();
}

function address_delete(int $id, int $userId): void
{
    q('DELETE FROM addresses WHERE id=? AND user_id=?', [$id, $userId]);
}

function address_set_default(int $id, int $userId): void
{
    q('UPDATE addresses SET is_default=0 WHERE user_id=?', [$userId]);
    q('UPDATE addresses SET is_default=1 WHERE id=? AND user_id=?', [$id, $userId]);
}
