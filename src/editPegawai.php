<?php
include 'index.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);
$id = $data['id'];
$nama = $data['nama'];
$jabatan = $data['jabatan'];
$gaji = $data['gaji'];
$jenis_kelamin = $data['jenis_kelamin'];

$sql = "UPDATE pegawai SET nama='$nama', jabatan='$jabatan', gaji='$gaji' WHERE id=$id";
if ($con->query($sql) === TRUE) {
    echo json_encode(["message" => "Data pegawai berhasil diupdate"]);
} else {
    echo json_encode(["message" => "Gagal mengupdate data"]);
}
?>