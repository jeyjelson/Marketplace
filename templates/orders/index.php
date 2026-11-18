<h1>Your orders</h1>
<?php if (!$orders): ?>
  <div class="empty"><div class="big-emoji">📦</div><p>You haven't placed any orders yet.</p><a class="btn btn-primary" href="/">Browse listings</a></div>
<?php else: ?>
<div class="panel table-wrap"><table>
  <tr><th>Order</th><th>Date</th><th>Items</th><th>Total</th><th>Status</th><th></th></tr>
  <?php foreach ($orders as $o): ?>
  <tr>
    <td class="strong">#<?= (int)$o['id'] ?></td><td><?= nice_date($o['created_at']) ?></td><td><?= (int)$o['item_count'] ?></td>
    <td><?= money($o['total']) ?></td><td><span class="badge badge-ok"><?= e($o['status']) ?></span></td>
    <td><a class="btn btn-sm" href="/order?id=<?= (int)$o['id'] ?>">View</a></td>
  </tr>
  <?php endforeach; ?>
</table></div>
<?php endif; ?>
