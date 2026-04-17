<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// ================= DATA PESAWAT =================
$pesawat = [
    "GRD" => ["nama"=>"Garuda","Eksekutif"=>1500000,"Bisnis"=>900000,"Ekonomi"=>500000],
    "MPT" => ["nama"=>"Merpati","Eksekutif"=>1200000,"Bisnis"=>800000,"Ekonomi"=>400000],
    "BTV" => ["nama"=>"Batavia","Eksekutif"=>1000000,"Bisnis"=>700000,"Ekonomi"=>300000]
];

$tampil = false;

if (isset($_POST['simpan'])) {
    $nama   = $_POST['nama'];
    $kode   = $_POST['kode'];
    $kelas  = $_POST['kelas'];
    $jumlah = $_POST['jumlah'];

    $harga = $pesawat[$kode][$kelas];
    $subtotal = $harga * $jumlah;

    $pajak  = 50000 * $jumlah;
    $diskon = ($jumlah >= 3) ? 0.1 * $subtotal : 0;
    $total  = $subtotal + $pajak - $diskon;

    $kodeBooking = "BK".rand(1000,9999);
    $tanggal = date("d-m-Y H:i");

    $qrdata = "Kode:$kodeBooking | Nama:$nama | Total:$total";

    $tampil = true;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tiket Online</title>

<style>
body{
    margin:0;
    font-family:Arial;
    background:linear-gradient(135deg,#1d2b64,#f8cdda);
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}
.card{
    width:420px;
    background:#fff;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 15px 40px rgba(0,0,0,.3);
}
.header{
    background:#0d6efd;
    color:#fff;
    text-align:center;
    padding:20px;
}
.body{padding:20px;}
input,select{
    width:100%;
    padding:10px;
    margin-bottom:10px;
    border-radius:8px;
}
button{
    width:100%;
    padding:10px;
    background:#0d6efd;
    color:white;
    border:none;
    border-radius:8px;
}
.hasil{
    margin-top:15px;
    border:1px dashed #aaa;
    padding:10px;
    text-align:center;
}
.logout{
    color:white;
    text-decoration:none;
    font-size:12px;
}
</style>
</head>

<body>

<div class="card">
    <div class="header">
        <h2>TIKET ONLINE</h2>
        Jakarta ✈ Malaysia <br>
        <a href="logout.php" class="logout">Logout</a>
    </div>

    <div class="body">
        <form method="post">
            <input type="text" name="nama" placeholder="Nama" required>

            <select name="kode">
                <option value="GRD">Garuda</option>
                <option value="MPT">Merpati</option>
                <option value="BTV">Batavia</option>
            </select>

            <select name="kelas">
                <option>Eksekutif</option>
                <option>Bisnis</option>
                <option>Ekonomi</option>
            </select>

            <input type="number" name="jumlah" placeholder="Jumlah Tiket" required>

            <button name="simpan">Pesan</button>
        </form>

        <?php if($tampil): ?>
        <div class="hasil">
            <b>STRUK</b><br><br>

            Kode: <?= $kodeBooking ?><br>
            Tanggal: <?= $tanggal ?><br>
            <hr>

            Nama: <?= $nama ?><br>
            Pesawat: <?= $pesawat[$kode]['nama'] ?><br>
            Kelas: <?= $kelas ?><br>
            Jumlah: <?= $jumlah ?><br>

            <hr>
            Total: <b>Rp <?= number_format($total,0,",",".") ?></b><br><br>

            <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=<?= urlencode($qrdata) ?>"><br><br>

            <button onclick="window.print()">Cetak</button>
        </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>