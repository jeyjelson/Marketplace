<?php
const LISTING_SELECT = 'SELECT l.*, c.name AS category_name, c.icon AS category_icon,
        u.name AS seller_name, u.avatar AS seller_avatar,
        (SELECT filename FROM listing_images i WHERE i.listing_id = l.id ORDER BY i.id LIMIT 1) AS image,
        (SELECT ROUND(AVG(rating),1) FROM reviews r WHERE r.listing_id = l.id) AS avg_rating,
        (SELECT COUNT(*) FROM reviews r WHERE r.listing_id = l.id) AS review_count
    FROM listings l
    JOIN categories c ON c.id = l.category_id
    JOIN users u ON u.id = l.seller_id ';

function listings_search(string $search = '', int $category = 0, string $sort = 'new'): array
{
    $where = ["l.status = 'active'"];
    $params = [];
    if ($search !== '') {
        $where[] = '(l.title LIKE ? OR l.description LIKE ?)';
        $params[] = "%$search%";
        $params[] = "%$search%";
    }
    if ($category > 0) {
        $where[] = 'l.category_id = ?';
        $params[] = $category;
    }
    $order = match ($sort) {
        'price_asc'  => 'l.price ASC',
        'price_desc' => 'l.price DESC',
        default      => 'l.featured DESC, l.created_at DESC, l.id DESC',
    };
    return q_all(LISTING_SELECT . 'WHERE ' . implode(' AND ', $where) . " ORDER BY $order LIMIT 60", $params);
}

function listing_find(int $id): ?array
{
    return q_one(LISTING_SELECT . 'WHERE l.id = ?', [$id]);
}

function listing_images(int $listingId): array
{
    return q_all('SELECT * FROM listing_images WHERE listing_id = ? ORDER BY id', [$listingId]);
}

function listings_by_seller(int $sellerId): array
{
    return q_all(LISTING_SELECT . 'WHERE l.seller_id = ? ORDER BY l.created_at DESC, l.id DESC', [$sellerId]);
}

function listings_all(): array
{
    return q_all(LISTING_SELECT . 'ORDER BY l.created_at DESC, l.id DESC');
}

function listing_create(int $sellerId, array $d): int
{
    q('INSERT INTO listings (seller_id, category_id, title, description, price, quantity, item_condition, location)
       VALUES (?,?,?,?,?,?,?,?)',
        [$sellerId, $d['category_id'], $d['title'], $d['description'], $d['price'],
         $d['quantity'], $d['item_condition'], $d['location']]);
    return (int)db()->lastInsertId();
}

function listing_update(int $id, array $d): void
{
    q("UPDATE listings SET category_id=?, title=?, description=?, price=?, quantity=?,
         item_condition=?, location=?, status = IF(? > 0, 'active', 'sold') WHERE id=?",
        [$d['category_id'], $d['title'], $d['description'], $d['price'], $d['quantity'],
         $d['item_condition'], $d['location'], $d['quantity'], $id]);
}

function listing_add_image(int $listingId, string $filename): void
{
    q('INSERT INTO listing_images (listing_id, filename) VALUES (?,?)', [$listingId, $filename]);
}

function listing_remove_images(int $listingId, array $imageIds): void
{
    foreach ($imageIds as $imgId) {
        $row = q_one('SELECT * FROM listing_images WHERE id=? AND listing_id=?', [(int)$imgId, $listingId]);
        if ($row) {
            delete_upload($row['filename']);
            q('DELETE FROM listing_images WHERE id=?', [$row['id']]);
        }
    }
}

function listing_delete(int $id): void
{
    foreach (listing_images($id) as $img) {
        delete_upload($img['filename']);
    }
    q('DELETE FROM listings WHERE id=?', [$id]);
}

function listing_set_featured(int $id, bool $featured): void
{
    q('UPDATE listings SET featured=? WHERE id=?', [$featured ? 1 : 0, $id]);
}
