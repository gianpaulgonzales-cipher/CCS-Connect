<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('admin');$pdo=db();
if($_SERVER['REQUEST_METHOD']==='POST'){
    verify_csrf();$id=(int)($_POST['request_id']??0);$status=$_POST['status']??'';
    if($id>0&&in_array($status,['Approved','Rejected','Completed'],true)){
        $q=$pdo->prepare('SELECT student_user_id,request_type FROM document_requests WHERE id=?');$q->execute([$id]);$r=$q->fetch();
        if($r){$u=$pdo->prepare('UPDATE document_requests SET status=?, reviewed_by=?, reviewed_at=NOW() WHERE id=?');$u->execute([$status,(int)current_user()['id'],$id]);create_notification($pdo,(int)$r['student_user_id'],'Document request updated','Your '.$r['request_type'].' request is now '.$status.'.');log_activity($pdo,(int)current_user()['id'],'UPDATE_REQUEST','Request #'.$id.' set to '.$status);flash('success','Request status updated.');}
    }redirect('requests.php');
}
$requests=$pdo->query("SELECT d.*,u.full_name,s.student_number,p.code AS program_code FROM document_requests d JOIN users u ON u.id=d.student_user_id LEFT JOIN students s ON s.user_id=u.id LEFT JOIN programs p ON p.id=s.program_id ORDER BY d.created_at DESC")->fetchAll();
$pageTitle='Document requests';$active='requests';require __DIR__.'/../includes/header.php';
?>
<div class="page-heading"><div><div class="eyebrow">STUDENT SERVICES / PROCESSING</div><h1>Document requests</h1><p>Review submissions and keep students informed of their request status.</p></div></div>
<?php if($m=flash('success')): ?><div class="alert alert-success"><?=e($m)?></div><?php endif; ?>
<section class="surface-card table-card"><div class="section-heading"><div><span class="eyebrow">REQUEST QUEUE</span><h2>All submissions</h2></div><span class="count-pill"><?=count($requests)?> requests</span></div>
<div class="table-scroll"><table><thead><tr><th>STUDENT</th><th>DOCUMENT</th><th>DATE</th><th>STATUS</th><th>UPDATE</th></tr></thead><tbody>
<?php foreach($requests as $r): ?><tr><td><strong><?=e($r['full_name'])?></strong><small><?=e($r['student_number']??'') .' · '.e($r['program_code']??'')?></small></td><td><?=e($r['request_type'])?><small><?=e($r['purpose'])?></small></td><td><?=e(date('M d, Y',strtotime($r['created_at'])))?></td><td><span class="status-label status-<?=strtolower($r['status'])?>"><?=e($r['status'])?></span></td><td><?php if(in_array($r['status'],['Pending','Approved'],true)): ?><form method="POST" class="inline-action"><input type="hidden" name="_csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="request_id" value="<?=$r['id']?>"><select name="status"><?php if($r['status']==='Pending'): ?><option>Approved</option><option>Rejected</option><?php else: ?><option>Completed</option><option>Rejected</option><?php endif; ?></select><button class="btn-small">Save</button></form><?php else: ?><span class="muted">Closed</span><?php endif; ?></td></tr><?php endforeach; ?>
<?php if(!$requests): ?><tr><td colspan="5" class="table-empty">There are no document requests yet.</td></tr><?php endif; ?></tbody></table></div></section>
<?php require __DIR__.'/../includes/footer.php'; ?>
