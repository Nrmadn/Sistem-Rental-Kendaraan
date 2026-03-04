<?php
include 'koneksi.php';

$id = $_GET['id'];
$query = "SELECT * FROM pengembalian WHERE id_pengembalian='$id'";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

if (!$data || $data['denda'] <= 0) {
    echo "<script>alert('Tidak ada denda yang perlu dibayar'); window.location='pengembalian.php';</script>";
    exit;
}

if (isset($_POST['bayar'])) {
    $metode_bayar = $_POST['metode_bayar'];
    $jumlah_denda = $data['denda'];
    $total_bayar = $jumlah_denda; // Bisa ditambahkan diskon atau biaya tambahan jika perlu

    // Simpan riwayat denda ke dalam tabel riwayat_denda
    $query_riwayat = "INSERT INTO denda (id_pengembalian, metode_bayar, jumlah_denda, total_bayar) 
                      VALUES ('$id', '$metode_bayar', '$jumlah_denda', '$total_bayar')";
    mysqli_query($conn, $query_riwayat);

    // Update status pengembalian
    mysqli_query($conn, "UPDATE pengembalian SET status_denda='sudah dibayar' WHERE id_pengembalian='$id'");

    echo "<script>alert('Pembayaran berhasil!'); window.location='pengembalian.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bayar Denda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5 p-4 bg-white rounded shadow">
    <h3 class="mb-4">Pembayaran Denda</h3>
    <form method="POST">
        <div class="mb-3">
            <label>ID Pengembalian</label>
            <input type="text" class="form-control" value="<?= $data['id_pengembalian'] ?>" readonly>
        </div>
        <div class="mb-3">
            <label>Jumlah Denda</label>
            <input type="text" class="form-control" value="Rp <?= number_format($data['denda'], 0, ',', '.') ?>" readonly>
        </div>
        <div class="mb-3">
            <label>Metode Pembayaran</label>
            <select name="metode_bayar" class="form-control" required>
                <option value="Tunai">Tunai</option>
                <option value="Transfer">Transfer</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Total Bayar</label>
            <input type="text" class="form-control" value="Rp <?= number_format($data['denda'], 0, ',', '.') ?>" readonly>
        </div>
        <button type="submit" name="bayar" class="btn btn-success">
            <i class="bi bi-cash-coin"></i> Bayar Sekarang
        </button>
        <a href="pengembalian.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

</body>
</html>