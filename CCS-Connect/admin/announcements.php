<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('admin');
$pdo=db();
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $title=trim($_POST['title']??''); $body=trim($_POST['body']??''); $programId=($_POST['program_id']??'')!==''?(int)$_POST['program_id']:null;
    if ($title==='' || $body==='') {
        flash('error','Please provide both a title and announcement details.');
    } else {
        $stmt=$pdo->prepare('INSERT INTO announcements (title, body, program_id, created_by) VALUES (?, ?, ?, ?)');
        $stmt->execute([$title,$body,$programId,(int)current_user()['id']]);
        $announcementId=(int)$pdo->lastInsertId();
        if ($programId===null) {
            $ids=$pdo->query("SELECT id FROM users WHERE role='student' AND is_active=1")->fetchAll(PDO::FETCH_COLUMN);
        } else {
            $q=$pdo->prepare('SELECT s.user_id FROM students s JOIN users u ON u.id=s.user_id WHERE s.program_id=? AND u.is_active=1');
            $q->execute([$programId]); $ids=$q->fetchAll(PDO::FETCH_COLUMN);
        }
        foreach($ids as $id) create_notification($pdo,(int)$id,'New CCS announcement',$title);
        log_activity($pdo,(int)current_user()['id'],'CREATE_ANNOUNCEMENT',$title);
        flash('success','Announcement published successfully.');
    }
    redirect('announcements.php');
}
$programs=$pdo->query('SELECT id,code,name FROM programs WHERE is_active=1 ORDER BY code')->fetchAll();
$items=$pdo->query('SELECT a.*,p.code AS program_code,u.full_name AS author FROM announcements a LEFT JOIN programs p ON p.id=a.program_id JOIN users u ON u.id=a.created_by ORDER BY a.created_at DESC')->fetchAll();
$pageTitle='Announcements';$active='announcements';require __DIR__.'/../includes/header.php';
?>
<div class="page-heading"><div><div class="eyebrow">COMMUNICATION / PUBLISHING</div><h1>Announcements</h1><p>Share relevant updates with the CCS student community.</p></div></div>
<?php if($m=flash('error')): ?><div class="alert alert-error"><?=e($m)?></div><?php endif; ?><?php if($m=flash('success')): ?><div class="alert alert-success"><?=e($m)?></div><?php endif; ?>
<div class="content-grid announcement-admin-grid">
<section class="surface-card"><div class="section-heading"><div><span class="eyebrow">COMPOSE</span><h2>New announcement</h2></div><span class="tag">ADMIN</span></div>
<form method="POST" class="stack-form"><input type="hidden" name="_csrf" value="<?=e(csrf_token())?>">
<label>Announcement title<input name="title" maxlength="180" required placeholder="e.g. CCS General Assembly"></label>
<label>Target program<select name="program_id"><option value="">All CCS programs</option><?php foreach($programs as $p): ?><option value="<?=$p['id']?>"><?=e($p['code'].' — '.$p['name'])?></option><?php endforeach; ?></select></label>
<label>Announcement details<textarea name="body" rows="7" required placeholder="Write the details students need to know..."></textarea></label>
<button class="btn-primary" type="submit">Publish announcement <span>→</span></button></form></section>
<section class="surface-card"><div class="section-heading"><div><span class="eyebrow">PUBLISHED CONTENT</span><h2>Announcement history</h2></div><span class="count-pill"><?=count($items)?> total</span></div>
<?php if(!$items): ?><div class="empty-state"><span>▤</span><strong>No published announcements</strong><p>Your updates will appear here.</p></div><?php else: ?><div class="activity-list"><?php foreach($items as $a): ?><div class="announcement-history"><div class="history-top"><span class="tag"><?=e($a['program_code']??'ALL PROGRAMS')?></span><small><?=e(date('M d, Y',strtotime($a['created_at'])))?></small></div><strong><?=e($a['title'])?></strong><p><?=e(mb_strimwidth($a['body'],0,155,'…'))?></p><small>Published by <?=e($a['author'])?></small></div><?php endforeach; ?></div><?php endif; ?></section>
</div>
<?php require __DIR__.'/../includes/footer.php'; ?>
