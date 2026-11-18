<?php
$user = current_user();
$order = order_find((int)($_GET['id'] ?? 0));
if (!$order || (int)$order['buyer_id'] !== (int)$user['id']) not_found();
render('orders/show', ['title' => 'Order #' . $order['id'], 'order' => $order, 'items' => order_items((int)$order['id'])]);
