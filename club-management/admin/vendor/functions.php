<?php
include_once 'env.php';

define('ADMIN_URL', 'http://localhost/club-management/admin/');

function admin_url($var = null)
{
    return ADMIN_URL . $var;
}

function redirect($var = null) {
    header("Location: " . ADMIN_URL . $var);
    exit();  // Ensure script stops after redirection
}

function auth()
{
    if (!isset($_SESSION['auth']['user_id'])) {
        redirect('login.php');
    } else {
        check_admin_session();
    }
}

function check_admin_session()
{
    global $connect;

    if (!isset($_SESSION['auth']['user_id'])) {
        redirect('login.php');
    }

    $user_id = $_SESSION['auth']['user_id'];

    if (!$connect) {
        die("Database connection error: " . mysqli_connect_error());
    }

    // Use session timestamp instead of updating DB every page load
    if (!isset($_SESSION['auth']['login_at'])) {
        $_SESSION['auth']['login_at'] = time();  // Set login time if not set
    }

    $login_time = $_SESSION['auth']['login_at'];  
    $current_time = time();

    if (($current_time - $login_time) > 7200) {  // If more than 2 hours, log out
        session_unset();
        session_destroy();
        redirect('login.php');
    }
}
