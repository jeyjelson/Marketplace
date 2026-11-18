<?php
$user = current_user();
$uid = (int)$user['id'];

if (!is_post()) {
    render('orders/checkout', [
        'title'     => 'Checkout',
        'items'     => cart_items($uid),
        'addresses' => addresses_for_user($uid),
        'balance'   => user_balance($uid),
    ]);
    exit;
}

$addressId = (int)($_POST['address_id'] ?? 0) ?: null;
$discountCode = trim($_POST['discount_code'] ?? '') ?: null;
$paymentMethod = ($_POST['payment_method'] ?? 'standard') === 'wallet' ? 'wallet' : 'standard';

try {
    $orderId = order_create_from_cart($uid, $addressId, $discountCode ? strtoupper($discountCode) : null, $paymentMethod);
    flash('success', "Order #$orderId placed. Thank you!");
    redirect('/order?id=' . $orderId);
} catch (RuntimeException $e) {
    flash('error', $e->getMessage());
    redirect('/checkout');
}
