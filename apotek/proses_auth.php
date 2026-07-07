<?php
session_start();

// Sesuaikan koneksi database kamu jika nama database-nya berbeda
$koneksi = mysqli_connect("localhost", "root", "", "apotek");

$action = $_GET['action'] ?? '';

if ($action === 'register') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        echo json_encode(["status" => "error", "message" => "Semua data wajib diisi!"]);
        exit();
    }

    // Cek apakah username sudah terdaftar
    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'");
    if (mysqli_num_rows($cek) > 0) {
        echo json_encode(["status" => "error", "message" => "Username sudah digunakan!"]);
        exit();
    }

    // Simpan user baru ke database
    $query = mysqli_query($koneksi, "INSERT INTO users (username, password) VALUES ('$username', '$password')");
    if ($query) {
        echo json_encode(["status" => "success", "message" => "Pendaftaran berhasil! Silakan Log In."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Gagal mendaftar."]);
    }
}

if ($action === 'login') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        echo json_encode(["status" => "error", "message" => "Username dan Password wajib diisi!"]);
        exit();
    }

    // ================= LOGIKA KHUSUS: CEK AKUN ADMIN =================
    if ($username === 'admin' && $password === '123') {
        $_SESSION['user'] = 'Admin';
        $_SESSION['role'] = 'admin';
        
        echo json_encode([
            "status" => "success",
            "role" => "admin",
            "message" => "Login Berhasil Sebagai Admin!"
        ]);
        exit();
    }

    // ================= LOGIKA BIASA: CEK KE DATABASE USER PEMBELI =================
    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username' AND password = '$password'");
    if (mysqli_num_rows($query) > 0) {
        $_SESSION['user'] = $username;
        $_SESSION['role'] = 'pembeli';
        
        echo json_encode([
            "status" => "success",
            "role" => "pembeli",
            "message" => "Login Berhasil!"
        ]);
    } else {
        echo json_encode(["status" => "error", "message" => "Username atau Password salah!"]);
    }
}

if ($action === 'logout') {
    session_destroy();
    echo json_encode(["status" => "success"]);
}
?>