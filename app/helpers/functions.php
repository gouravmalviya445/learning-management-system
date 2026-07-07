<?php
function redirect($url) {
    $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
    if ($base === '\\') $base = ''; // Windows fallback
    header("Location: " . $base . $url);
    exit();
}

function url($path) {
    $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
    if ($base === '\\') $base = '';
    return $base . $path;
}

function sanitize($input) {
    return htmlspecialchars(trim($input ?? ''), ENT_QUOTES, 'UTF-8');
}

function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token($token) {
    if (isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token)) {
        return true;
    }
    die("CSRF token validation failed.");
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function get_user_role() {
    return $_SESSION['role'] ?? null;
}

function require_role($role) {
    if (!is_logged_in() || get_user_role() !== $role) {
        redirect('/login');
    }
}

function require_login() {
    if (!is_logged_in()) {
        redirect('/login');
    }
}

function flash_message($key, $message = null) {
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
    } else {
        if (isset($_SESSION['flash'][$key])) {
            $msg = $_SESSION['flash'][$key];
            unset($_SESSION['flash'][$key]);
            return $msg;
        }
    }
    return null;
}
