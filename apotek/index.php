<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Raihani Care Pharmacy</title>
<style>
    body { font-family: Arial, sans-serif; margin: 0; background: #f4f6f9; color: #333; }
    header { background: #ff9dc9; color: white; padding: 15px; text-align: center; position: relative; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
    .user-status { position: absolute; right: 20px; top: 50%; transform: translateY(-50%); color: white; display: flex; align-items: center; gap: 10px; }
    .user-status button { border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; font-weight: bold; font-size: 13px; }
    .btn-logout { background: #dc3545; color: white; }
    
    .auth-container { max-width: 400px; margin: 80px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
    .auth-container h3 { margin-top: 0; text-align: center; color: #ff9dc9; font-size: 24px; margin-bottom: 20px; }
    .auth-form { display: flex; flex-direction: column; gap: 15px; }
    .auth-form input { padding: 12px; border-radius: 6px; border: 1px solid #ccc; font-size: 14px; }
    .auth-toggle { text-align: center; margin-top: 20px; font-size: 14px; }
    .auth-toggle span { color: #ff9dc9; cursor: pointer; font-weight: bold; text-decoration: underline; }
    
    .top-bar { display: flex; gap: 15px; padding: 15px; background: white; border-bottom: 1px solid #e0e0e0; justify-content: center; }
    .top-bar input, .top-bar select { padding: 10px; border-radius: 6px; border: 1px solid #ccc; font-size: 14px; width: 250px; }
    
    .main { display: flex; max-width: 1200px; margin: 20px auto; gap: 20px; padding: 0 15px; }
    .produk { flex: 1; display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px; }
    
    .card { background: white; border-radius: 10px; padding: 15px; box-shadow: 0 3px 10px rgba(0,0,0,0.05); text-align: center; border: 1px solid #eef2f5; display: flex; flex-direction: column; justify-content: space-between; }
    .card img { width: 100px; height: 100px; object-fit: contain; margin: 0 auto 15px auto; display: block; }
    .card h3 { margin: 10px 0 5px 0; font-size: 16px; color: #333; }
    .card p { margin: 5px 0; font-size: 13px; color: #777; }
    .card .harga { color: #28a745; font-weight: bold; font-size: 16px; margin: 8px 0; }
    
    .info-stok-bawah { font-size: 14px; font-weight: bold; color: #17a2b8; margin: 8px 0; min-height: 18px; }
    
    .qty-control { display: flex; justify-content: center; align-items: center; gap: 12px; margin: 10px 0; }
    .qty-control button { padding: 5px 12px; background: #e0e0e0; border: none; cursor: pointer; border-radius: 4px; font-weight: bold; font-size: 16px; }
    .qty-control span { font-weight: bold; min-width: 20px; text-align: center; }
    
    button { padding: 8px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; }
    .btn-stok { background: #17a2b8; color: white; margin-bottom: 5px; width: 100%; }
    .btn-beli { background: #28a745; color: white; width: 100%; }
    .btn-checkout { background: #ff9dc9; color: white; width: 100%; font-weight: bold; font-size: 16px; padding: 12px; margin-top: 15px; }
    
    .cart { width: 320px; background: white; border: 1px solid #e0e0e0; border-radius: 10px; padding: 20px; box-shadow: 0 3px 10px rgba(0,0,0,0.05); height: fit-content; position: sticky; top: 20px; }
    .cart h3 { margin-top: 0; border-bottom: 2px solid #ff9dc9; padding-bottom: 10px; color: #333; }
    .cart ul { list-style: none; padding: 0; margin: 15px 0; max-height: 300px; overflow-y: auto; }
    .cart ul li { padding: 8px 0; border-bottom: 1px dashed #eee; font-size: 14px; display: flex; justify-content: space-between; }
    
    .habis { color: red; font-weight: bold; }
    .hidden { display: none !important; }

    /* ================= TAMPILAN STRUK DI LAYAR ================= */
    .modal-struk { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: flex; justify-content: center; align-items: center; z-index: 9999; }
    .struk-box { background: #fff; width: 300px; padding: 20px; border-radius: 4px; box-shadow: 0 4px 10px rgba(0,0,0,0.2); font-family: 'Courier New', Courier, monospace; font-size: 13px; color: #000; line-height: 1.4; }
    .struk-header { text-align: center; border-bottom: 1px dashed #000; padding-bottom: 10px; margin-bottom: 10px; }
    .struk-header h4 { margin: 0 0 5px 0; font-size: 16px; }
    .struk-item { display: flex; justify-content: space-between; margin-bottom: 5px; }
    .struk-total { border-top: 1px dashed #000; margin-top: 10px; padding-top: 10px; font-weight: bold; }
    .struk-footer { text-align: center; border-top: 1px dashed #000; margin-top: 15px; padding-top: 10px; font-size: 11px; }
    .struk-actions { display: flex; gap: 10px; margin-top: 15px; }
    .struk-actions button { flex: 1; padding: 8px; font-family: sans-serif; }
    .btn-print { background: #28a745; color: white; }
    .btn-tutup-struk { background: #6c757d; color: white; }

    @media print {
        body * { visibility: hidden; background: none; }
        .modal-struk, .modal-struk * { visibility: visible; }
        .modal-struk { position: absolute; left: 0; top: 0; width: 100%; height: auto; background: none; display: block; }
        .struk-box { width: 100%; border: none; box-shadow: none; padding: 0; margin: 0; }
        .struk-actions { display: none; }
    }
</style>
</head>
<body>

<header>
    <h2>💊 Raihani Care Pharmacy</h2>
    <div id="userStatus" class="user-status <?php echo isset($_SESSION['user']) ? '' : 'hidden'; ?>">
        <span>Halo, <span id="usernameDisplay" style="font-weight:bold;"><?php echo htmlspecialchars($_SESSION['user'] ?? ''); ?></span>!</span>
        <button class="btn-logout" onclick="logout()">Log Out</button>
    </div>
</header>

<div id="authSection" class="auth-container <?php echo isset($_SESSION['user']) ? 'hidden' : ''; ?>">
    <div id="loginFormContainer">
        <h3>Masuk Akun</h3>
        <div class="auth-form">
            <input type="text" id="loginUsername" placeholder="Username" required>
            <input type="password" id="loginPassword" placeholder="Password" required>
            <button class="btn-beli" onclick="login()">Log In</button>
        </div>
        <div class="auth-toggle">Belum punya akun? <span onclick="toggleAuthForm(false)">Daftar Sekarang</span></div>
    </div>

    <div id="registerFormContainer" class="hidden">
        <h3>Daftar Akun Baru</h3>
        <div class="auth-form">
            <input type="text" id="regUsername" placeholder="Buat Username" required>
            <input type="password" id="regPassword" placeholder="Buat Password" required>
            <button class="btn-stok" onclick="register()">Daftar Akun</button>
        </div>
        <div class="auth-toggle">Sudah punya akun? <span onclick="toggleAuthForm(true)">Log In</span></div>
    </div>
</div>

<div id="mainStoreSection" class="<?php echo isset($_SESSION['user']) ? '' : 'hidden'; ?>">
    <div class="top-bar">
        <input type="text" id="search" placeholder="🔍 Cari nama obat...">
        <select id="filter">
            <option value="all">📁 Semua Kategori</option>
            <option value="Obat Demam & Pereda Nyeri">Obat Demam & Pereda Nyeri</option>
            <option value="Obat Alergi">Obat Alergi</option>
            <option value="Obat Lambung & Pencernaan">Obat Lambung & Pencernaan</option>
            <option value="Obat Diare & Sembelit">Obat Diare & Sembelit</option>
            <option value="Vitamin & Suplemen">Vitamin & Suplemen</option>
            <option value="Obat Mata & Telinga">Obat Mata & Telinga</option>
            <option value="Obat Flu & Batuk">Obat Flu & Batuk</option>
        </select>
    </div>

    <div class="main">
        <div class="produk" id="produkList"></div>
        <div class="cart">
            <h3>🛒 Keranjang Belanja</h3>
            <ul id="cartList"></ul>
            <p><b>Total: <span style="color: #28a745; float: right;">Rp <span id="total">0</span></span></b></p>
            <p><button class="btn-checkout" onclick="checkout()">Check Out</button></p>
        </div>
    </div>
</div>

<div id="containerStruk" class="modal-struk hidden">
    <div class="struk-box">
        <div class="struk-header">
            <h4>RAIHANI CARE PHARMACY</h4>
            <p>Jl. Kesehatan No. 123, Indonesia<br>Telp: (021) 555-789</p>
            <p style="text-align: left; font-size: 11px; margin: 10px 0 0 0;">
                Tgl : <span id="strukTanggal"></span><br>
                Kasir: System Automatic<br>
                User : <span id="strukUser"></span>
            </p>
        </div>
        
        <div id="strukItems"></div>
        
        <div class="struk-total">
            <div class="struk-item">
                <span>TOTAL BELANJA</span>
                <span id="strukTotalHarga"></span>
            </div>
        </div>
        
        <div class="struk-footer">
            <p>-- Terima Kasih Atas Kunjungan Anda --<br>Semoga Lekas Sembuh</p>
        </div>
        
        <div class="struk-actions">
            <button class="btn-print" onclick="window.print()">🖨️ Cetak Struk</button>
            <button class="btn-tutup-struk" onclick="tutupStruk()">Tutup</button>
        </div>
    </div>
</div>

<script>
let obat = [];
let cart = {};
let total = 0;
const container = document.getElementById("produkList");

if (<?php echo isset($_SESSION['user']) ? 'true' : 'false'; ?>) {
    muatObatDariDB();
}

function toggleAuthForm(showLogin) {
    if (showLogin) {
        document.getElementById("loginFormContainer").classList.remove("hidden");
        document.getElementById("registerFormContainer").classList.add("hidden");
    } else {
        document.getElementById("loginFormContainer").classList.add("hidden");
        document.getElementById("registerFormContainer").classList.remove("hidden");
    }
}

function muatObatDariDB(callback) {
    fetch('get_obat.php')
        .then(res => res.json())
        .then(data => {
            node = data;
            obat = data;
            tampilProduk(obat);
            if (typeof callback === "function") callback();
        });
}

function register() {
    let user = document.getElementById("regUsername").value.trim();
    let pass = document.getElementById("regPassword").value.trim();
    if(!user || !pass) return alert("Username dan Password wajib diisi!");

    let formData = new FormData();
    formData.append('username', user);
    formData.append('password', pass);

    fetch('proses_auth.php?action=register', { method: 'POST', body: formData })
        .then(res => res.json())
        .then(data => {
            alert(data.message);
            if(data.status === 'success') {
                toggleAuthForm(true);
            }
        });
}

// ================= MODIFIKASI FITUR LOGIN PINTAR =================
function login() {
    let user = document.getElementById("loginUsername").value.trim();
    let pass = document.getElementById("loginPassword").value.trim();
    if(!user || !pass) return alert("Username dan Password wajib diisi!");

    let formData = new FormData();
    formData.append('username', user);
    formData.append('password', pass);

    fetch('proses_auth.php?action=login', { method: 'POST', body: formData })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                if (data.role === 'admin') {
                    alert("Login Berhasil Sebagai Admin!");
                    window.location.href = 'admin.php'; // Langsung lempar ke halaman admin
                } else {
                    alert("Login Berhasil!");
                    location.reload(); // Refresh halaman toko pembeli biasa
                }
            } else {
                alert(data.message);
            }
        });
}

function logout() {
    fetch('proses_auth.php?action=logout')
        .then(() => { location.reload(); });
}

function tanganiErrorGambar(imgElement, id) {
    const extensions = ['jpeg', 'jpg', 'webp', 'png', 'avif'];
    let currentSrc = imgElement.src;
    let currentExt = currentSrc.split('.').pop().toLowerCase();
    let nextIndex = extensions.indexOf(currentExt) + 1;
    
    if (nextIndex < extensions.length) {
        imgElement.src = `${id}.${extensions[nextIndex]}`;
    } else {
        imgElement.src = 'https://via.placeholder.com/100?text=Obat';
        imgElement.onerror = null;
    }
}

let openedStockBoxes = {};

function tampilProduk(data) {
    container.innerHTML = "";
    if(data.length === 0) {
        container.innerHTML = "<p style='grid-column: 1/-1; text-align:center; color:#999;'>Obat tidak ditemukan.</p>";
        return;
    }

    data.forEach((item) => {
        const originalIndex = obat.findIndex(o => o.nama === item.nama);
        const card = document.createElement("div");
        card.className = "card";
        card.innerHTML = `
            <img src="${item.id}.jpeg" onerror="tanganiErrorGambar(this, ${item.id})">
            <h3>${item.nama}</h3>
            <p>📁 ${item.kategori}</p>
            <p class="harga">Rp ${parseInt(item.harga).toLocaleString("id-ID")}</p>
            
            <div id="stok-box-${originalIndex}" class="info-stok-bawah"></div>

            <div class="qty-control">
                <button onclick="kurang(${originalIndex})">-</button>
                <span id="qty-${originalIndex}">0</span>
                <button onclick="tambah(${originalIndex})">+</button>
            </div>
            <button class="btn-stok" onclick="cekStok(${originalIndex})">Cek Stok</button>
            <button class="btn-beli" onclick="beli(${originalIndex})">Beli</button>
        `;
        container.appendChild(card);

        if (openedStockBoxes[item.nama]) {
            let targetBox = card.querySelector(`#stok-box-${originalIndex}`);
            if (item.stok > 0) {
                targetBox.innerHTML = "Stok Tersedia: " + item.stok;
                targetBox.style.color = "#17a2b8";
            } else {
                targetBox.innerHTML = "<span class='habis'>Stok Habis!</span>";
            }
        }
    });
}

function tambah(index) {
    let qty = document.getElementById("qty-" + index);
    if (parseInt(qty.innerText) < obat[index].stok) qty.innerText++;
}

function kurang(index) {
    let qty = document.getElementById("qty-" + index);
    if (parseInt(qty.innerText) > 0) qty.innerText--;
}

function cekStok(index) {
    let item = obat[index];
    let targetBox = document.getElementById("stok-box-" + index);
    
    openedStockBoxes[item.nama] = true;
    
    if (item.stok > 0) {
        targetBox.innerHTML = "Stok Tersedia: " + item.stok;
        targetBox.style.color = "#17a2b8";
    } else {
        targetBox.innerHTML = "<span class='habis'>Stok Habis!</span>";
    }
}

function beli(index) {
    let item = obat[index];
    let qty = parseInt(document.getElementById("qty-" + index).innerText);
    if (qty === 0) return alert("Tentukan jumlah terlebih dahulu!");

    if (item.stok < qty) return alert("Stok tidak mencukupi!");

    item.stok -= qty;
    if (!cart[item.nama]) cart[item.nama] = { qty: 0, harga: item.harga };
    cart[item.nama].qty += qty;
    total += item.harga * qty;

    document.getElementById("qty-" + index).innerText = 0;
    
    let targetBox = document.getElementById("stok-box-" + index);
    if (targetBox.innerText !== "") {
        targetBox.innerHTML = item.stok > 0 ? "Stok Tersedia: " + item.stok : "<span class='habis'>Stok Habis!</span>";
    }

    updateCart();
}

function updateCart() {
    const cartList = document.getElementById("cartList");
    cartList.innerHTML = "";
    for (let nama in cart) {
        let li = document.createElement("li");
        li.innerHTML = `<span>${nama} (x${cart[nama].qty})</span> <b>Rp ${(cart[nama].harga * cart[nama].qty).toLocaleString("id-ID")}</b>`;
        cartList.appendChild(li);
    }
    document.getElementById("total").textContent = total.toLocaleString("id-ID");
}

function checkout() {
    if (Object.keys(cart).length === 0) return alert("Keranjang kosong!");

    fetch('checkout.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ cart: cart })
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            buatStruk();
            cart = {}; total = 0;
            updateCart();
            muatObatDariDB();
        } else {
            alert(data.message);
        }
    });
}

function buatStruk() {
    const strukItems = document.getElementById("strukItems");
    const usernameDisplay = document.getElementById("usernameDisplay").innerText;
    
    strukItems.innerHTML = "";
    for (let nama in cart) {
        let subtotal = cart[nama].harga * cart[nama].qty;
        let itemDiv = document.createElement("div");
        itemDiv.className = "struk-item";
        itemDiv.innerHTML = `
            <div>${nama}<br>&nbsp;&nbsp;${cart[nama].qty} x Rp ${parseInt(cart[nama].harga).toLocaleString("id-ID")}</div>
            <div style="align-self: flex-end;">Rp ${subtotal.toLocaleString("id-ID")}</div>
        `;
        strukItems.appendChild(itemDiv);
    }
    
    let sekarang = new Date();
    document.getElementById("strukTanggal").innerText = sekarang.toLocaleString("id-ID");
    document.getElementById("strukUser").innerText = usernameDisplay;
    document.getElementById("strukTotalHarga").innerText = "Rp " + total.toLocaleString("id-ID");
    
    document.getElementById("containerStruk").classList.remove("hidden");
}

function tutupStruk() {
    document.getElementById("containerStruk").classList.add("hidden");
}

document.getElementById("search").addEventListener("input", function(e) {
    let keyword = e.target.value.toLowerCase();
    tampilProduk(obat.filter(o => o.nama.toLowerCase().includes(keyword)));
});
document.getElementById("filter").addEventListener("change", function(e) {
    let val = e.target.value;
    tampilProduk(val === "all" ? obat : obat.filter(o => o.kategori === val));
});
</script>
</body>
</html>