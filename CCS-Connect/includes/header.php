<?php
$user = current_user();
$pageTitle = $pageTitle ?? 'Dashboard';
$active = $active ?? '';
$roleLabel = ($user['role'] ?? '') === 'admin' ? 'ADMINISTRATION' : 'STUDENT PORTAL';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#081321">
    <title><?= e($pageTitle) ?> | CCS Connect</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="app-body">
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <a class="brand brand-sidebar" href="<?= ($user['role'] ?? '') === 'admin' ? 'index.php' : '../student/index.php' ?>">
            <img src="../assets/images/ccs-logo.svg" alt="CCS Connect logo" class="brand-mark">
            <span class="brand-copy"><strong>CCS<span>CONNECT</span></strong><small>THE LEWIS COLLEGE</small></span>
        </a>
        <div class="sidebar-label"><?= e($roleLabel) ?></div>
        <nav class="side-nav">
            <?php if (($user['role'] ?? '') === 'admin'): ?>
                <a class="<?= $active === 'dashboard' ? 'active' : '' ?>" href="index.php"><span class="nav-icon">▦</span> Overview</a>
                <a class="<?= $active === 'students' ? 'active' : '' ?>" href="students.php"><span class="nav-icon">♙</span> Students</a>
                <a class="<?= $active === 'announcements' ? 'active' : '' ?>" href="announcements.php"><span class="nav-icon">▤</span> Announcements</a>
                <a class="<?= $active === 'requests' ? 'active' : '' ?>" href="requests.php"><span class="nav-icon">⇄</span> Document requests</a>
            <?php else: ?>
                <a class="<?= $active === 'dashboard' ? 'active' : '' ?>" href="index.php"><span class="nav-icon">▦</span> My dashboard</a>
                <a class="<?= $active === 'announcements' ? 'active' : '' ?>" href="announcements.php"><span class="nav-icon">▤</span> Announcements</a>
                <a class="<?= $active === 'requests' ? 'active' : '' ?>" href="requests.php"><span class="nav-icon">⇄</span> Document requests</a>
            <?php endif; ?>
        </nav>
        <div class="sidebar-bottom">
            <div class="sidebar-note"><span class="status-dot"></span><div><strong>System online</strong><small>CCS Connect workspace</small></div></div>
            <a class="side-logout" href="../logout.php"><span>↗</span> Sign out</a>
        </div>
    </aside>
    <main class="main-area">
        <header class="topbar">
            <button class="icon-button mobile-menu" id="menuToggle" aria-label="Open menu">☰</button>
            <div class="breadcrumb">CCS CONNECT <span>/</span> <?= e(strtoupper($pageTitle)) ?></div>
            <div class="topbar-right">
                <span class="topbar-date"><?= date('D, d M Y') ?></span>
                <div class="user-chip">
                    <div class="avatar"><?= e(initials($user['full_name'] ?? 'User')) ?></div>
                    <div class="user-chip-copy"><strong><?= e($user['full_name'] ?? 'User') ?></strong><small><?= e($user['program_code'] ?? ucfirst($user['role'] ?? '')) ?></small></div>
                </div>
            </div>
        </header>
        <section class="page-content">
