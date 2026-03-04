<?php
include 'koneksi.php';

// Proses update pengembalian
if (isset($_POST['update'])) {
    $id = $_POST['id_pengembalian'];
    $status = $_POST['status'];
    $tgl_kembali = $_POST['tgl_kembali'];

    $denda = 0;

    if ($status == 'sudah dikembalikan') {
    $query = "SELECT tgl_selesai, id_pemesanan FROM pengembalian WHERE id_pengembalian = '$id'";
    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_assoc($result);

    if ($data) {
        $tgl_selesai = new DateTime($data['tgl_selesai']);
        $tgl_kembali_obj = new DateTime($tgl_kembali);

        if ($tgl_kembali_obj > $tgl_selesai) {
            $selisih = $tgl_selesai->diff($tgl_kembali_obj)->days;
            $denda = $selisih * 50000;
          // persiapkan status_denda
                $statusDenda = ($denda > 0) ? 'belum dibayar' : NULL;

                $stmt = $conn->prepare("
                UPDATE pengembalian
                SET status          = ?,
                tgl_kembali     = ?,
                denda           = ?,
                status_denda    = ?
                WHERE id_pengembalian = ?
    ");
                $stmt->bind_param("ssisi", $status, $tgl_kembali, $denda, $statusDenda, $id);
                $stmt->execute();
            }

        // Ambil id_kendaraan dari pemesanan
        $id_pemesanan = $data['id_pemesanan'];
        $res_kendaraan = mysqli_query($conn, "SELECT id_kendaraan FROM pemesanan WHERE id_pemesanan = '$id_pemesanan'");
        $kendaraan = mysqli_fetch_assoc($res_kendaraan);
        $id_kendaraan = $kendaraan['id_kendaraan'];

        // Update status kendaraan menjadi tersedia
        mysqli_query($conn, "UPDATE kendaraan SET status = 'tersedia' WHERE id_kendaraan = '$id_kendaraan'");
    }
}

    $update = "UPDATE pengembalian SET status='$status', tgl_kembali='$tgl_kembali', denda='$denda' WHERE id_pengembalian='$id'";
    mysqli_query($conn, $update);
}

// Proses delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM pengembalian WHERE id_pengembalian='$id'");
}

// Ambil data pengembalian
$result = mysqli_query($conn, "SELECT * FROM pengembalian");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pengembalian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: rgb(207, 203, 200);
            font-family: 'Segoe UI', sans-serif;
            animation: fadeSlide 0.6s ease-in-out;
        }

        .container {
            margin-top: 50px;
            background-color: #ffffff;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            padding: 30px;
            animation: slideFade 0.6s ease-out;
        }

        @keyframes slideFade {
            from {
                transform: translateY(-20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        .table thead {
            background-color: #2c3e50;
            color: white;
        }

        .table td, .table th {
            vertical-align: middle;
            text-align: center;
        }

        .btn-update {
            background-color: #28a745;
            color: white;
        }

        .btn-update:hover {
            background-color: #218838;
        }

        .btn-delete {
            background-color: #dc3545;
            color: white;
        }

        .btn-delete:hover {
            background-color: #c82333;
        }

        .btn-back {
            margin-top: 25px;
            display: block;
            width: fit-content;
            margin-left: auto;
            margin-right: auto;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            color: #666;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

<div class="container">
    <h2><i class="bi bi-card-checklist"></i> Data Pengembalian Kendaraan</h2>
    <table class="table table-bordered table-striped table-hover">
        <thead>
            <tr>
                <th># ID</th>
                <th><i class="bi bi-person-badge"></i> ID Pelanggan</th>
                <th><i class="bi bi-file-earmark-text"></i> ID Pemesanan</th>
                <th><i class="bi bi-calendar-check"></i> Tanggal Sewa</th>
                <th><i class="bi bi-calendar-x"></i> Tanggal Selesai</th>
                <th><i class="bi bi-calendar-plus"></i> Tanggal Kembali</th>
                <th style="min-width: 150px;"><i class="bi bi-info-circle"></i> Status</th>
                <th><i class="bi bi-cash-coin"></i> Denda</th>
                <th style="min-width: 150px;"><i class="bi bi-gear"></i> Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_array($result)): ?>
                <form method="POST">
                    <tr>
                        <td><?= $row['id_pengembalian'] ?></td>
                        <td><?= $row['id_pelanggan'] ?></td>
                        <td><?= $row['id_pemesanan'] ?></td>
                        <td><?= $row['tgl_sewa'] ?></td>
                        <td><?= $row['tgl_selesai'] ?></td>
                        <td>
                            <input type="date" name="tgl_kembali" class="form-control"
                                   value="<?= $row['tgl_kembali'] ?>" required>
                        </td>
                        <td>
                            <select name="status" class="form-control" required>
                                <option value="belum dikembalikan" <?= $row['status'] == 'belum dikembalikan' ? 'selected' : '' ?>>Belum Dikembalikan</option>
                                <option value="sudah dikembalikan" <?= $row['status'] == 'sudah dikembalikan' ? 'selected' : '' ?>>Sudah Dikembalikan</option>
                            </select>
                        </td>
                        <td>Rp <?= number_format($row['denda'] ?? 0, 0, ',', '.') ?><br>
                                <?php if ($row['denda'] > 0): ?>
                                    <?php if ($row['status_denda'] == 'sudah dibayar'): ?>
                                        <span class="badge bg-success mt-1">Denda Lunas</span>
                                    <?php else: ?>
                                        <a href="denda.php?id=<?= $row['id_pengembalian'] ?>" class="btn btn-sm btn-warning mt-1">
                                            <i class="bi bi-wallet2"></i> Bayar Denda
                                        </a>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="badge bg-secondary mt-1">Tidak Ada Denda</span>
                                <?php endif; ?></td>
                        <td>
                            <input type="hidden" name="id_pengembalian" value="<?= $row['id_pengembalian'] ?>">
                            <button type="submit" name="update" class="btn btn-sm btn-update">
                                <i class="bi bi-arrow-repeat"></i> Update
                            </button>
                            <a href="?delete=<?= $row['id_pengembalian'] ?>" class="btn btn-sm btn-delete"
                               onclick="return confirm('Hapus data ini?')">
                                <i class="bi bi-trash"></i> Hapus
                            </a>
                        </td>
                    </tr>
                </form>
            <?php endwhile; ?>
        </tbody>
    </table>

    <!-- Tombol Kembali -->
    <a href="admin_menu.php" class="btn btn-secondary btn-back">
        <i class="bi bi-arrow-left"></i> Kembali ke Menu
    </a>
</div>

<div class="footer">
    &copy; <?= date('Y') ?> Aplikasi Rental Kendaraan
</div>

</body>
</html>
