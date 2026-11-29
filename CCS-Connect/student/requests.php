<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('student');$pdo=db();$userId=(int)current_user()['id'];
if($_SERVER['REQUEST_METHOD']==='POST'){
    verify_csrf();$type=trim($_POST['request_type']??'');$purpose=trim($_POST['purpose']??'');
    $allowed=['Certificate of Enrollment','Certificate of Grades','Good Moral Certificate','Other'];
    if(!in_array($type,$allowed,true)||$purpose===''){flash('error','Choose a document type and provide the purpose.');}
    else{$q=$pdo->prepare('INSERT INTO document_requests(student_user_id,request_type,purpose) VALUES(?,?,?)');$q->execute([$userId,$type,$purpose]);$admins=$pdo->query("SELECT id FROM users WHERE role='admin' AND is_active=1")->fetchAll(PDO::FETCH_COLUMN);foreach($admins as $aid)create_notification($pdo,(int)$aid,'New document request',current_user()['full_name'].' submitted '.$type.'.');flash('success','Your document request has been submitted.');}
    redirect('requests.php');
}
$q=$pdo->prepare('SELECT * FROM document_requests WHERE student_user_id=? ORDER BY created_at DESC');$q->execute([$userId]);$items=$q->fetchAll();
$pageTitle='Document requests';$active='requests';require __DIR__.'/../includes/header.php';
?>
<div class="page-heading"><div><div class="eyebrow">STUDENT SERVICES / SELF-SERVICE</div><h1>Document requests</h1><p>Submit a request and follow its progress from your student portal.</p></div></div>
<?php if($m=flash('error')): ?><div class="alert alert-error"><?=e($m)?></div><?php endif; ?><?php if($m=flash('success')): ?><div class="alert alert-success"><?=e($m)?></div><?php endif; ?>
<div class="content-grid request-grid"><section class="surface-card"><div class="section-heading"><div><span class="eyebrow">NEW SUBMISSION</span><h2>Request a document</h2></div></div><form method="POST" class="stack-form"><input type="hidden" name="_csrf" value="<?=e(csrf_token())?>"><label>Document type<select name="request_type" required><option value="">Select document</option><option>Certificate of Enrollment</option><option>Certificate of Grades</option><option>Good Moral Certificate</option><option>Other</option></select></label><label>Purpose / additional details<textarea name="purpose" rows="5" required maxlength="1000" placeholder="Briefly explain why you need this document..."></textarea></label><button class="btn-primary" type="submit">Submit request <span>→</span></button></form><p class="form-note">This portal records your request. Follow your school's official payment and release procedures, if applicable.</p></section>
<section class="surface-card"><div class="section-heading"><div><span class="eyebrow">REQUEST HISTORY</span><h2>My submissions</h2></div><span class="count-pill"><?=count($items)?> total</span></div>
<?php if(!$items): ?><div class="empty-state"><span>⇄</span><strong>No requests submitted</strong><p>Your request history will appear here.</p></div><?php else: ?><div class="activity-list"><?php foreach($items as $r): ?><div class="request-history"><div><strong><?=e($r['request_type'])?></strong><small><?=e(date('M d, Y · h:i A',strtotime($r['created_at'])))?></small><p><?=e($r['purpose'])?></p></div><span class="status-label status-<?=strtolower($r['status'])?>"><?=e($r['status'])?></span></div><?php endforeach; ?></div><?php endif; ?></section></div>
<?php require __DIR__.'/../includes/footer.php'; ?>
