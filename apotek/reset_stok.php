<?php
include 'koneksi.php';

header('Content-Type: application/json');

$query = mysqli_query($conn, "UPDATE obat SET stok = 50");

if ($query) {
    echo json_encode(["status" => "success", "message" => "Semua stok obat berhasil dikembalikan ke 50!"]);
} else {
    echo json_encode(["status" => "error", "message" => "Gagal mereset stok database."]);
}
?>