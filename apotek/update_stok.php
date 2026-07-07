<?php
// Menggunakan file koneksi.php bawaan agar terhubung ke database "apotek" yang benar
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $stok = $_POST['stok'];

    // Menjalankan query menggunakan variabel $conn dari koneksi.php
    $query = "UPDATE obat SET stok = '$stok' WHERE id = '$id'";
    $hasil = mysqli_query($conn, $query);

    if ($hasil) {
        echo json_encode(["status" => "success", "message" => "Stok berhasil diperbarui di database!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Gagal memperbarui database."]);
    }
}
?>