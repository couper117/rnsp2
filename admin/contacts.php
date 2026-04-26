<?php
require_once __DIR__ . '/../config.php';
$admin_title = 'Messages';
require_admin();
$view = null;
if (isset($_GET['view'])) {
    $id   = (int)$_GET['view'];
    $view = db_row("SELECT * FROM contacts WHERE id=$id");
    if ($view && $view['status']==='new') mysqli_query($conn,"UPDATE contacts SET status='read' WHERE id=$id");
}
if (isset($_GET['del'])) {
    $id=(int)$_GET['del'];
    mysqli_query($conn,"DELETE FROM contacts WHERE id=$id");
    go(BASE_URL.'/admin/contacts.php');
}
$msgs  = db_rows("SELECT * FROM contacts ORDER BY status='new' DESC,created_at DESC LIMIT 60");
$unread= db_val("SELECT COUNT(*) c FROM contacts WHERE status='new'");
include __DIR__.'/includes/ah.php';
?>
<div class="page-hd">
  <div><h1>Contact <span>Messages</span></h1><div class="page-hd-sub"><?=$unread?> unread</div></div>
</div>
<div style="display:grid;grid-template-columns:300px 1fr;gap:18px;align-items:start">
  <!-- Message list -->
  <div class="card" style="max-height:70vh;overflow-y:auto">
    <div class="card-header"><h3>Inbox (<?=count($msgs)?>)</h3></div>
    <?php if(empty($msgs)): ?><div class="empty-state"><div class="empty-icon"><i data-lucide="inbox" class="w-4 h-4 inline"></i></div><p>No messages.</p></div>
    <?php else: foreach($msgs as $m): ?>
    <a href="contacts.php?view=<?=$m['id']?>" style="display:block;padding:12px 14px;border-bottom:1px solid var(--border);text-decoration:none;background:<?=$view&&$view['id']==$m['id']?'var(--red-glow)':($m['status']==='new'?'var(--surface2)':'transparent')?>">
      <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:8px">
        <div style="font-weight:<?=$m['status']==='new'?'700':'500'?>;font-size:.83rem;color:var(--text)"><?=e($m['name'])?></div>
        <?= status_badge($m['status']) ?>
      </div>
      <div style="font-size:.74rem;color:var(--muted);margin-top:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?=e($m['subject']??'(no subject)')?></div>
      <div style="font-size:.68rem;color:var(--faint);margin-top:2px"><?=date('d M Y H:i',strtotime($m['created_at']))?></div>
    </a>
    <?php endforeach; endif; ?>
  </div>
  <!-- Message view -->
  <div>
    <?php if(!$view): ?>
    <div class="card"><div class="empty-state"><div class="empty-icon"><i data-lucide="mail" class="w-4 h-4 inline"></i></div><p>Select a message to read it.</p></div></div>
    <?php else: ?>
    <div class="card">
      <div class="card-header">
        <h3><?=e($view['subject']??'Message')?></h3>
        <div style="display:flex;gap:8px">
          <?php if($view['email']): ?><a href="mailto:<?=e($view['email'])?>?subject=Re: <?=e($view['subject']??'')?>" class="btn btn-green btn-sm">Reply by Email</a><?php endif; ?>
          <a href="contacts.php?del=<?=$view['id']?>" class="btn btn-danger btn-sm" data-confirm="Delete this message?">Delete</a>
        </div>
      </div>
      <div class="card-body">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:18px">
          <div><div style="font-size:.62rem;color:var(--muted);text-transform:uppercase;letter-spacing:1px;font-weight:600;margin-bottom:3px">From</div><div style="font-weight:600"><?=e($view['name'])?></div></div>
          <div><div style="font-size:.62rem;color:var(--muted);text-transform:uppercase;letter-spacing:1px;font-weight:600;margin-bottom:3px">Email</div><div><?=e($view['email']??'—')?></div></div>
          <div><div style="font-size:.62rem;color:var(--muted);text-transform:uppercase;letter-spacing:1px;font-weight:600;margin-bottom:3px">Phone</div><div><?=e($view['phone']??'—')?></div></div>
          <div><div style="font-size:.62rem;color:var(--muted);text-transform:uppercase;letter-spacing:1px;font-weight:600;margin-bottom:3px">Date</div><div><?=date('d M Y H:i',strtotime($view['created_at']))?></div></div>
        </div>
        <div style="background:var(--surface2);border-radius:var(--r);padding:16px;font-size:.9rem;line-height:1.7;white-space:pre-wrap"><?=e($view['message'])?></div>
        <?php if($view['email']): ?>
        <div style="margin-top:16px"><a href="mailto:<?=e($view['email'])?>?subject=Re: <?=e($view['subject']??'Your Inquiry')?>" class="btn btn-green"> Reply by Email</a></div>
        <?php endif; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>
</div>
<?php include __DIR__.'/includes/af.php'; ?>
