<h1>Manage users</h1>
<?php partial('admin_nav'); ?>
<div class="panel table-wrap"><table>
  <tr><th>User</th><th>Role</th><th>Listings</th><th>Joined</th><th>Status</th><th>Actions</th></tr>
  <?php foreach ($users as $u): $self = (int)$u['id'] === (int)$me['id']; ?>
  <tr>
    <td><div class="user-cell"><?php partial('avatar', ['u' => $u, 'size' => 32]); ?><div><a class="strong" href="/user?id=<?= (int)$u['id'] ?>"><?= e($u['name']) ?></a><div class="muted small"><?= e($u['email']) ?></div></div></div></td>
    <td>
      <?php if ($self): ?><span class="badge badge-role"><?= e($u['role']) ?></span> <span class="muted small">(you)</span><?php else: ?>
      <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="action" value="role"><input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
        <select name="role" onchange="this.form.submit()"><?php foreach (['buyer', 'seller', 'admin'] as $r): ?><option <?= $u['role'] === $r ? 'selected' : '' ?>><?= $r ?></option><?php endforeach; ?></select></form>
      <?php endif; ?>
    </td>
    <td><?= (int)$u['listing_count'] ?></td><td><?= nice_date($u['created_at']) ?></td>
    <td><span class="badge <?= $u['is_active'] ? 'badge-ok' : 'badge-sold' ?>"><?= $u['is_active'] ? 'active' : 'disabled' ?></span></td>
    <td class="actions">
      <?php if (!$self): ?>
        <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>"><button class="btn btn-sm"><?= $u['is_active'] ? 'Disable' : 'Enable' ?></button></form>
        <form method="post" class="inline" onsubmit="return confirm('Delete this user and all their data?')"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>"><button class="btn btn-sm btn-danger">Delete</button></form>
      <?php endif; ?>
    </td>
  </tr>
  <?php endforeach; ?>
</table></div>
