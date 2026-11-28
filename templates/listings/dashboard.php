<div class="page-head"><h1>Seller dashboard</h1><a class="btn btn-primary" href="/listing/new">+ New listing</a></div>
<div class="stats">
  <div class="stat"><div class="stat-n"><?= $stats['active'] ?></div><div class="muted">Active listings</div></div>
  <div class="stat"><div class="stat-n"><?= $stats['sold'] ?></div><div class="muted">Items sold</div></div>
  <div class="stat"><div class="stat-n"><?= money($stats['revenue']) ?></div><div class="muted">Revenue</div></div>
</div>

<h2>Your listings</h2>
<?php if (!$listings): ?><div class="empty"><p>You haven't listed anything yet.</p></div><?php else: ?>
<div class="panel table-wrap"><table>
  <tr><th></th><th>Title</th><th>Price</th><th>Stock</th><th>Status</th><th></th></tr>
  <?php foreach ($listings as $l): ?>
  <tr>
    <td class="tcell-thumb"><?php if ($l['image']): ?><img src="<?= e(image_url($l['image'])) ?>" alt=""><?php else: ?><span><?= e($l['category_icon']) ?></span><?php endif; ?></td>
    <td><a href="/listing?id=<?= (int)$l['id'] ?>" class="strong"><?= e($l['title']) ?></a><div class="muted small"><?= e($l['category_name']) ?></div></td>
    <td><?= money($l['price']) ?></td><td><?= (int)$l['quantity'] ?></td>
    <td><span class="badge <?= $l['status'] === 'sold' ? 'badge-sold' : 'badge-ok' ?>"><?= e($l['status']) ?></span></td>
    <td class="actions">
      <a class="btn btn-sm" href="/listing/edit?id=<?= (int)$l['id'] ?>">Edit</a>
      <form method="post" action="/listing/delete" class="inline" onsubmit="return confirm('Delete this listing?')"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$l['id'] ?>"><button class="btn btn-sm btn-danger">Delete</button></form>
    </td>
  </tr>
  <?php endforeach; ?>
</table></div>
<?php endif; ?>

<h2>Your sales</h2>
<?php if (!$sales): ?><div class="empty"><p>No sales yet.</p></div><?php else: ?>
<div class="panel table-wrap"><table>
  <tr><th>Order</th><th>Item</th><th>Qty</th><th>Total</th><th>Buyer</th><th>Date</th><th>Status</th></tr>
  <?php foreach ($sales as $s): ?>
  <tr>
    <td>#<?= (int)$s['order_id'] ?></td><td><?= e($s['title']) ?></td><td><?= (int)$s['quantity'] ?></td>
    <td><?= money($s['price'] * $s['quantity']) ?></td><td><?= e($s['buyer_name']) ?></td><td><?= nice_date($s['created_at']) ?></td>
    <td>
      <form method="post" action="/order/status" class="inline"><?= csrf_field() ?>
        <input type="hidden" name="order_id" value="<?= (int)$s['order_id'] ?>">
        <select name="status" onchange="this.form.submit()">
          <?php foreach (['placed', 'shipped', 'completed'] as $st): ?><option <?= $s['status'] === $st ? 'selected' : '' ?>><?= $st ?></option><?php endforeach; ?>
        </select>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table></div>
<?php endif; ?>
