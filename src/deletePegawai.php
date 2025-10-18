<?php
include 'index.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);
$id = $data['id'];

$sql = "DELETE FROM pegawai WHERE id=$id";
if ($con->query($sql) === TRUE) {
    echo json_encode(["message" => "Pegawai berhasil dihapus"]);
} else {
    echo json_encode(["message" => "Gagal menghapus pegawai"]);
}
?>