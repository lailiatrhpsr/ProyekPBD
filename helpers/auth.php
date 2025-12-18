<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


function cek_login() {
    if (empty($_SESSION['iduser'])) {
        header("Location: /storebeda/login.php");
        exit;
    }
}

function is_superadmin() {
    return (($_SESSION['role'] ?? null) == 1);
}

function is_admin() {
    return (($_SESSION['role'] ?? null) == 2);
}
