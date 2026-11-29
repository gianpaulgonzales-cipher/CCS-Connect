<?php
require_once __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}
verify_csrf();

$portal = $_POST['portal'] ?? 'student';
$email = trim(strtolower($_POST['email'] ?? ''));
$password = $_POST['password'] ?? '';

if (!in_array($portal, ['admin', 'student'], true) || !filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
    flash('error', 'Please enter a valid email address and password.');
    redirect('index.php?portal=' . (in_array($portal, ['admin','student'], true) ? $portal : 'student'));
}

try {
    $pdo = db();
    $stmt = $pdo->prepare(
        'SELECT u.id, u.full_name, u.email, u.password_hash, u.role, u.is_active,
                s.student_number, p.code AS program_code
         FROM users u
         LEFT JOIN students s ON s.user_id = u.id
         LEFT JOIN programs p ON p.id = s.program_id
         WHERE u.email = ? LIMIT 1'
    );
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user || !$user['is_active'] || $user['role'] !== $portal || !password_verify($password, $user['password_hash'])) {
        flash('error', 'The email, password, or selected portal is incorrect.');
        redirect('index.php?portal=' . $portal);
    }

    session_regenerate_id(true);
    unset($user['password_hash'], $user['is_active']);
    $_SESSION['user'] = $user;
    log_activity($pdo, (int)$user['id'], 'LOGIN', 'Signed in to ' . $portal . ' portal');
    redirect($portal === 'admin' ? 'admin/index.php' : 'student/index.php');
} catch (PDOException $exception) {
    flash('error', 'The system could not connect to the database. Check the setup instructions.');
    redirect('index.php?portal=' . $portal);
}
