<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('admin');
$pdo=db();
if($_SERVER['REQUEST_METHOD']==='POST'){
    verify_csrf();
    $name=trim($_POST['full_name']??'');$email=strtolower(trim($_POST['email']??''));$number=trim($_POST['student_number']??'');$programId=(int)($_POST['program_id']??0);$year=(int)($_POST['year_level']??1);$password=$_POST['password']??'';
    if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||$number===''||$programId<1||strlen($password)<8){
        flash('error','Complete all fields. Password must contain at least 8 characters.');
    }else{
        try{
            $pdo->beginTransaction();
            $stmt=$pdo->prepare("INSERT INTO users(full_name,email,password_hash,role) VALUES(?,?,?,'student')");
            $stmt->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]);
            $userId=(int)$pdo->lastInsertId();
            $s=$pdo->prepare('INSERT INTO students(user_id,student_number,program_id,year_level) VALUES(?,?,?,?)');
            $s->execute([$userId,$number,$programId,$year]);
            $pdo->commit();log_activity($pdo,(int)current_user()['id'],'CREATE_STUDENT',$number);
            flash('success','Student account created. Share the login details securely with the student.');
        }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();flash('error','Could not create account. Check that the email and student number are not already registered.');}
    }
    redirect('students.php');
}
$programs=$pdo->query('SELECT id,code,name FROM programs WHERE is_active=1 ORDER BY code')->fetchAll();
$search=trim($_GET['q']??'');
$sql="SELECT u.id,u.full_name,u.email,u.is_active,s.student_number,s.year_level,p.code AS program_code FROM users u JOIN students s ON s.user_id=u.id JOIN programs p ON p.id=s.program_id WHERE u.role='student'";
$params=[];
if($search!==''){$sql.=" AND (u.full_name LIKE ? OR u.email LIKE ? OR s.student_number LIKE ? OR p.code LIKE ?)";$like="%$search%";$params=[$like,$like,$like,$like];}
$sql.=" ORDER BY u.created_at DESC LIMIT 200";
$stmt=$pdo->prepare($sql);$stmt->execute($params);$students=$stmt->fetchAll();
$pageTitle='Students';$active='students';require __DIR__.'/../includes/header.php';
?>
<div class="page-heading"><div><div class="eyebrow">DIRECTORY / ACCOUNT CONTROL</div><h1>Student directory</h1><p>Create and manage student access across CCS programs.</p></div></div>
<?php if($m=flash('error')): ?><div class="alert alert-error"><?=e($m)?></div><?php endif; ?><?php if($m=flash('success')): ?><div class="alert alert-success"><?=e($m)?></div><?php endif; ?>
<div class="content-grid student-admin-grid">
<section class="surface-card"><div class="section-heading"><div><span class="eyebrow">NEW ACCOUNT</span><h2>Add a student</h2></div></div>
<form method="POST" class="stack-form"><input type="hidden" name="_csrf" value="<?=e(csrf_token())?>">
<label>Full name<input name="full_name" required maxlength="150" placeholder="Student full name"></label>
<label>Email address<input name="email" type="email" required placeholder="student@email.com"></label>
<label>Student number<input name="student_number" required maxlength="40" placeholder="e.g. 2026-0001"></label>
<label>Program<select name="program_id" required><option value="">Select program</option><?php foreach($programs as $p): ?><option value="<?=$p['id']?>"><?=e($p['code'].' — '.$p['name'])?></option><?php endforeach; ?></select></label>
<label>Year level<select name="year_level"><?php for($i=1;$i<=5;$i++): ?><option value="<?=$i?>"><?=$i?><?=($i===1?'st':($i===2?'nd':($i===3?'rd':'th')))?> Year</option><?php endfor; ?></select></label>
<label>Temporary password<input name="password" type="password" minlength="8" required placeholder="At least 8 characters"></label>
<button class="btn-primary" type="submit">Create student account <span>→</span></button></form></section>
<section class="surface-card table-card"><div class="section-heading"><div><span class="eyebrow">REGISTERED ACCOUNTS</span><h2>Students</h2></div><span class="count-pill"><?=count($students)?> shown</span></div>
<form class="search-form" method="GET"><input name="q" value="<?=e($search)?>" placeholder="Search name, email, student no., program"><button class="btn-secondary">Search</button></form>
<div class="table-scroll"><table><thead><tr><th>STUDENT</th><th>STUDENT NO.</th><th>PROGRAM</th><th>YEAR</th><th>STATUS</th></tr></thead><tbody>
<?php foreach($students as $s): ?><tr><td><strong><?=e($s['full_name'])?></strong><small><?=e($s['email'])?></small></td><td><?=e($s['student_number'])?></td><td><span class="tag"><?=e($s['program_code'])?></span></td><td><?=e((string)$s['year_level'])?></td><td><span class="status-label <?= $s['is_active']?'status-active':'status-pending'?>"><?= $s['is_active']?'Active':'Inactive'?></span></td></tr><?php endforeach; ?>
<?php if(!$students): ?><tr><td colspan="5" class="table-empty">No student accounts found.</td></tr><?php endif; ?></tbody></table></div>
<p class="table-note">Account editing and deactivation can be added as the next development iteration. This version supports secure account creation and directory search.</p></section>
</div>
<?php require __DIR__.'/../includes/footer.php'; ?>
