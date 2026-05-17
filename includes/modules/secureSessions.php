<?php
function sSessionStart() {
    $sessionName = 'E7kamSecureSession';

    ini_set('session.use_only_cookies', 1);
    ini_set('session.use_strict_mode', 1);

    $cookieParams = session_get_cookie_params();
    session_set_cookie_params([
        'lifetime' => $cookieParams['lifetime'], // adjust if needed
        'path' => $cookieParams['path'],
        'domain' => $cookieParams['domain'],
        'secure' => isset($_SERVER['HTTPS']),  // true if HTTPS
        'httponly' => true,
        'samesite' => 'Strict'  // prevent CSRF
    ]);

    session_name($sessionName);

    session_start();

    if (!isset($_SESSION['initiated'])) {
        session_regenerate_id(true);
        $_SESSION['initiated'] = true;
    }
}

function sDestroySession() {
    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }

    session_destroy();
}