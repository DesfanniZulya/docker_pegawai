<?php
include 'index.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);
$nama = $data['nama'];
$jabatan = $data['jabatan'];
$gaji = $data['gaji'];
$jenis_kelamin = $data['jenis_kelamin'];

$sql = "INSERT INTO pegawai (nama, jabatan, gaji) VALUES ('$nama', '$jabatan', '$gaji')";
if ($con->query($sql) === TRUE) {
    echo json_encode(["message" => "Pegawai berhasil ditambahkan"]);
} else {
    echo json_encode(["message" => "Gagal menambah pegawai"]);
}
?>