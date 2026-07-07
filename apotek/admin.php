<?php
session_start();

// Proses Login Admin Sederhana (Username: admin, Password: 123)
$error = "";
if (isset($_POST['login_admin'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    if ($username === "admin" && $password === "123") {
        $_SESSION['admin_logged_in'] = true;
    } else {
        $error = "Username atau Password Admin Salah!";
    }
}

// Proses Logout Admin
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    unset($_SESSION['admin_logged_in']);
    header("Location: admin.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Panel - Raihani Care Pharmacy</title>
<style>
    body { font-family: Arial, sans-serif; margin: 0; background: #f4f6f9; color: #333; }
    header { background: #4a90e2; color: white; padding: 15px; text-align: center; position: relative; }
    .btn-lihat-toko { position: absolute; right: 160px; top: 50%; transform: translateY(-50%); background: #28a745; color: white; padding: 8px 15px; text-decoration: none; font-weight: bold; border-radius: 4px; border: none; cursor: pointer; }
    .btn-logout-admin { position: absolute; right: 20px; top: 50%; transform: translateY(-50%); background: #dc3545; color: white; padding: 8px 15px; text-decoration: none; font-weight: bold; border-radius: 4px; border: none; cursor: pointer; }
    
    .container { max-width: 1000px; margin: 30px auto; padding: 0 15px; }
    .card-admin { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 25px; }
    h3 { margin-top: 0; border-bottom: 2px solid #4a90e2; padding-bottom: 8px; color: #333; }
    
    table { width: 100%; border-collapse: collapse; margin-top: 15px; background: white; }
    table, th, td { border: 1px solid #dee2e6; }
    th, td { padding: 12px; text-align: left; }
    th { background-color: #f8f9fa; }
    
    .form-group { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 10px; margin-bottom: 15px; }
    input, select, button { padding: 10px; border-radius: 4px; border: 1px solid #ccc; font-size: 14px; width: 100%; box-sizing: border-box; }
    .btn-save { background: #28a745; color: white; border: none; cursor: pointer; font-weight: bold; }
    
    .badge { padding: 5px 10px; border-radius: 4px; font-size: 12px; font-weight: bold; }
    .badge-success { background: #d4edda; color: #155724; }
    .badge-danger { background: #f8d7da; color: #721c24; }

    /* Gaya Form Login Admin */
    .login-admin-box { max-width: 360px; margin: 100px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
    .login-admin-box h2 { text-align: center; color: #4a90e2; margin-top: 0; margin-bottom: 20px; }
</style>
</head>
<body>

<?php if (!isset($_SESSION['admin_logged_in'])): ?>
    <div class="login-admin-box">
        <h2>🔑 Login Admin</h2>
        <?php if($error != ""): ?>
            <p style="color: red; text-align: center; font-size: 14px;"><?php echo $error; ?></p>
        <?php endif; ?>
        <form method="POST" action="" class="form-group" style="display: flex; flex-direction: column;">
            <input type="text" name="username" placeholder="Username Admin" required>
            <input type="password" name="password" placeholder="Password Admin" required>
            <button type="submit" name="login_admin" class="btn-save" style="background: #4a90e2;">Masuk Sistem</button>
        </form>
    </div>
<?php else: ?>
    <header>
        <h2 style="margin: 0;">🛠️ Admin Panel - Kelola Stok Obat</h2>
        <a href="index.php" class="btn-lihat-toko">🏪 Lihat Toko</a>
        <a href="admin.php?action=logout" class="btn-logout-admin">Log Out Admin</a>
    </header>

    <div class="container">
        <div class="card-admin">
            <h3>📦 Update Stok Obat</h3>
            <div class="form-group">
                <select id="selectObat">
                    <option value="">-- Pilih Obat --</option>
                </select>
                <input type="number" id="inputStokbaru" placeholder="Jumlah Stok Baru" min="0">
                <button class="btn-save" onclick="simpanStok()">Simpan Stok</button>
            </div>
        </div>

        <div class="card-admin">
            <h3>📊 Daftar Stok Obat Real-time</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Obat</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Sisa Stok</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="tabelObatAdmin"></tbody>
            </table>
        </div>
    </div>

    <script>
    let listObat = [];

    document.addEventListener("DOMContentLoaded", () => {
        muatDataAdmin();
    });

    function muatDataAdmin() {
        fetch('get_obat.php')
            .then(res => res.json())
            .then(data => {
                listObat = data;
                renderTabelDanDropdown();
            });
    }

    function renderTabelDanDropdown() {
        const tabel = document.getElementById("tabelObatAdmin");
        const dropdown = document.getElementById("selectObat");
        
        tabel.innerHTML = "";
        dropdown.innerHTML = '<option value="">-- Pilih Obat --</option>';
        
        listObat.forEach(item => {
            let option = document.createElement("option");
            option.value = item.id;
            option.text = item.nama;
            dropdown.appendChild(option);
            
            let statusBadge = item.stok > 0 
                ? `<span class="badge badge-success">Tersedia (${item.stok})</span>` 
                : `<span class="badge badge-danger">Habis</span>`;
                
            let tr = document.createElement("tr");
            tr.innerHTML = `
                <td>${item.id}</td>
                <td><b>${item.nama}</b></td>
                <td>${item.kategori}</td>
                <td>Rp ${parseInt(item.harga).toLocaleString("id-ID")}</td>
                <td>${item.stok} Pcs</td>
                <td>${statusBadge}</td>
            `;
            tabel.appendChild(tr);
        });
    }

    function simpanStok() {
        const idObat = document.getElementById("selectObat").value;
        const stokBaru = document.getElementById("inputStokbaru").value;
        
        if (!idObat || stokBaru === "") {
            return alert("Pilih obat dan isi stok barunya!");
        }
        
        let formData = new FormData();
        formData.append('id', idObat);
        formData.append('stok', stokBaru);
        
        fetch('update_stok.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                alert(data.message);
                document.getElementById("inputStokbaru").value = "";
                muatDataAdmin(); // Memuat ulang data asli dari database
            } else {
                alert("Gagal memperbarui database: " + data.message);
            }
        })
        .catch(err => {
            alert("Terjadi kesalahan sistem atau database terputus.");
            console.error(err);
        });
    }
    </script>
<?php endif; ?>
</body>
</html>