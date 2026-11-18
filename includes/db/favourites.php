<?php
function is_favourited(int $userId, int $listingId): bool
{
    return (bool)q_val('SELECT COUNT(*) FROM favourites WHERE user_id=? AND listing_id=?', [$userId, $listingId]);
}

/** Toggles a favourite on/off. Returns the new state (true = now favourited). */
function favourite_toggle(int $userId, int $listingId): bool
{
    if (is_favourited($userId, $listingId)) {
        q('DELETE FROM favourites WHERE user_id=? AND listing_id=?', [$userId, $listingId]);
        return false;
    }
    q('INSERT INTO favourites (user_id, listing_id) VALUES (?,?)', [$userId, $listingId]);
    return true;
}

function favourites_for_user(int $userId): array
{
    return q_all(LISTING_SELECT . 'JOIN favourites f ON f.listing_id = l.id
        WHERE f.user_id = ? ORDER BY f.created_at DESC', [$userId]);
}
