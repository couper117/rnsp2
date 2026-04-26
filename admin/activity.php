<?php
require_once __DIR__ . '/../config.php';
$admin_title = 'Activity Log';
require_superadmin();
if (isset($_GET['clear'])) {
    mysqli_query($conn,"TRUNCATE TABLE activity_log");
    log_act('Clear Activity Log','','system');
    go(BASE_URL.'/admin/activity.php?ok=cleared');
}
$search = trim($_GET['q'] ?? '');
$mf = trim($_GET['module'] ?? '');
$page = max(1,(int)($_GET['page']??1));
$per  = 50;
$where = 'WHERE 1=1';
if ($search) $where .= " AND (al.action LIKE '%".esc($search)."%' OR al.detail LIKE '%".esc($search)."%' OR u.username LIKE '%".esc($search)."%')";
if ($mf) $where .= " AND al.module='".esc($mf)."'";
$total = db_val("SELECT COUNT(*) c FROM activity_log al LEFT JOIN users u ON u.id=al.user_id $where");
$offset= ($page-1)*$per;
$logs  = db_rows("SELECT al.*,u.username,u.full_name FROM activity_log al LEFT JOIN users u ON u.id=al.user_id $where ORDER BY al.created_at DESC LIMIT $per OFFSET $offset");
$modules = db_rows("SELECT DISTINCT module FROM activity_log WHERE module!='' ORDER BY module");
include __DIR__.'/includes/ah.php';
?>
<div class="page-hd">
  <div><h1>Activity <span>Log</span></h1><div class="page-hd-sub">Complete audit trail of all admin actions</div></div>
  <div class="hd-acts">
    <a href="activity.php?clear=1" class="btn btn-danger btn-sm" data-confirm="Clear ALL activity logs? This cannot be undone."> Clear Log</a>
  </div>
</div>
<?php if(isset($_GET['ok'])): ?><div class="alert alert-success" data-auto-dismiss="3500"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Log cleared.</div><?php endif; ?>
<form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px">
  <input name="q" class="fi" style="width:220px" placeholder="Search action, detail, user..." value="<?=e($search)?>">
  <select name="module" class="fi" style="width:160px"><option value="">All Modules</option><?php foreach($modules as $m): ?><option value="<?=e($m['module'])?>" <?=$mf===$m['module']?'selected':''?>><?=ucfirst(e($m['module']))?></option><?php endforeach; ?></select>
  <button type="submit" class="btn btn-outline btn-sm">Filter</button>
  <?php if($search||$mf): ?><a href="activity.php" class="btn btn-ghost btn-sm">Clear</a><?php endif; ?>
  <span style="font-size:.75rem;color:var(--muted);align-self:center"><?=$total?> entries</span>
</form>
<div class="card">
  <?php if(empty($logs)): ?><div class="empty-state"><div class="empty-icon"><i data-lucide="clipboard-list" class="w-4 h-4 inline"></i></div><p>No activity recorded yet.</p></div>
  <?php else: ?><div style="overflow-x:auto"><table class="tbl">
    <thead><tr><th>Time</th><th>User</th><th>Module</th><th>Action</th><th>Detail</th><th>IP</th></tr></thead>
    <tbody>
    <?php foreach($logs as $l): ?>
    <tr>
      <td class="mono" style="font-size:.7rem;white-space:nowrap"><?=date('d M Y H:i',strtotime($l['created_at']))?></td>
      <td><div style="font-weight:500;font-size:.8rem"><?=e($l['full_name']??'—')?></div><div style="font-size:.7rem;color:var(--muted)"><?=e($l['username']??'')?></div></td>
      <td><span style="background:var(--surface2);padding:2px 7px;border-radius:4px;font-size:.68rem;font-weight:600"><?=e($l['module']??'—')?></span></td>
      <td style="font-weight:600;font-size:.82rem;color:var(--text)"><?=e($l['action'])?></td>
      <td style="font-size:.75rem;color:var(--muted);max-width:200px;overflow:hidden;text-overflow:ellipsis"><?=e($l['detail']??'—')?></td>
      <td class="mono" style="font-size:.7rem;color:var(--faint)"><?=e($l['ip']??'—')?></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php echo paginate($total,$per,$page,'activity.php'.($search?'?q='.urlencode($search):'').($mf?($search?'&':'?').'module='.urlencode($mf):'')); ?>
  <?php endif; ?>
</div>
<?php include __DIR__.'/includes/af.php'; ?>
