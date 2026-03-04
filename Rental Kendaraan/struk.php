<?php
include 'koneksi.php';

$id_pemesanan = intval($_GET['id_pemesanan'] ?? 0);

// Ambil data pemesanan + kendaraan + pelanggan
$stmt = $conn->prepare("
    SELECT p.*, k.tipe, k.merk, k.no_plat, k.warna, k.harga, pl.nama AS nama_pelanggan
    FROM pemesanan p
    JOIN kendaraan k ON p.id_kendaraan = k.id_kendaraan
    JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan
    WHERE p.id_pemesanan = ?
");
$stmt->bind_param("i", $id_pemesanan);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    die("❌ Data pemesanan tidak ditemukan.");
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Pemesanan</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f3f4f6;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .receipt-container {
            background: linear-gradient(145deg, #ffffff, #e8eaf6);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 600px;
            text-align: left;
            font-size: 18px;
        }
        .receipt-container h2 {
            text-align: center;
            color: #1a237e;
            font-size: 36px;
            margin-bottom: 20px;
        }
        .receipt-container p {
            margin: 10px 0;
            color: #333;
        }
        .receipt-container strong {
            color: #1a237e;
        }
    </style>
</head>
<body>
    <div class="receipt-container">
        <h2>Struk Pemesanan</h2>
        <p><strong>ID Pemesanan:</strong> <?= $data['id_pemesanan'] ?></p>
        <p><strong>ID Pelanggan:</strong> <?= $data['id_pelanggan'] ?></p>
        <p><strong>Nama Pelanggan:</strong> <?= htmlspecialchars($data['nama_pelanggan']) ?></p>
        <p><strong>Kendaraan:</strong> <?= htmlspecialchars($data['tipe']) ?></p>
        <p><strong>Merk:</strong> <?= htmlspecialchars($data['merk']) ?></p>
        <p><strong>Nomor Plat:</strong> <?= htmlspecialchars($data['no_plat']) ?></p>
        <p><strong>Warna:</strong> <?= htmlspecialchars($data['warna']) ?></p>
        <p><strong>Harga:</strong> Rp <?= number_format($data['harga'], 0, ',', '.') ?></p>
        <p><strong>Tanggal Sewa:</strong> <?= $data['tgl_sewa'] ?></p>
        <p><strong>Tanggal Selesai:</strong> <?= $data['tgl_selesai'] ?></p>
    </div>

<?php
// Cek apakah sudah dikembalikan dan belum direview
$cek_review = $conn->prepare("
    SELECT peng.id_pemesanan 
    FROM pengembalian peng
    LEFT JOIN review rv ON peng.id_pemesanan = rv.id_pemesanan 
    WHERE peng.id_pemesanan = ? 
    AND peng.id_pelanggan = ? 
    AND peng.status = 'sudah dikembalikan' 
    AND rv.id_review IS NULL
");
$cek_review->bind_param("ii", $data['id_pemesanan'], $data['id_pelanggan']);
$cek_review->execute();
$review_result = $cek_review->get_result();

if ($review_result && $review_result->num_rows > 0): ?>
    <script>
        setTimeout(function () {
            alert('Terima kasih telah mengembalikan kendaraan. Silakan beri ulasan.');
            window.location.href = 'review.php?id_pemesanan=<?= $data['id_pemesanan'] ?>';
        }, 1500);
    </script>
<?php endif; ?>
</body>
</html>