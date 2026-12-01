<?php
require 'koneksi.php';
header('Content-Type: application/json');

$aksi = $_GET['aksi'] ?? '';

if ($aksi == 'tampil') {
    $result = mysqli_query($conn, "SELECT * FROM data_m6 ORDER BY id DESC");
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    echo json_encode($data);

} elseif ($aksi == 'tambah' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_item']);
    $ket  = mysqli_real_escape_string($conn, $_POST['keterangan']);
    mysqli_query($conn, "INSERT INTO data_m6 (nama_item, keterangan) VALUES ('$nama', '$ket')");
    echo json_encode(["status" => "sukses"]);

} elseif ($aksi == 'hapus' && isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    mysqli_query($conn, "DELETE FROM data_m6 WHERE id = $id");
    echo json_encode(["status" => "sukses"]);
}
?>
