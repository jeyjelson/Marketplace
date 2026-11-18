<?php
$user = current_user();
if (!is_post()) not_found();
$orderId = (int)($_POST['order_id'] ?? 0);
$status = $_POST['status'] ?? '';
if (in_array($status, ['placed', 'shipped', 'completed'], true) && order_has_seller($orderId, (int)$user['id'])) {
    order_set_status($orderId, $status);
    flash('success', "Order #$orderId marked $status.");
}
redirect('/seller/dashboard');
