<?php
function categories_all(): array
{
    return q_all('SELECT * FROM categories ORDER BY name');
}

function categories_with_counts(): array
{
    return q_all('SELECT c.*, (SELECT COUNT(*) FROM listings l WHERE l.category_id = c.id) AS listing_count
        FROM categories c ORDER BY c.name');
}

function category_find(int $id): ?array
{
    return q_one('SELECT * FROM categories WHERE id=?', [$id]);
}

function category_create(string $name, string $icon): void
{
    q('INSERT INTO categories (name, icon) VALUES (?,?)', [$name, $icon]);
}

function category_update(int $id, string $name, string $icon): void
{
    q('UPDATE categories SET name=?, icon=? WHERE id=?', [$name, $icon, $id]);
}

/** Returns false (and leaves the category alone) if listings still use it. */
function category_delete(int $id): bool
{
    if ((int)q_val('SELECT COUNT(*) FROM listings WHERE category_id=?', [$id]) > 0) {
        return false;
    }
    q('DELETE FROM categories WHERE id=?', [$id]);
    return true;
}
