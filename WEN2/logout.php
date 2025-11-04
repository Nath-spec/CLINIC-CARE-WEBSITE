<?php

session_start();

$role = $_SESSION['role'] ?? null;

if ($role === 'patient') {
    $redirect_page = 'index.html';
} else if ($role === 'doctor' || $role === 'admin') {
    $redirect_page = 'admin_login.php';
}
$_SESSION = array();

if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

session_destroy();

header("Location: " . $redirect_page);
exit;
?>