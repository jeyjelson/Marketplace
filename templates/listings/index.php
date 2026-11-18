<section class="hero">
  <h1>Find great deals near you</h1>
  <p>Buy and sell second-hand goods with people in your community.</p>
  <form class="hero-search" method="get" action="/">
    <input type="search" name="q" value="<?= e($q) ?>" placeholder="What are you looking for?">
    <?php if ($cat): ?><input type="hidden" name="category" value="<?= (int)$cat ?>"><?php endif; ?>
    <button class="btn btn-primary">Search</button>
  </form>
</section>

<div class="chips">
  <a class="chip <?= !$cat ? 'active' : '' ?>" href="/?<?= http_build_query(['q' => $q, 'sort' => $sort]) ?>">All</a>
  <?php foreach ($categories as $c): ?>
    <a class="chip <?= $cat === (int)$c['id'] ? 'active' : '' ?>" href="/?<?= http_build_query(['q' => $q, 'category' => $c['id'], 'sort' => $sort]) ?>"><?= e($c['icon']) ?> <?= e($c['name']) ?></a>
  <?php endforeach; ?>
</div>

<div class="toolbar">
  <div class="muted"><?= count($listings) ?> listing<?= count($listings) === 1 ? '' : 's' ?><?= $q !== '' ? ' for “' . e($q) . '”' : '' ?></div>
  <form method="get" class="inline">
    <input type="hidden" name="q" value="<?= e($q) ?>"><input type="hidden" name="category" value="<?= (int)$cat ?>">
    <select name="sort" onchange="this.form.submit()">
      <option value="new" <?= $sort === 'new' ? 'selected' : '' ?>>Newest</option>
      <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Price: low to high</option>
      <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Price: high to low</option>
    </select>
  </form>
</div>

<?php if ($listings): ?>
  <div class="grid"><?php foreach ($listings as $l) partial('card', ['l' => $l]); ?></div>
<?php else: ?>
  <div class="empty"><div class="big-emoji">🔍</div><p>No listings match your search.</p></div>
<?php endif; ?>
