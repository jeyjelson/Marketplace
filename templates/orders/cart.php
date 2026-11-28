<h1>Your cart</h1>
<?php if (!$items): ?>
  <div class="empty"><div class="big-emoji">🛒</div><p>Your cart is empty.</p><a class="btn btn-primary" href="/">Start browsing</a></div>
<?php else: ?>
<div class="cart-layout">
  <div class="panel">
    <?php foreach ($items as $i): ?>
    <div class="cart-row">
      <a class="cart-thumb" href="/listing?id=<?= (int)$i['id'] ?>"><?php if ($i['image']): ?><img src="<?= e(image_url($i['image'])) ?>" alt=""><?php else: ?>📦<?php endif; ?></a>
      <div class="grow">
        <a class="strong" href="/listing?id=<?= (int)$i['id'] ?>"><?= e($i['title']) ?></a>
        <div class="muted small">Sold by <?= e($i['seller_name']) ?> · <?= (int)$i['quantity'] ?> in stock</div>
        <form method="post" action="/cart/update" class="inline"><?= csrf_field() ?>
          <input type="hidden" name="listing_id" value="<?= (int)$i['id'] ?>">
          <input type="number" class="qty" name="quantity" min="0" max="<?= (int)$i['quantity'] ?>" value="<?= (int)$i['cart_qty'] ?>">
          <button class="btn btn-sm">Update</button>
        </form>
      </div>
      <div class="right">
        <div class="strong"><?= money($i['price'] * $i['cart_qty']) ?></div>
        <form method="post" action="/cart/remove"><?= csrf_field() ?><input type="hidden" name="listing_id" value="<?= (int)$i['id'] ?>"><button class="link-btn">Remove</button></form>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <aside class="panel summary">
    <h2>Order summary</h2>
    <div class="sum-row"><span>Items</span><span><?= array_sum(array_column($items, 'cart_qty')) ?></span></div>
    <div class="sum-row total"><span>Total</span><span><?= money($total) ?></span></div>
    <a class="btn btn-primary btn-block" href="/checkout">Checkout</a>
    <p class="muted small">Choose a shipping address, payment method and discount code at checkout.</p>
  </aside>
</div>
<?php endif; ?>
