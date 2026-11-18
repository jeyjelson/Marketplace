<h1>Admin dashboard</h1>
<?php partial('admin_nav'); ?>
<div class="stats">
  <a class="stat" href="/admin/users"><div class="stat-n"><?= $stats['users'] ?></div><div class="muted">Users</div></a>
  <a class="stat" href="/admin/listings"><div class="stat-n"><?= $stats['listings'] ?></div><div class="muted">Listings</div></a>
  <div class="stat"><div class="stat-n"><?= $stats['orders'] ?></div><div class="muted">Orders</div></div>
  <div class="stat"><div class="stat-n"><?= money($stats['revenue']) ?></div><div class="muted">Total sales</div></div>
  <a class="stat <?= $stats['reports'] ? 'stat-alert' : '' ?>" href="/admin/reports"><div class="stat-n"><?= $stats['reports'] ?></div><div class="muted">Open reports</div></a>
</div>
