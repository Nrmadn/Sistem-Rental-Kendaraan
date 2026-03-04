<?php
include 'koneksi.php';

// Ambil data transaksi
$data = mysqli_query($conn, "SELECT * FROM transaksi ORDER BY id_transaksi");
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Data Transaksi</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        body {
            background: rgb(197, 204, 209);
            font-family: 'Segoe UI', sans-serif;
        }

        .container {
            margin-top: 60px;
            background: #ffffff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            animation: fadeInTable 1s ease-out;
        }

        .logo-icon {
            font-size: 60px;
            color: #0d6efd;
            display: block;
            text-align: center;
            margin-bottom: 10px;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #1f2937;
        }

        .table thead {
            background-color: rgb(97, 94, 91);
            color: #fff;
        }

        .table td,
        .table th {
            text-align: center;
            vertical-align: middle;
        }

        @keyframes fadeInTable {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .btn-back {
            margin-top: 30px;
            display: block;
            width: fit-content;
            margin-left: auto;
            margin-right: auto;
        }

        footer {
            text-align: center;
            padding: 15px;
            font-size: 0.9rem;
            color: #666;
            margin-top: 40px;
        }
    </style>
</head>

<body>

    <div class="container">
        <!-- Transaksi Icon -->
        <div class="logo-icon">
            <i class="bi bi-cash-stack"></i>
        </div>

        <h2>Data Transaksi</h2>
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>ID Transaksi</th>
                    <th>ID Pemesanan</th>
                    <th>Tanggal Transaksi</th>
                    <th>Total Bayar</th>
                    <th>Metode Pembayaran</th>
                    <th>Status Pembayaran</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_array($data)) { ?>
                    <tr>
                        <td><?= $row['id_Transaksi']; ?></td>
                        <td><?= $row['id_pemesanan']; ?></td>
                        <td><?= $row['tgl_transaksi']; ?></td>
                        <td>Rp<?= number_format($row['total_bayar'], 0, ',', '.'); ?></td>
                        <td><?= ucfirst($row['metode_pembayaran']); ?></td>
                        <td><?= ucwords($row['status_pembayaran']); ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

        <!-- Tombol Kembali -->
        <a href="admin_menu.php" class="btn btn-secondary btn-back">
            <i class="bi bi-arrow-left"></i> Kembali ke Menu
        </a>
    </div>

    <footer>
        &copy; <?= date('Y') ?> Aplikasi Rental Kendaraan
    </footer>

</body>

</html>
