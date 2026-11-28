<?php $isBuyer = $me && $me['role'] === 'buyer'; $mine = $me && (int)$me['id'] === (int)$listing['seller_id']; ?>
<p class="crumbs"><a href="/">Browse</a> › <a href="/?category=<?= (int)$listing['category_id'] ?>"><?= e($listing['category_name']) ?></a></p>
<div class="detail">
  <div class="gallery">
    <?php if ($images): ?>
      <img id="main-img" class="gallery-main" src="<?= e(image_url($images[0]['filename'])) ?>" alt="">
      <?php if (count($images) > 1): ?>
        <div class="gallery-thumbs">
          <?php foreach ($images as $img): ?>
            <img src="<?= e(image_url($img['filename'])) ?>" alt="" onclick="document.getElementById('main-img').src=this.src">
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    <?php else: ?>
      <div class="gallery-main thumb-ph big"><?= e($listing['category_icon']) ?></div>
    <?php endif; ?>
  </div>

  <aside class="panel buy-box">
    <?php if ($listing['status'] === 'sold'): ?><span class="badge badge-sold">Sold out</span><?php endif; ?>
    <h1><?= e($listing['title']) ?></h1>
    <div class="price big"><?= money($listing['price']) ?></div>
    <div class="facts">
      <span>📦 <?= e(ucfirst($listing['item_condition'])) ?></span>
      <?php if ($listing['location']): ?><span>📍 <?= e($listing['location']) ?></span><?php endif; ?>
      <span>🗂️ <?= e($listing['category_name']) ?></span>
      <span>🧮 <?= (int)$listing['quantity'] ?> available</span>
    </div>
    <?php if ($listing['review_count']): ?><div class="rating"><?= stars((float)$listing['avg_rating']) ?> <?= e($listing['avg_rating']) ?> <span class="muted">(<?= (int)$listing['review_count'] ?> reviews)</span></div><?php endif; ?>

    <?php if ($isBuyer && !$mine && $listing['status'] === 'active'): ?>
      <form method="post" action="/cart/add" class="buy-actions"><?= csrf_field() ?>
        <input type="hidden" name="listing_id" value="<?= (int)$listing['id'] ?>">
        <input type="number" name="quantity" value="1" min="1" max="<?= (int)$listing['quantity'] ?>" class="qty">
        <button class="btn btn-primary grow">Add to cart</button>
      </form>
      <div class="buy-actions">
        <form method="post" action="/messages/start" class="grow"><?= csrf_field() ?>
          <input type="hidden" name="listing_id" value="<?= (int)$listing['id'] ?>">
          <button class="btn btn-block">💬 Message seller</button>
        </form>
        <form method="post" action="/favourites/toggle"><?= csrf_field() ?>
          <input type="hidden" name="listing_id" value="<?= (int)$listing['id'] ?>">
          <input type="hidden" name="back" value="/listing?id=<?= (int)$listing['id'] ?>">
          <button class="btn" title="<?= $isFav ? 'Remove from favourites' : 'Add to favourites' ?>"><?= $isFav ? '♥' : '♡' ?></button>
        </form>
      </div>
    <?php elseif (!$me): ?>
      <a class="btn btn-primary btn-block" href="/login?next=<?= urlencode('/listing?id=' . $listing['id']) ?>">Log in to buy or message</a>
    <?php endif; ?>

    <?php if ($canManage): ?>
      <div class="manage">
        <a class="btn btn-sm" href="/listing/edit?id=<?= (int)$listing['id'] ?>">Edit</a>
        <form method="post" action="/listing/delete" class="inline" onsubmit="return confirm('Delete this listing?')"><?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= (int)$listing['id'] ?>">
          <button class="btn btn-sm btn-danger">Delete</button>
        </form>
      </div>
    <?php endif; ?>

    <a class="seller-card" href="/seller?id=<?= (int)$listing['seller_id'] ?>">
      <?php partial('avatar', ['u' => ['name' => $listing['seller_name'], 'avatar' => $listing['seller_avatar']], 'size' => 44]); ?>
      <div><div class="muted small">Sold by</div><div class="strong"><?= e($listing['seller_name']) ?></div></div>
    </a>

    <?php if ($me && !$mine): ?>
      <details class="report">
        <summary>🚩 Report listing</summary>
        <form method="post" action="/report" class="form"><?= csrf_field() ?>
          <input type="hidden" name="target_type" value="listing"><input type="hidden" name="target_id" value="<?= (int)$listing['id'] ?>">
          <textarea name="reason" rows="2" placeholder="What's wrong with this listing?" required></textarea>
          <button class="btn btn-sm">Send report</button>
        </form>
      </details>
    <?php endif; ?>
  </aside>
</div>

<section class="panel">
  <h2>Description</h2>
  <p><?= nl2br(e($listing['description'])) ?></p>
</section>

<section class="panel" id="reviews">
  <h2>Reviews</h2>
  <?php if ($isBuyer && !$mine): ?>
    <form method="post" action="/review" class="form review-form"><?= csrf_field() ?>
      <input type="hidden" name="listing_id" value="<?= (int)$listing['id'] ?>">
      <div class="inline">
        <label>Rating
          <select name="rating">
            <?php for ($i = 5; $i >= 1; $i--): ?><option value="<?= $i ?>"><?= str_repeat('★', $i) ?></option><?php endfor; ?>
          </select>
        </label>
      </div>
      <textarea name="body" rows="3" placeholder="Share your thoughts about this item or seller…" required></textarea>
      <button class="btn btn-primary btn-sm">Post review</button>
    </form>
  <?php endif; ?>
  <?php if (!$reviews): ?><p class="muted">No reviews yet.</p><?php endif; ?>
  <?php foreach ($reviews as $r): ?>
    <div class="review">
      <?php partial('avatar', ['u' => ['name' => $r['user_name'], 'avatar' => $r['user_avatar']], 'size' => 36]); ?>
      <div class="grow">
        <div><span class="strong"><?= e($r['user_name']) ?></span> <span class="rating"><?= stars((float)$r['rating']) ?></span> <span class="muted small"><?= nice_date($r['created_at']) ?></span></div>
        <p><?= nl2br(e($r['body'])) ?></p>
        <?php if ($me && (int)$me['id'] !== (int)$r['user_id']): ?>
          <details class="report small"><summary>Report</summary>
            <form method="post" action="/report" class="inline-form"><?= csrf_field() ?>
              <input type="hidden" name="target_type" value="review"><input type="hidden" name="target_id" value="<?= (int)$r['id'] ?>">
              <input name="reason" placeholder="Reason" required><button class="btn btn-sm">Send</button>
            </form>
          </details>
        <?php endif; ?>
      </div>
    </div>
  <?php endforeach; ?>
</section>
