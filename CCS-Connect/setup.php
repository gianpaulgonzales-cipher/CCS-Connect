<?php
require_once __DIR__ . '/includes/bootstrap.php';
$done = false; $error = ''; $success = '';
try {
    $pdo = db();
    $tables = $pdo->query("SHOW TABLES LIKE 'users'")->fetchColumn();
    if ($tables) {
        $done = true;
    } else {
        $sql = file_get_contents(__DIR__ . '/database.sql');
        $statements = array_filter(array_map('trim', explode(';', $sql)));
        foreach ($statements as $statement) {
            if ($statement !== '') $pdo->exec($statement);
        }
        $done = true;
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$pdo->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn()) {
        verify_csrf();
        $name=trim($_POST['full_name']??'');$email=strtolower(trim($_POST['email']??''));$password=$_POST['password']??'';
        if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($password)<10) {
            $error='Enter a name, valid email, and password with at least 10 characters.';
        } else {
            $stmt=$pdo->prepare("INSERT INTO users(full_name,email,password_hash,role) VALUES(?,?,?,'admin')");
            $stmt->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]);
            $success='Administrator account created. You can now sign in.';
        }
    }
} catch(Throwable $e) {
    $error='Setup failed. Confirm that Apache and MySQL are running, the database exists, and database.sql has been imported. Details: '.$e->getMessage();
}
$hasAdmin=false;
if(isset($pdo)) $hasAdmin=(bool)$pdo->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn();
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>CCS Connect Setup</title><link rel="stylesheet" href="assets/css/style.css"></head><body class="setup-body"><main class="setup-card"><img src="assets/images/ccs-logo.svg" class="setup-logo" alt="CCS Connect"><div class="eyebrow">INITIAL CONFIGURATION</div><h1>Set up CCS Connect</h1><p>Prepare your local database and create the first administrator account.</p>
<?php if($error): ?><div class="alert alert-error"><?=e($error)?></div><?php endif; ?><?php if($success): ?><div class="alert alert-success"><?=e($success)?></div><?php endif; ?>
<?php if($done && !$hasAdmin): ?><form method="POST" class="stack-form"><input type="hidden" name="_csrf" value="<?=e(csrf_token())?>"><label>Administrator full name<input name="full_name" required></label><label>Administrator email<input name="email" type="email" required></label><label>Password (minimum 10 characters)<input name="password" type="password" minlength="10" required></label><button class="btn-primary">Create administrator account →</button></form>
<?php elseif($hasAdmin): ?><div class="alert alert-success">Database is ready and an administrator account exists.</div><a class="btn-primary setup-link" href="index.php">Go to login →</a><p class="form-note">For security, delete setup.php after installation.</p>
<?php else: ?><p>Resolve the setup issue and refresh this page.</p><?php endif; ?></main></body></html>
