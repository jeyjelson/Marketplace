<?php
function user_find(int $id): ?array
{
    return q_one('SELECT * FROM users WHERE id = ?', [$id]);
}

function user_by_email(string $email): ?array
{
    return q_one('SELECT * FROM users WHERE email = ?', [$email]);
}

function user_create(string $name, string $email, string $password, string $role): int
{
    q('INSERT INTO users (name, email, password_hash, role) VALUES (?,?,?,?)',
        [$name, $email, password_hash($password, PASSWORD_DEFAULT), $role]);
    return (int)db()->lastInsertId();
}

function user_update_profile(int $id, string $name, string $bio, ?string $avatar): void
{
    if ($avatar) {
        q('UPDATE users SET name=?, bio=?, avatar=? WHERE id=?', [$name, $bio, $avatar, $id]);
    } else {
        q('UPDATE users SET name=?, bio=? WHERE id=?', [$name, $bio, $id]);
    }
}

function user_set_password(int $id, string $password): void
{
    q('UPDATE users SET password_hash=? WHERE id=?', [password_hash($password, PASSWORD_DEFAULT), $id]);
}

function users_all(): array
{
    return q_all('SELECT u.*,
            (SELECT COUNT(*) FROM listings l WHERE l.seller_id = u.id) AS listing_count
        FROM users u ORDER BY u.created_at DESC, u.id DESC');
}

function user_set_role(int $id, string $role): void
{
    q('UPDATE users SET role=? WHERE id=?', [$role, $id]);
}

function user_set_active(int $id, bool $active): void
{
    q('UPDATE users SET is_active=? WHERE id=?', [$active ? 1 : 0, $id]);
}

function user_delete(int $id): void
{
    q('DELETE FROM users WHERE id=?', [$id]);
}

function user_balance(int $id): float
{
    return (float)q_val('SELECT balance FROM users WHERE id=?', [$id]);
}

/** Adds (or, with a negative amount, subtracts) from a user's wallet balance. */
function user_adjust_balance(int $id, float $amount): void
{
    q('UPDATE users SET balance = balance + ? WHERE id=?', [$amount, $id]);
}

function seller_rating(int $sellerId): array
{
    $row = q_one("SELECT ROUND(AVG(r.rating),1) AS avg_rating, COUNT(*) AS review_count
        FROM reviews r JOIN listings l ON l.id = r.listing_id WHERE l.seller_id = ?", [$sellerId]);
    return ['avg_rating' => $row['avg_rating'] ? (float)$row['avg_rating'] : null, 'review_count' => (int)$row['review_count']];
}

function sellers_all(): array
{
    return q_all("SELECT u.*,
            (SELECT COUNT(*) FROM listings l WHERE l.seller_id = u.id AND l.status='active') AS active_count,
            (SELECT ROUND(AVG(r.rating),1) FROM reviews r JOIN listings l ON l.id = r.listing_id WHERE l.seller_id = u.id) AS avg_rating,
            (SELECT COUNT(*) FROM reviews r JOIN listings l ON l.id = r.listing_id WHERE l.seller_id = u.id) AS review_count
        FROM users u WHERE u.role = 'seller' AND u.is_active = 1 ORDER BY u.name");
}
