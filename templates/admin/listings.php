<h1>Manage listings</h1>
<?php partial('admin_nav'); ?>
<div class="panel table-wrap"><table>
  <tr><th></th><th>Listing</th><th>Seller</th><th>Price</th><th>Status</th><th>Actions</th></tr>
  <?php foreach ($listings as $l): ?>
  <tr>
    <td class="tcell-thumb"><?php if ($l['image']): ?><img src="<?= e(image_url($l['image'])) ?>" alt=""><?php else: ?><span><?= e($l['category_icon']) ?></span><?php endif; ?></td>
    <td><a class="strong" href="/listing?id=<?= (int)$l['id'] ?>"><?= e($l['title']) ?></a><div class="muted small"><?= e($l['category_name']) ?></div></td>
    <td><?= e($l['seller_name']) ?></td><td><?= money($l['price']) ?></td>
    <td><span class="badge <?= $l['status'] === 'sold' ? 'badge-sold' : 'badge-ok' ?>"><?= e($l['status']) ?></span>
      <?php if ($l['featured']): ?><span class="badge badge-featured">★ Featured</span><?php endif; ?></td>
    <td class="actions">
      <a class="btn btn-sm" href="/listing/edit?id=<?= (int)$l['id'] ?>">Edit</a>
      <form method="post" action="/admin/listings/feature" class="inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$l['id'] ?>"><button class="btn btn-sm"><?= $l['featured'] ? 'Unfeature' : 'Feature' ?></button></form>
      <form method="post" action="/listing/delete" class="inline" onsubmit="return confirm('Delete this listing?')"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$l['id'] ?>"><button class="btn btn-sm btn-danger">Delete</button></form>
    </td>
  </tr>
  <?php endforeach; ?>
</table></div>
