<?php
include 'koneksi.php';

$input = json_decode(file_get_contents('php://input'), true);
$cart = $input['cart'] ?? [];

header('Content-Type: application/json');

if (empty($cart)) {
    echo json_encode(["status" => "error", "message" => "Keranjang kosong!"]);
    exit;
}

$berhasil = true;
mysqli_begin_transaction($conn); 

foreach ($cart as $nama_obat => $item) {
    $qty = (int)$item['qty'];
    $nama_obat_safe = mysqli_real_escape_string($conn, $nama_obat);
    
    $query = mysqli_query($conn, "UPDATE obat SET stok = stok - $qty WHERE nama = '$nama_obat_safe' AND stok >= $qty");
    
    if (mysqli_affected_rows($conn) == 0) {
        $berhasil = false;
        break;
    }
}

if ($berhasil) {
    mysqli_commit($conn); 
    echo json_encode(["status" => "success", "message" => "Checkout berhasil! Stok database diperbarui."]);
} else {
    mysqli_rollback($conn); 
    echo json_encode(["status" => "error", "message" => "Gagal checkout. Stok salah satu obat tidak mencukupi atau tidak ditemukan."]);
}
?>