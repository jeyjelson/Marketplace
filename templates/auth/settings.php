<div class="narrow">
  <h1>Settings</h1>

  <div class="panel">
    <h2 class="no-mt">Wallet</h2>
    <p>Your balance: <span class="strong big-money">💰 <?= money($user['balance']) ?></span></p>
    <p class="muted small">Every account starts with a demo balance of $100.00. Buyers can pay with it at checkout; sellers are credited when their items sell this way.</p>
  </div>

  <div class="panel">
    <h2 class="no-mt">Change password</h2>
    <form method="post" action="/settings/password" class="form"><?= csrf_field() ?>
      <label>Current password<input type="password" name="current_password" required></label>
      <label>New password<input type="password" name="new_password" minlength="8" required></label>
      <button class="btn btn-primary">Update password</button>
    </form>
  </div>

  <div class="panel">
    <h2 class="no-mt">Shipping addresses</h2>
    <?php if (!$addresses): ?><p class="muted">No saved addresses yet.</p><?php endif; ?>
    <?php foreach ($addresses as $a): ?>
      <div class="address-row">
        <div>
          <span class="strong"><?= e($a['label']) ?></span><?php if ($a['is_default']): ?> <span class="badge badge-ok">default</span><?php endif; ?>
          <div class="muted small"><?= e($a['line1']) ?><?php if ($a['line2']): ?>, <?= e($a['line2']) ?><?php endif; ?>, <?= e($a['city']) ?> <?= e($a['postcode']) ?>, <?= e($a['country']) ?></div>
        </div>
        <div class="actions">
          <?php if (!$a['is_default']): ?>
            <form method="post" action="/settings/address/default" class="inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$a['id'] ?>"><button class="btn btn-sm">Make default</button></form>
          <?php endif; ?>
          <form method="post" action="/settings/address/delete" class="inline" onsubmit="return confirm('Remove this address?')"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$a['id'] ?>"><button class="btn btn-sm btn-danger">Remove</button></form>
        </div>
      </div>
    <?php endforeach; ?>

    <h3>Add an address</h3>
    <form method="post" action="/settings/address/add" class="form"><?= csrf_field() ?>
      <div class="row">
        <label>Label<input name="label" placeholder="Home" value="Home"></label>
      </div>
      <label>Address line 1<input name="line1" required></label>
      <label>Address line 2 <span class="muted">(optional)</span><input name="line2"></label>
      <div class="row">
        <label>City<input name="city" required></label>
        <label>Postcode<input name="postcode" required></label>
        <label>Country<input name="country" required></label>
      </div>
      <label class="inline-check"><input type="checkbox" name="is_default" value="1"> Set as default</label>
      <button class="btn btn-primary">Save address</button>
    </form>
  </div>
</div>
