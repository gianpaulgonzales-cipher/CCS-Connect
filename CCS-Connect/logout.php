<?php
require_once __DIR__ . '/includes/bootstrap.php';
if (current_user()) {
    try {
        log_activity(db(), (int)current_user()['id'], 'LOGOUT', 'Signed out');
    } catch (Throwable $e) {
        // Logout must still complete if audit logging is unavailable.
    }
}
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
}
session_destroy();
redirect('index.php');
