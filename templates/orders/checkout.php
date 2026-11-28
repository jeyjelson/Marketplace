<?php $total = array_sum(array_map(fn($i) => $i['price'] * $i['cart_qty'], $items)); ?>
<p class="crumbs"><a href="/cart">← Back to cart</a></p>
<h1>Checkout</h1>
<?php if (!$items): ?>
  <div class="empty"><p>Your cart is empty.</p><a class="btn btn-primary" href="/">Browse listings</a></div>
<?php else: ?>
<form method="post" action="/checkout" class="cart-layout"><?= csrf_field() ?>
  <div class="panel form">
    <h2 class="no-mt">Shipping address</h2>
    <?php if ($addresses): ?>
      <?php foreach ($addresses as $a): ?>
        <label class="role-opt" style="flex-direction:row;align-items:flex-start;gap:10px">
          <input type="radio" name="address_id" value="<?= (int)$a['id'] ?>" <?= $a['is_default'] ? 'checked' : '' ?>>
          <span><b><?= e($a['label']) ?></b><br><span class="muted small"><?= e($a['line1']) ?><?php if ($a['line2']): ?>, <?= e($a['line2']) ?><?php endif; ?>, <?= e($a['city']) ?> <?= e($a['postcode']) ?>, <?= e($a['country']) ?></span></span>
        </label>
      <?php endforeach; ?>
    <?php else: ?>
      <p class="muted small">No saved addresses. <a href="/settings">Add one in settings</a>, or continue without one.</p>
    <?php endif; ?>

    <h2>Payment method</h2>
    <label class="role-opt" style="flex-direction:row;align-items:center;gap:10px">
      <input type="radio" name="payment_method" value="standard" checked>
      <span>Standard checkout <span class="muted small">— demo only, no payment is taken</span></span>
    </label>
    <label class="role-opt" style="flex-direction:row;align-items:center;gap:10px">
      <input type="radio" name="payment_method" value="wallet">
      <span>Pay with wallet balance <span class="muted small">(💰 <?= money($balance) ?> available)</span></span>
    </label>

    <h2>Discount code</h2>
    <label>Code <span class="muted small">(applies only to items from the seller who issued it)</span>
      <input name="discount_code" placeholder="e.g. SUMMER10" style="text-transform:uppercase">
    </label>
  </div>

  <aside class="panel summary">
    <h2 class="no-mt">Order summary</h2>
    <?php foreach ($items as $i): ?>
      <div class="sum-row"><span><?= (int)$i['cart_qty'] ?>× <?= e($i['title']) ?></span><span><?= money($i['price'] * $i['cart_qty']) ?></span></div>
    <?php endforeach; ?>
    <div class="sum-row total"><span>Total</span><span><?= money($total) ?></span></div>
    <button class="btn btn-primary btn-block">Place order</button>
  </aside>
</form>
<?php endif; ?>
