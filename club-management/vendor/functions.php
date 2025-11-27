<?php
include_once 'env.php';
session_start();

define('MAIN_URL', 'http://localhost/club-management/');

function base_url($var = null)
{
    return MAIN_URL . $var;
}

function redirect($var = null) {
    header("Location: " . MAIN_URL . $var);
    exit();
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function require_login() {
    if (!is_logged_in()) {
        redirect('login.php');
    }
}

function get_user_id() {
    return $_SESSION['user_id'] ?? null;
}

function get_user_role() {
    return $_SESSION['user_role'] ?? null;
}

function get_user_email() {
    return $_SESSION['user_email'] ?? null;
}

function get_user_phone() {
    return $_SESSION['user_phone'] ?? null;
}

function get_user_name() {
    return $_SESSION['user_name'] ?? null;
}

function get_user_membership() {
    return isset($_SESSION['membership']) ? $_SESSION['membership'] : null;
}

function is_member() {
    return get_user_role() === 'member';
}

function is_guest() {
    return get_user_role() === 'guest';
}

function logout() {
    session_unset();
    session_destroy();
    redirect('login.php');
}

function set_member_session($user) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['first_name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_phone'] = $user['phone'];
    $_SESSION['user_role'] = 'member';
    $_SESSION['membership'] = [
        'membership_type' => $user['membership_type'],
        'valid_until' => $user['valid_until'],
        'status' => $user['status']
    ];
}

function set_guest_session($user) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['first_name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role'] = 'guest';
}

// New functions to protect pages
function require_member() {
    require_login();
    if (!is_member()) {
        redirect('index.php');
    }
}

function require_guest() {
    require_login();
    if (!is_guest()) {
        redirect('index.php');
    }
}
?>
