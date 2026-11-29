<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('student');$pdo=db();$userId=(int)current_user()['id'];
$stmt=$pdo->prepare("SELECT DISTINCT a.*,p.code AS program_code FROM announcements a JOIN students s ON s.user_id=? LEFT JOIN programs p ON p.id=a.program_id LEFT JOIN announcement_programs ap ON ap.announcement_id=a.id WHERE a.program_id IS NULL OR a.program_id=s.program_id OR ap.program_id=s.program_id ORDER BY a.created_at DESC");
$stmt->execute([$userId]);$items=$stmt->fetchAll();
$pageTitle='Announcements';$active='announcements';require __DIR__.'/../includes/header.php';
?>
<div class="page-heading"><div><div class="eyebrow">CCS BULLETIN / UPDATES</div><h1>Announcements</h1><p>Updates published by your College of Computer Studies.</p></div></div>
<section class="surface-card"><div class="section-heading"><div><span class="eyebrow">LATEST FROM CCS</span><h2>Department bulletin</h2></div><span class="count-pill"><?=count($items)?> updates</span></div>
<?php if(!$items): ?><div class="empty-state"><span>▤</span><strong>No announcements available</strong><p>Check back later for department updates.</p></div><?php else: ?><div class="announcement-grid"><?php foreach($items as $a): ?><article class="announcement-card"><div class="announcement-meta"><span class="tag"><?=e($a['program_code']??'ALL PROGRAMS')?></span><small><?=e(date('M d, Y',strtotime($a['created_at'])))?></small></div><h3><?=e($a['title'])?></h3><p class="announcement-body"><?=nl2br(e($a['body']))?></p></article><?php endforeach; ?></div><?php endif; ?></section>
<?php require __DIR__.'/../includes/footer.php'; ?>
