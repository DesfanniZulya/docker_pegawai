<?php
$host = "db";          // sesuai docker-compose (service name = db)
$db   = "db_pegawai";  // sesuai docker-compose MYSQL_DATABASE
$user = "userku";      // sesuai docker-compose MYSQL_USER
$pass = "passku";      // sesuai docker-compose MYSQL_PASSWORD

$con = new mysqli($host, $user, $pass, $db);

if ($con->connect_error) {
    die("Koneksi gagal: " . $con->connect_error);
}
?>