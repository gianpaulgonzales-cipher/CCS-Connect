<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (current_user()) {
    redirect(dashboard_path());
}
$loginError = flash('error');
$selectedPortal = $_GET['portal'] ?? 'student';
if (!in_array($selectedPortal, ['student', 'admin'], true)) {
    $selectedPortal = 'student';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#081321">
    <title>CCS Connect | The Lewis College</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-body">
<div class="login-screen">
    <div class="login-art">
        <div class="art-grid"></div>
        <div class="art-orbit orbit-one"></div><div class="art-orbit orbit-two"></div>
        <div class="art-content">
            <a class="brand brand-light" href="index.php">
                <img src="assets/images/ccs-logo.svg" alt="CCS Connect logo" class="brand-mark">
                <span class="brand-copy"><strong>CCS<span>CONNECT</span></strong><small>THE LEWIS COLLEGE</small></span>
            </a>
            <div class="art-message">
                <div class="eyebrow"><span></span> COLLEGE OF COMPUTER STUDIES</div>
                <h1>One campus.<br><em>Connected</em><br>possibilities.</h1>
                <p>A dedicated digital space for academic services, program updates, and the people who move the CCS community forward.</p>
            </div>
            <div class="art-bottom"><span>DESIGNED FOR THE LEWISIAN COMMUNITY</span><span>EST. CCS CONNECT</span></div>
        </div>
        <div class="art-decoration">CCS<span>/</span>01</div>
    </div>

    <div class="login-panel">
        <div class="login-panel-inner">
            <div class="mobile-brand">
                <img src="assets/images/ccs-logo.svg" alt="CCS logo">
                <strong>CCS CONNECT</strong>
            </div>
            <div class="login-kicker">WELCOME TO YOUR DIGITAL CAMPUS</div>
            <h2>Sign in to continue<span>.</span></h2>
            <p class="login-intro">Choose your portal and enter your account credentials.</p>

            <?php if ($loginError): ?>
                <div class="alert alert-error"><?= e($loginError) ?></div>
            <?php endif; ?>

            <div class="portal-switch" role="tablist" aria-label="Select login portal">
                <a class="<?= $selectedPortal === 'student' ? 'selected' : '' ?>" href="?portal=student"><span>♙</span> Student</a>
                <a class="<?= $selectedPortal === 'admin' ? 'selected' : '' ?>" href="?portal=admin"><span>▣</span> Administration</a>
            </div>

            <form action="login.php" method="POST" class="login-form">
                <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="portal" value="<?= e($selectedPortal) ?>">
                <label for="email">Email address</label>
                <div class="field-wrap"><span class="field-icon">✉</span><input id="email" name="email" type="email" placeholder="name@lewiscollege.edu.ph" autocomplete="username" required></div>
                <div class="label-row"><label for="password">Password</label><span>SECURE ACCESS</span></div>
                <div class="field-wrap"><span class="field-icon">⌑</span><input id="password" name="password" type="password" placeholder="Enter your password" autocomplete="current-password" required><button class="password-toggle" type="button" data-toggle-password="password" aria-label="Show password">SHOW</button></div>
                <button class="btn-primary login-submit" type="submit">Enter <?= $selectedPortal === 'admin' ? 'Administration' : 'Student' ?> Portal <span>→</span></button>
            </form>

            <div class="login-footnote"><span class="lock-icon">▣</span> Protected access · Authorized CCS accounts only</div>
            <div class="login-help">Need access? Contact your CCS system administrator.</div>
        </div>
        <div class="panel-copyright">© <?= date('Y') ?> THE LEWIS COLLEGE <span>•</span> COLLEGE OF COMPUTER STUDIES</div>
    </div>
</div>
<script src="assets/js/app.js"></script>
</body>
</html>
