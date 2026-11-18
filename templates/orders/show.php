<p class="crumbs"><a href="/orders">← All orders</a></p>
<div class="page-head"><h1>Order #<?= (int)$order['id'] ?></h1><span class="badge badge-ok"><?= e($order['status']) ?></span></div>
<p class="muted">Placed on <?= nice_date($order['created_at']) ?></p>
<div class="panel table-wrap"><table>
  <tr><th>Item</th><th>Seller</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr>
  <?php foreach ($items as $i): ?>
  <tr>
    <td><?php if ($i['listing_id']): ?><a href="/listing?id=<?= (int)$i['listing_id'] ?>"><?= e($i['title']) ?></a><?php else: ?><?= e($i['title']) ?> <span class="muted small">(listing removed)</span><?php endif; ?></td>
    <td><?= e($i['seller_name']) ?></td><td><?= money($i['price']) ?></td><td><?= (int)$i['quantity'] ?></td><td><?= money($i['price'] * $i['quantity']) ?></td>
  </tr>
  <?php endforeach; ?>
  <?php if ($order['discount_amount'] > 0): ?>
  <tr><td colspan="4" class="right muted">Discount (<?= e($order['discount_code']) ?>)</td><td class="muted">-<?= money($order['discount_amount']) ?></td></tr>
  <?php endif; ?>
  <tr class="total-row"><td colspan="4" class="right">Total</td><td class="strong"><?= money($order['total']) ?></td></tr>
</table></div>

<div class="stats">
  <div class="stat"><div class="muted small">Payment method</div><div class="strong"><?= $order['payment_method'] === 'wallet' ? '💰 Wallet' : 'Standard (demo)' ?></div></div>
  <?php if ($order['ship_line1']): ?>
    <div class="stat">
      <div class="muted small">Shipping address</div>
      <div class="strong"><?= e($order['ship_name']) ?></div>
      <div class="muted small"><?= e($order['ship_line1']) ?><?php if ($order['ship_line2']): ?>, <?= e($order['ship_line2']) ?><?php endif; ?>, <?= e($order['ship_city']) ?> <?= e($order['ship_postcode']) ?>, <?= e($order['ship_country']) ?></div>
    </div>
  <?php endif; ?>
</div>
