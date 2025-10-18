<?php
error_reporting(0);
ini_set('display_errors', 0);

include 'index.php';
header('Content-Type: application/json; charset=utf-8');

$sql = "SELECT * FROM pegawai";
$result = $con->query($sql);
$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>