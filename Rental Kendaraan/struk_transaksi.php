<?php
include 'koneksi.php';
if (!isset($_GET['id'])) {
    echo "<script>alert('ID transaksi tidak ditemukan'); window.location='input_transaksi.php';</script>";
    exit;
}

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM transaksi WHERE id_Transaksi = '$id'");
$data = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Struk Transaksi</title>
    <meta http-equiv="refresh" content="7;url=admin_menu.php">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: #f1f5f9;
            font-family: 'Segoe UI', sans-serif;
        }

        .receipt {
            max-width: 500px;
            margin: 80px auto;
            background: white;
            padding: 35px 40px;
            border-radius: 12px;
            box-shadow: 0 0 18px rgba(0, 0, 0, 0.1);
        }

        .receipt h3 {
            text-align: center;
            margin-bottom: 25px;
        }

        .receipt .row {
            margin-bottom: 10px;
        }

        .print-note {
            margin-top: 30px;
            font-style: italic;
            text-align: center;
            color: #666;
        }

        .icon-big {
            font-size: 40px;
            color: #4caf50;
            text-align: center;
            display: block;
            margin-bottom: 10px;
        }

        @keyframes zoomIn {
            from {
                transform: scale(0.8);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .receipt {
            animation: zoomIn 0.8s ease-out;
        }
    </style>
</head>

<body>

    <div class="receipt">
        <div class="icon-big">
            <i class="bi bi-receipt-cutoff"></i>
        </div>
        <h3>Struk Pembayaran</h3>

        <div class="row">
            <div class="col-6 fw-bold">ID Transaksi</div>
            <div class="col-6"><?= $data['id_Transaksi']; ?></div>
        </div>
        <div class="row">
            <div class="col-6 fw-bold">ID Pemesanan</div>
            <div class="col-6"><?= $data['id_pemesanan']; ?></div>
        </div>
        <div class="row">
            <div class="col-6 fw-bold">Tanggal Transaksi</div>
            <div class="col-6"><?= $data['tgl_transaksi']; ?></div>
        </div>
        <div class="row">
            <div class="col-6 fw-bold">Total Bayar</div>
            <div class="col-6">Rp<?= number_format($data['total_bayar'], 0, ',', '.'); ?></div>
        </div>
        <div class="row">
            <div class="col-6 fw-bold">Metode</div>
            <div class="col-6"><?= ucfirst($data['metode_pembayaran']); ?></div>
        </div>
        <div class="row">
            <div class="col-6 fw-bold">Status</div>
            <div class="col-6 text-success"><?= ucwords($data['status_pembayaran']); ?></div>
        </div>

        <div class="print-note mt-4">
            <i class="bi bi-printer"></i> Struk sedang dicetak...
        </div>
    </div>

</body>

</html>