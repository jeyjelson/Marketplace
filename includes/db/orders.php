<?php
/**
 * Turn the buyer's cart into an order. Returns order id, or throws RuntimeException with a message.
 *
 * $discountCode, if given, is only applied to the items sold by the seller who issued it.
 * $paymentMethod 'wallet' deducts the final total from the buyer's balance and credits each
 * seller their share; 'standard' takes no payment (this is a demo app with no payment gateway).
 */
function order_create_from_cart(int $buyerId, ?int $addressId, ?string $discountCode, string $paymentMethod): int
{
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $items = q_all('SELECT c.quantity AS cart_qty, l.* FROM cart_items c
            JOIN listings l ON l.id = c.listing_id WHERE c.user_id = ? FOR UPDATE', [$buyerId]);
        if (!$items) {
            throw new RuntimeException('Your cart is empty.');
        }

        $discount = null;
        if ($discountCode) {
            // a code applies only to the items sold by the seller who created it
            $sellerIds = array_unique(array_column($items, 'seller_id'));
            foreach ($sellerIds as $sid) {
                if ($d = discount_find_active($discountCode, (int)$sid)) {
                    $discount = $d;
                    break;
                }
            }
            if (!$discount) {
                throw new RuntimeException('That discount code is not valid for any item in your cart.');
            }
        }

        $total = 0;
        $discountTotal = 0;
        $perSeller = [];
        foreach ($items as $it) {
            if ($it['status'] !== 'active' || $it['quantity'] < $it['cart_qty']) {
                throw new RuntimeException('"' . $it['title'] . '" does not have enough stock left.');
            }
            if ((int)$it['seller_id'] === $buyerId) {
                throw new RuntimeException('You cannot buy your own listing.');
            }
            $line = $it['price'] * $it['cart_qty'];
            $lineDiscount = 0;
            if ($discount && (int)$it['seller_id'] === (int)$discount['seller_id']) {
                $lineDiscount = round($line * $discount['percent_off'] / 100, 2);
            }
            $total += $line - $lineDiscount;
            $discountTotal += $lineDiscount;
            $perSeller[$it['seller_id']] = ($perSeller[$it['seller_id']] ?? 0) + $line - $lineDiscount;
        }

        if ($paymentMethod === 'wallet' && user_balance($buyerId) < $total) {
            throw new RuntimeException('Insufficient wallet balance for this order.');
        }

        $ship = ['name' => null, 'line1' => null, 'line2' => null, 'city' => null, 'postcode' => null, 'country' => null];
        if ($addressId) {
            $addr = address_find($addressId);
            if ($addr && (int)$addr['user_id'] === $buyerId) {
                $buyer = user_find($buyerId);
                $ship = ['name' => $buyer['name'], 'line1' => $addr['line1'], 'line2' => $addr['line2'],
                         'city' => $addr['city'], 'postcode' => $addr['postcode'], 'country' => $addr['country']];
            }
        }

        q('INSERT INTO orders (buyer_id, total, payment_method, discount_code, discount_amount,
             ship_name, ship_line1, ship_line2, ship_city, ship_postcode, ship_country)
           VALUES (?,?,?,?,?,?,?,?,?,?,?)',
            [$buyerId, $total, $paymentMethod, $discount ? $discountCode : null, $discountTotal,
             $ship['name'], $ship['line1'], $ship['line2'], $ship['city'], $ship['postcode'], $ship['country']]);
        $orderId = (int)$pdo->lastInsertId();

        foreach ($items as $it) {
            q('INSERT INTO order_items (order_id, listing_id, seller_id, title, price, quantity) VALUES (?,?,?,?,?,?)',
                [$orderId, $it['id'], $it['seller_id'], $it['title'], $it['price'], $it['cart_qty']]);
            // MySQL applies SET clauses left to right, so `quantity` below is already decremented
            q("UPDATE listings SET quantity = quantity - ?, status = IF(quantity <= 0, 'sold', status) WHERE id=?",
                [$it['cart_qty'], $it['id']]);
        }

        if ($paymentMethod === 'wallet') {
            user_adjust_balance($buyerId, -$total);
            foreach ($perSeller as $sellerId => $amount) {
                user_adjust_balance((int)$sellerId, $amount);
            }
        }
        if ($discount) {
            discount_increment_uses((int)$discount['id']);
        }

        q('DELETE FROM cart_items WHERE user_id=?', [$buyerId]);
        $pdo->commit();
        return $orderId;
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

function orders_for_buyer(int $buyerId): array
{
    return q_all('SELECT o.*, (SELECT COUNT(*) FROM order_items oi WHERE oi.order_id = o.id) AS item_count
        FROM orders o WHERE o.buyer_id = ? ORDER BY o.created_at DESC, o.id DESC', [$buyerId]);
}

function order_find(int $id): ?array
{
    return q_one('SELECT * FROM orders WHERE id=?', [$id]);
}

function order_items(int $orderId): array
{
    return q_all('SELECT oi.*, u.name AS seller_name FROM order_items oi
        JOIN users u ON u.id = oi.seller_id WHERE oi.order_id = ?', [$orderId]);
}

function sales_for_seller(int $sellerId): array
{
    return q_all('SELECT oi.*, o.created_at, o.status, o.id AS order_id, b.name AS buyer_name
        FROM order_items oi
        JOIN orders o ON o.id = oi.order_id
        JOIN users b ON b.id = o.buyer_id
        WHERE oi.seller_id = ? ORDER BY o.created_at DESC, oi.id DESC', [$sellerId]);
}

function seller_stats(int $sellerId): array
{
    return [
        'active'  => (int)q_val("SELECT COUNT(*) FROM listings WHERE seller_id=? AND status='active'", [$sellerId]),
        'sold'    => (int)q_val('SELECT COALESCE(SUM(quantity),0) FROM order_items WHERE seller_id=?', [$sellerId]),
        'revenue' => (float)q_val('SELECT COALESCE(SUM(price*quantity),0) FROM order_items WHERE seller_id=?', [$sellerId]),
    ];
}

function order_set_status(int $orderId, string $status): void
{
    q('UPDATE orders SET status=? WHERE id=?', [$status, $orderId]);
}

function order_has_seller(int $orderId, int $sellerId): bool
{
    return (bool)q_val('SELECT COUNT(*) FROM order_items WHERE order_id=? AND seller_id=?', [$orderId, $sellerId]);
}
