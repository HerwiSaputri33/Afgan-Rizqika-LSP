<?php
// ============================
// MEMULAI SESSION
// ============================
session_start();

// ============================
// CEK LOGIN
// ============================
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// ============================
// DATA PLAYSTATION
// ============================
$pslist = [
    ["PS 3", 15000, "ps3.jpg"],
    ["PS 4", 25000, "ps4.jpg"],
    ["PS 5", 35000, "ps5.jpg"]
];

// ============================
// AMBIL DATA DARI URL
// ============================
$id = $_GET['ps'] ?? '';

// ============================
// AMBIL DATA DARI FORM
// ============================
$nama     = $_POST['nama'] ?? '';
$jk       = $_POST['jk'] ?? '';
$nik      = $_POST['nik'] ?? '';
$tanggal  = $_POST['tanggal'] ?? '';
$durasi   = $_POST['durasi'] ?? 0;
$snack    = isset($_POST['snack']) ? 20000 : 0;
$voucher  = $_POST['voucher'] ?? '';

$pilps    = $_POST['jenisps'] ?? $id;
$harga    = 0;
$total    = 0;
$diskon   = 0;
$potongan = 0;

// ============================
// AMBIL HARGA BERDASARKAN PS
// ============================
foreach ($pslist as $p) {
    if ($p[0] == $pilps) {
        $harga = $p[1];
    }
}

// ============================
// FUNGSI FORMAT RUPIAH
// ============================
function rupiah($angka){
    return "Rp " . number_format($angka,0,',','.');
}

// ============================
// PROSES HITUNG TOTAL
// ============================
if (isset($_POST['hitung'])) {

    // total awal
    $total = $harga * $durasi;

    // diskon 10% jika durasi > 5 jam
    if ($durasi > 5) {
        $diskon = $total * 0.1;
    }

    // ============================
    // CEK VOUCHER
    // ============================
    if ($voucher == "HEWI10") { 
        $potongan = 10000;
    } elseif ($voucher == "PS2 0") {
        $potongan = 20000;
    } elseif ($voucher == "HEMAT30") {
        $potongan = 30000;
    }

    // hitung total akhir
    $total = $total + $snack - $diskon - $potongan;

    // total tidak boleh minus
    if ($total < 0) {
        $total = 0;
    }
}

// ============================
// SIMPAN DATA KE SESSION
// ============================
if (isset($_POST['simpan'])) {

    if (  
        empty($nama) ||
        empty($jk) ||
        empty($nik) ||
        empty($pilps) ||
        empty($tanggal) ||
        empty($durasi)
    ) {
        echo "<script>alert('semua data wajib diisi');</script>";
    } else {

        $_SESSION['sewa'][] = [
            'nama'    => $nama,
            'ps'      => $pilps,
            'durasi'  => $durasi,
            'voucher' => $voucher,
            'total'   => $total
        ];

        echo "<script>
            alert('data berhasil disimpan');
            window.location.href='index.php';
        </script>";
        exit;
    }
}
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>rental playstation</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f6f9;
    font-size:14px;
}
.card{
    border:none;
    border-radius:12px;
    box-shadow:0 4px 15px rgba(0,0,0,.05);
}
.card-img-top{
    height:300px;
    object-fit:cover;
}
</style>
</head>

<body>

<!-- ================= NAVBAR ================= -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
<div class="container">
    <a class="navbar-brand">hewi rental</a>
    <div class="navbar-nav">
        <a class="nav-link" href="#produk">produk</a>
        <a class="nav-link" href="#harga">daftar harga</a>
        <a class="nav-link" href="#tentang">tentang kami</a>
        <a class="nav-link" href="#sewa">sewa ps</a>
    </div>
</div>
</nav>

<div class="container">

<!-- ================= PRODUK ================= -->
<div class="card p-4 mb-4" id="produk">
<h5>produk playstation</h5>
<div class="row">
<?php foreach ($pslist as $p): ?>
<div class="col-md-4 mb-3">
    <div class="card h-100 text-center">
        <img src="img/<?= $p[2] ?>" class="card-img-top">
        <div class="card-body">
            <h6><?= $p[0] ?></h6>
            <p><?= rupiah($p[1]) ?> / jam</p>
            <a href="?ps=<?= $p[0] ?>#sewa" class="btn btn-primary w-100">
                sewa sekarang
            </a>
        </div>
    </div>
</div>
<?php endforeach ?>
</div>
</div>

<!-- ================= DAFTAR HARGA ================= -->
<div class="card p-4 mb-4" id="harga">
<h5>daftar harga</h5>
<table class="table table-bordered">
<tr>
    <th>jenis ps</th>
    <th>harga / jam</th>
</tr>
<?php foreach ($pslist as $p): ?>
<tr>
    <td><?= $p[0] ?></td>
    <td><?= rupiah($p[1]) ?></td>
</tr>
<?php endforeach ?>
</table>
</div>

<!-- ================= TENTANG KAMI ================= -->
<div class="card p-4 mb-4" id="tentang">
<h5>tentang kami</h5>
<p>kami adalah tempat rental playstation dengan fasilitas nyaman dan harga terjangkau.</p>
<ul>
    <li>alamat : jl Sungai Andai no 123</li>
    <li>telepon : 08123456789</li>
    <li>email : hewirental@gmail.com</li>
</ul>
</div>

<!-- ================= FORM SEWA ================= -->
<div class="card p-4 mb-4" id="sewa">
<h5>form sewa playstation</h5>

<form method="post">

<input type="text" class="form-control mb-2" name="nama" placeholder="nama pemesan" value="<?= $nama ?>" required>

<select name="jk" class="form-select mb-2" required>
    <option value="">-- jenis kelamin --</option>
    <option <?= $jk=='laki-laki'?'selected':'' ?>>laki-laki</option>
    <option <?= $jk=='perempuan'?'selected':'' ?>>perempuan</option>
</select>

<input type="text" class="form-control mb-2" name="nik" maxlength="16" placeholder="nomor identitas" value="<?= $nik ?>" required>

<select name="jenisps" class="form-select mb-2" onchange="this.form.submit()" required>
    <option value="">-- pilih ps --</option>
    <?php foreach ($pslist as $p): ?>
    <option value="<?= $p[0] ?>" <?= $pilps==$p[0]?'selected':'' ?>>
        <?= $p[0] ?>
    </option>
    <?php endforeach ?>
</select>

<input type="text" class="form-control mb-2" value="<?= rupiah($harga) ?>" readonly>

<input type="date" class="form-control mb-2" name="tanggal" value="<?= $tanggal ?>" required>

<input type="number"
       class="form-control mb-2"
       name="durasi"
       min="1"
       step="1"
       value="<?= $durasi ?>"
       required>

<!-- INPUT VOUCHER -->
<input type="text"
       class="form-control mb-2"
       name="voucher"
       placeholder="kode voucher"
       value="<?= $voucher ?>">

<div class="form-check mb-2">
    <input class="form-check-input" type="checkbox" name="snack" <?= $snack?'checked':'' ?>>
    <label class="form-check-label">termasuk snack (+20.000)</label>
</div>

<button class="btn btn-primary w-100 mb-2" name="hitung">
    hitung total
</button>

<input type="text" class="form-control mb-2" value="<?= rupiah($total) ?>" readonly>

<button class="btn btn-success w-100" name="simpan">
    simpan
</button>

</form>
</div>

</div>
</body>
</html>
