<a class="card listing-card" href="/listing?id=<?= (int)$l['id'] ?>">
  <div class="thumb">
    <?php if ($l['image']): ?><img src="<?= e(image_url($l['image'])) ?>" alt="" loading="lazy">
    <?php else: ?><span class="thumb-ph"><?= e($l['category_icon']) ?></span><?php endif; ?>
    <?php if ($l['status'] === 'sold'): ?><span class="badge badge-sold">Sold</span>
    <?php elseif (!empty($l['featured'])): ?><span class="badge badge-featured">★ Featured</span><?php endif; ?>
  </div>
  <div class="card-body">
    <div class="price"><?= money($l['price']) ?></div>
    <div class="card-title"><?= e($l['title']) ?></div>
    <div class="card-meta"><?= e($l['category_icon']) ?> <?= e($l['category_name']) ?><?php if ($l['location']): ?> · <?= e($l['location']) ?><?php endif; ?></div>
    <?php if ($l['review_count']): ?><div class="rating"><?= stars((float)$l['avg_rating']) ?> <span class="muted">(<?= (int)$l['review_count'] ?>)</span></div><?php endif; ?>
  </div>
</a>
