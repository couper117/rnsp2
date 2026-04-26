<?php
$admin_title = 'Activity Log';
require_once __DIR__ . '/../config.php';
include __DIR__ . '/includes/ah.php';
$logs = [];
if ($conn) {
    $r = mysqli_query($conn, "SELECT l.*, u.full_name uname FROM activity_log l LEFT JOIN users u ON l.user_id=u.id ORDER BY l.created_at DESC LIMIT 300");
    while ($r && $row = mysqli_fetch_assoc($r)) $logs[] = $row;
}
?>
<div class="bc"><a href="dashboard.php">Dashboard</a><span>/</span>Activity Log</div>
<div class="tw">
  <div class="tw-head"><span class="tw-title">Recent Activity (<?= count($logs) ?>)</span></div>
  <table class="at">
    <thead><tr><th>Action</th><th>Detail</th><th>User</th><th>IP</th><th>Time</th></tr></thead>
    <tbody>
    <?php if (empty($logs)): ?>
      <tr><td colspan="5" style="text-align:center;padding:22px;color:var(--g500)">No activity logged yet.</td></tr>
    <?php else: foreach ($logs as $l): ?>
      <tr>
        <td><span class="badge b-nv"><?= e($l['action']) ?></span></td>
        <td style="font-size:.82rem;color:var(--g500);max-width:260px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= e($l['detail'] ?? '—') ?></td>
        <td style="font-size:.82rem"><?= e($l['uname'] ?? 'System') ?></td>
        <td style="font-size:.74rem;color:var(--g400)"><?= e($l['ip'] ?? '') ?></td>
        <td style="font-size:.74rem;color:var(--g500)"><?= date('d M Y H:i:s', strtotime($l['created_at'])) ?></td>
      </tr>
    <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__ . '/includes/af.php'; ?>
