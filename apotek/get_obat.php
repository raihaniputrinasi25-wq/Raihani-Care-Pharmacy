<?php
include 'koneksi.php';

header('Content-Type: application/json');

$query = "SELECT id, nama, kategori, harga, stok FROM obat";
$result = mysqli_query($conn, $query);

$data = array();
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $row['id'] = (int)$row['id'];
        $row['harga'] = (int)$row['harga'];
        $row['stok'] = (int)$row['stok'];
        $data[] = $row;
    }
}

echo json_encode($data);
?>