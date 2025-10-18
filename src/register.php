<?php
include 'index.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);
$nama = $data['nama'];
$email = $data['email'];
$password = password_hash($data['password'], PASSWORD_DEFAULT);

$sql = "INSERT INTO users (nama, email, password) VALUES ('$nama', '$email', '$password')";
if ($con->query($sql) === TRUE) {
    echo json_encode(["message" => "Register berhasil"]);
} else {
    echo json_encode(["message" => "Gagal register"]);
}
?>