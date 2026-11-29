<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('student');
$pdo = db();
$userId = (int)current_user()['id'];
$program = current_user()['program_code'] ?? 'CCS';
$ann = $pdo->prepare("SELECT a.title, a.body, a.created_at FROM announcements a LEFT JOIN announcement_programs ap ON ap.announcement_id=a.id LEFT JOIN students s ON s.user_id=? WHERE a.program_id IS NULL OR a.program_id=s.program_id OR ap.program_id=s.program_id GROUP BY a.id ORDER BY a.created_at DESC LIMIT 4");
$ann->execute([$userId]);
$announcements = $ann->fetchAll();
$req = $pdo->prepare("SELECT COUNT(*) FROM document_requests WHERE student_user_id=?");
$req->execute([$userId]); $requestCount=(int)$req->fetchColumn();
$pending = $pdo->prepare("SELECT COUNT(*) FROM document_requests WHERE student_user_id=? AND status='Pending'");
$pending->execute([$userId]); $pendingCount=(int)$pending->fetchColumn();
$pageTitle='My dashboard'; $active='dashboard';
require __DIR__ . '/../includes/header.php';
?>
<div class="page-heading"><div><div class="eyebrow">STUDENT SPACE / <?= e(strtoupper($program)) ?></div><h1>Welcome back, <?= e(explode(' ', current_user()['full_name'])[0]) ?>.</h1><p>Your academic updates and CCS services, all in one place.</p></div><a class="btn-primary compact" href="requests.php">＋ Request a document</a></div>
<div class="student-welcome"><div><span class="eyebrow">YOUR CCS COMMUNITY</span><h2>Stay informed.<br><em>Stay connected.</em></h2><p>Check the latest updates from your program and keep track of your school service requests.</p></div><div class="welcome-mark">CCS<span>/</span><?= e(strtoupper($program)) ?></div></div>
<div class="stat-grid student-stats">
    <article class="stat-card"><div class="stat-top"><span>MY PROGRAM</span><span class="stat-symbol">⌘</span></div><strong class="stat-word"><?= e($program) ?></strong><small>Academic program</small></article>
    <article class="stat-card"><div class="stat-top"><span>MY REQUESTS</span><span class="stat-symbol">⇄</span></div><strong><?= $requestCount ?></strong><small>Total submitted requests</small></article>
    <article class="stat-card stat-accent"><div class="stat-top"><span>AWAITING REVIEW</span><span class="stat-symbol">◷</span></div><strong><?= $pendingCount ?></strong><small>Pending document requests</small></article>
</div>
<section class="surface-card"><div class="section-heading"><div><span class="eyebrow">FROM YOUR DEPARTMENT</span><h2>Latest announcements</h2></div><a class="text-link" href="announcements.php">View all ↗</a></div>
<?php if (!$announcements): ?><div class="empty-state"><span>▤</span><strong>Nothing new for now</strong><p>Department announcements will appear here.</p></div><?php else: ?>
<div class="announcement-grid"><?php foreach ($announcements as $a): ?><article class="announcement-card"><div class="announcement-meta"><span class="tag">CCS UPDATE</span><small><?= e(date('M d, Y', strtotime($a['created_at']))) ?></small></div><h3><?= e($a['title']) ?></h3><p><?= e(mb_strimwidth($a['body'], 0, 190, '…')) ?></p></article><?php endforeach; ?></div>
<?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
