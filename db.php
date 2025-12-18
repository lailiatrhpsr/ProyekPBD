<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "storebaru";

$conn = mysqli_connect($host, $user, $pass, $db);


if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

if (!defined('BASE_URL')) {
    define('BASE_URL', '/storebeda/');
}

?>