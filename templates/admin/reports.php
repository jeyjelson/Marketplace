<h1>Reported content</h1>
<?php partial('admin_nav'); ?>
<?php if (!$reports): ?><div class="empty"><div class="big-emoji">✅</div><p>No reports.</p></div><?php else: ?>
<div class="panel table-wrap"><table>
  <tr><th>Type</th><th>Content</th><th>Reason</th><th>Reporter</th><th>Status</th><th>Actions</th></tr>
  <?php foreach ($reports as $r): ?>
  <tr>
    <td><span class="badge badge-role"><?= e($r['target_type']) ?></span></td>
    <td class="wrap"><?php if ($r['target_summary'] === null): ?><span class="muted">(already removed)</span><?php elseif ($r['target_type'] === 'listing'): ?><a href="/listing?id=<?= (int)$r['target_id'] ?>"><?= e($r['target_summary']) ?></a><?php else: ?>“<?= e(mb_strimwidth($r['target_summary'], 0, 100, '…')) ?>”<?php endif; ?></td>
    <td class="wrap"><?= e($r['reason']) ?></td><td><?= e($r['reporter_name']) ?></td>
    <td><span class="badge <?= $r['status'] === 'open' ? 'badge-warn' : 'badge-ok' ?>"><?= e($r['status']) ?></span></td>
    <td class="actions">
      <?php if ($r['status'] === 'open'): ?>
      <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="report_id" value="<?= (int)$r['id'] ?>">
        <button name="action" value="remove" class="btn btn-sm btn-danger" onclick="return confirm('Remove this content?')">Remove content</button>
        <button name="action" value="dismiss" class="btn btn-sm">Dismiss</button></form>
      <?php endif; ?>
    </td>
  </tr>
  <?php endforeach; ?>
</table></div>
<?php endif; ?>
