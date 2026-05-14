<?php
session_start();

function is_logged_in() {
    return isset($_SESSION['admin_id']);
}

function check_auth() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}
?>
