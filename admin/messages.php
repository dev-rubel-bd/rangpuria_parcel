<?php
// admin/messages.php
$pageTitle = 'Contact Messages';
require_once 'includes/admin-header.php';

if (isset($_POST['mark_read'])) {
    $db->prepare('UPDATE contact_messages SET is_read=1 WHERE id=:id')->execute([':id'=>(int)$_POST['msg_id']]);
}
if (isset($_POST['delete_msg'])) {
    $db->prepare('DELETE FROM contact_messages WHERE id=:id')->execute([':id'=>(int)$_POST['msg_id']]);
}

$messages = $db->query('SELECT * FROM contact_messages ORDER BY created_at DESC')->fetchAll();
?>

<h5 class="fw-bold mb-4">Contact Messages <span class="badge bg-secondary"><?= count($messages) ?></span></h5>

<?php foreach($messages as $m): ?>
<div class="card border-0 shadow-soft mb-3 <?= !$m['is_read']?'border-start border-primary border-3':'' ?>">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-start">
      <div>
        <h6 class="fw-bold mb-1"><?= sanitize($m['name']) ?> <?php if(!$m['is_read']): ?><span class="badge bg-primary ms-2">New</span><?php endif; ?></h6>
        <div class="text-muted small mb-1"><i class="fas fa-envelope me-1"></i><?= sanitize($m['email']) ?> &nbsp;|&nbsp; <i class="fas fa-clock me-1"></i><?= date('d M Y, g:ia',strtotime($m['created_at'])) ?></div>
        <div class="text-muted small mb-2"><strong>Subject:</strong> <?= sanitize($m['subject']) ?></div>
        <p class="mb-0"><?= nl2br(sanitize($m['message'])) ?></p>
      </div>
      <div class="d-flex gap-1 ms-3">
        <?php if(!$m['is_read']): ?>
        <form method="POST" style="display:inline">
          <input type="hidden" name="msg_id" value="<?= $m['id'] ?>">
          <button type="submit" name="mark_read" class="btn btn-sm btn-outline-success"><i class="fas fa-check"></i></button>
        </form>
        <?php endif; ?>
        <a href="mailto:<?= sanitize($m['email']) ?>?subject=Re: <?= urlencode($m['subject']) ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-reply"></i></a>
        <form method="POST" style="display:inline">
          <input type="hidden" name="msg_id" value="<?= $m['id'] ?>">
          <button type="submit" name="delete_msg" class="btn btn-sm btn-outline-danger btn-delete"><i class="fas fa-trash"></i></button>
        </form>
      </div>
    </div>
  </div>
</div>
<?php endforeach; ?>
<?php if(!$messages): ?><div class="empty-state"><i class="fas fa-envelope fa-3x text-muted mb-3"></i><h5 class="text-muted">No messages yet</h5></div><?php endif; ?>

<?php require_once 'includes/admin-footer.php'; ?>
