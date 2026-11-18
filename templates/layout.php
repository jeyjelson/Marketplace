<?php $me = current_user(); ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> · Marketplace</title>
<link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<header class="topbar">
  <div class="container topbar-inner">
    <a class="brand" href="/"><span class="brand-mark">🛍️</span> Marketplace</a>
    <form class="searchbar" action="/" method="get">
      <input type="search" name="q" placeholder="Search listings…" value="<?= e($_GET['q'] ?? '') ?>">
    </form>
    <nav class="nav">
      <a href="/">Browse</a>
      <?php if ($me): ?>
        <?php if ($me['role'] === 'buyer'): ?>
          <a href="/favourites">Favourites</a>
          <a href="/cart">Cart<?php if ($n = cart_count((int)$me['id'])): ?> <span class="pill"><?= $n ?></span><?php endif; ?></a>
          <a href="/orders">Orders</a>
        <?php elseif ($me['role'] === 'seller'): ?>
          <a href="/seller/dashboard">Dashboard</a>
          <a href="/seller/discounts">Discounts</a>
          <a href="/listing/new" class="btn btn-primary btn-sm">+ Sell</a>
        <?php else: ?>
          <a href="/admin">Admin</a>
        <?php endif; ?>
        <?php if ($me['role'] !== 'admin'): ?>
          <a href="/messages">Messages<?php if ($n = unread_count((int)$me['id'])): ?> <span class="pill"><?= $n ?></span><?php endif; ?></a>
          <a href="/settings" class="wallet" title="Wallet balance">💰 <?= money($me['balance']) ?></a>
        <?php endif; ?>
        <a href="/profile" class="nav-user"><?php partial('avatar', ['u' => ['name' => $me['name'], 'avatar' => $me['avatar']], 'size' => 30]); ?><span><?= e(explode(' ', $me['name'])[0]) ?></span></a>
        <a href="/logout" class="muted">Log out</a>
      <?php else: ?>
        <a href="/login">Log in</a>
        <a href="/register" class="btn btn-primary btn-sm">Sign up</a>
      <?php endif; ?>
    </nav>
  </div>
</header>

<main class="container">
  <?php foreach (pull_flashes() as $f): ?>
    <div class="alert alert-<?= e($f['type']) ?>"><?= e($f['msg']) ?></div>
  <?php endforeach; ?>
  <?= $content ?>
</main>

<footer class="footer">Marketplace · local demo build · synthetic data only</footer>
</body>
</html>
