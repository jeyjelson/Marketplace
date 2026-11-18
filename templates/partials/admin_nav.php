<?php $p = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH); ?>
<div class="chips">
  <?php foreach (['/admin' => 'Overview', '/admin/users' => 'Users', '/admin/listings' => 'Listings', '/admin/categories' => 'Categories', '/admin/reports' => 'Reports'] as $href => $label): ?>
    <a class="chip <?= rtrim($p, '/') === $href ? 'active' : '' ?>" href="<?= $href ?>"><?= $label ?></a>
  <?php endforeach; ?>
</div>
