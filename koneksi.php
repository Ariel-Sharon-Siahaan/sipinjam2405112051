<?php
// koneksi ke database
$host = "localhost";
$user = "root";
$pass = "fFK/g7@u6]yNO8FN";
$db   = "db_sipinjam";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
