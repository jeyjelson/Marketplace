<?php
function discounts_for_seller(int $sellerId): array
{
    return q_all('SELECT * FROM discount_codes WHERE seller_id = ? ORDER BY created_at DESC, id DESC', [$sellerId]);
}

function discount_create(int $sellerId, string $code, int $percentOff, ?int $maxUses): bool
{
    try {
        q('INSERT INTO discount_codes (seller_id, code, percent_off, max_uses) VALUES (?,?,?,?)',
            [$sellerId, $code, $percentOff, $maxUses]);
        return true;
    } catch (PDOException $e) {
        return false; // most likely a duplicate code for this seller
    }
}

function discount_toggle(int $id, int $sellerId): void
{
    q('UPDATE discount_codes SET is_active = NOT is_active WHERE id=? AND seller_id=?', [$id, $sellerId]);
}

/** Looks up an active, not-yet-exhausted code for a specific seller. */
function discount_find_active(string $code, int $sellerId): ?array
{
    return q_one("SELECT * FROM discount_codes
        WHERE code = ? AND seller_id = ? AND is_active = 1
          AND (max_uses IS NULL OR uses_count < max_uses)", [$code, $sellerId]);
}

function discount_increment_uses(int $id): void
{
    q('UPDATE discount_codes SET uses_count = uses_count + 1 WHERE id=?', [$id]);
}
