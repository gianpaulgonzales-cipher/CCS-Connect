<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('admin');
$pdo = db();
$counts = [
    'students' => (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='student' AND is_active=1")->fetchColumn(),
    'programs' => (int)$pdo->query("SELECT COUNT(*) FROM programs WHERE is_active=1")->fetchColumn(),
    'announcements' => (int)$pdo->query("SELECT COUNT(*) FROM announcements")->fetchColumn(),
    'requests' => (int)$pdo->query("SELECT COUNT(*) FROM document_requests WHERE status='Pending'")->fetchColumn(),
];
$recent = $pdo->query("SELECT a.title, a.created_at, p.code AS program_code FROM announcements a LEFT JOIN programs p ON p.id=a.program_id ORDER BY a.created_at DESC LIMIT 5")->fetchAll();
$pageTitle = 'Overview'; $active = 'dashboard';
require __DIR__ . '/../includes/header.php';
?>
<div class="page-heading"><div><div class="eyebrow">CONTROL CENTRE / CCS</div><h1>Good day, <?= e(explode(' ', current_user()['full_name'])[0]) ?>.</h1><p>Here is what is happening across the College of Computer Studies.</p></div><a class="btn-primary compact" href="announcements.php">＋ New announcement</a></div>
<div class="stat-grid">
    <article class="stat-card"><div class="stat-top"><span>ACTIVE STUDENTS</span><span class="stat-symbol">♙</span></div><strong><?= number_format($counts['students']) ?></strong><small>Registered student accounts</small></article>
    <article class="stat-card"><div class="stat-top"><span>PROGRAMS</span><span class="stat-symbol">⌘</span></div><strong><?= number_format($counts['programs']) ?></strong><small>Active academic programs</small></article>
    <article class="stat-card"><div class="stat-top"><span>ANNOUNCEMENTS</span><span class="stat-symbol">▤</span></div><strong><?= number_format($counts['announcements']) ?></strong><small>Published department updates</small></article>
    <article class="stat-card stat-accent"><div class="stat-top"><span>PENDING REQUESTS</span><span class="stat-symbol">◷</span></div><strong><?= number_format($counts['requests']) ?></strong><small>Awaiting administrative review</small></article>
</div>
<div class="content-grid">
    <section class="surface-card"><div class="section-heading"><div><span class="eyebrow">LATEST UPDATES</span><h2>Recent announcements</h2></div><a class="text-link" href="announcements.php">View all ↗</a></div>
        <?php if (!$recent): ?><div class="empty-state"><span>▤</span><strong>No announcements yet</strong><p>Publish your first update for CCS students.</p></div><?php else: ?>
            <div class="activity-list"><?php foreach ($recent as $item): ?><div class="activity-row"><div class="activity-icon">▤</div><div class="activity-copy"><strong><?= e($item['title']) ?></strong><small><?= e($item['program_code'] ?: 'All programs') ?> · <?= e(date('M d, Y', strtotime($item['created_at']))) ?></small></div><span class="row-arrow">↗</span></div><?php endforeach; ?></div>
        <?php endif; ?>
    </section>
    <section class="surface-card quick-card"><span class="eyebrow">QUICK ACTIONS</span><h2>Manage your workspace</h2><a class="quick-link" href="students.php"><span class="quick-icon">♙</span><span><strong>Student directory</strong><small>Manage student accounts</small></span><b>→</b></a><a class="quick-link" href="announcements.php"><span class="quick-icon">▤</span><span><strong>Publish an update</strong><small>Reach selected programs</small></span><b>→</b></a><a class="quick-link" href="requests.php"><span class="quick-icon">⇄</span><span><strong>Review requests</strong><small>Process student applications</small></span><b>→</b></a></section>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
