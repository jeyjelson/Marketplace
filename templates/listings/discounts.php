<div class="page-head"><h1>Discount codes</h1></div>
<p class="muted">A code only applies to items you sell. Buyers enter it at checkout.</p>

<div class="panel">
  <h2 class="no-mt">New code</h2>
  <form method="post" action="/seller/discounts/create" class="form"><?= csrf_field() ?>
    <div class="row">
      <label>Code<input name="code" placeholder="SUMMER10" maxlength="20" style="text-transform:uppercase" required></label>
      <label>Percent off<input type="number" name="percent_off" min="1" max="90" value="10" required></label>
      <label>Max uses <span class="muted">(optional)</span><input type="number" name="max_uses" min="1"></label>
    </div>
    <div class="row-end"><button class="btn btn-primary">Create code</button></div>
  </form>
</div>

<?php if (!$discounts): ?><div class="empty"><p>No discount codes yet.</p></div><?php else: ?>
<div class="panel table-wrap"><table>
  <tr><th>Code</th><th>Off</th><th>Uses</th><th>Status</th><th></th></tr>
  <?php foreach ($discounts as $d): ?>
  <tr>
    <td class="strong"><?= e($d['code']) ?></td>
    <td><?= (int)$d['percent_off'] ?>%</td>
    <td><?= (int)$d['uses_count'] ?><?= $d['max_uses'] ? ' / ' . (int)$d['max_uses'] : '' ?></td>
    <td><span class="badge <?= $d['is_active'] ? 'badge-ok' : 'badge-sold' ?>"><?= $d['is_active'] ? 'active' : 'off' ?></span></td>
    <td><form method="post" action="/seller/discounts/toggle" class="inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$d['id'] ?>"><button class="btn btn-sm"><?= $d['is_active'] ? 'Turn off' : 'Turn on' ?></button></form></td>
  </tr>
  <?php endforeach; ?>
</table></div>
<?php endif; ?>
