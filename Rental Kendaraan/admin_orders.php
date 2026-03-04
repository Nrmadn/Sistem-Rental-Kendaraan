<?php
include 'koneksi.php';
session_start();

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM pemesanan WHERE id_pemesanan = $id");
    header("Location: admin_orders.php");
    exit;
}

if (isset($_POST['update'])) {
    $id = $_POST['id_pemesanan'];
    $status = $_POST['status'];

    mysqli_query($conn, "UPDATE pemesanan SET status='$status' WHERE id_pemesanan='$id'");

    // Ambil data pemesanan untuk referensi pengembalian
    $get = mysqli_query($conn, "SELECT * FROM pemesanan WHERE id_pemesanan = '$id'");
    $row = mysqli_fetch_assoc($get);

    if ($status == 'selesai') {
        $cek = mysqli_query($conn, "SELECT * FROM pengembalian WHERE id_pemesanan='$id'");
        if (mysqli_num_rows($cek) == 0) {
            mysqli_query($conn, "INSERT INTO pengembalian (id_pelanggan, id_pemesanan, tgl_sewa, tgl_selesai, status) 
            VALUES ('{$row['id_pelanggan']}', '{$row['id_pemesanan']}', '{$row['tgl_sewa']}', '{$row['tgl_selesai']}', 'belum dikembalikan')");
        }
    }

    header("Location: admin_orders.php");
    exit;
}
// Ambil data pemesanan dan harga kendaraan
$pemesanan = mysqli_query($conn, "
    SELECT p.*, k.harga 
    FROM pemesanan p
    JOIN kendaraan k ON p.id_kendaraan = k.id_kendaraan
");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Kelola Pemesanan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #e3f2fd, #ffffff);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            flex-direction: column;
            margin: 0;
        }

        .container {
            background-color: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            flex-grow: 1;
            animation: slideDown 1s ease-out;
            opacity: 0;
            animation-fill-mode: forwards;
        }

        @keyframes slideDown {
            from {
                transform: translateY(-30px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        h2 {
            color: #000;
        }

        .table th,
        .table td {
            vertical-align: middle;
            font-size: 1rem;
            text-align: center;
        }

        footer {
            text-align: center;
            padding: 15px;
            background-color: #f8f9fa;
            color: #666;
            font-size: 0.9rem;
        }

        .icon-title {
            width: 36px;
            margin-right: 10px;
        }

        .status-icon {
            margin-right: 5px;
        }
    </style>
</head>

<body>

    <div class="container mt-5">
        <div class="d-flex align-items-center mb-4">
            <img src="https://cdn-icons-png.flaticon.com/512/743/743007.png" alt="icon" class="icon-title">
            <h2 class="mb-0">Data Pemesanan Kendaraan</h2>
        </div>

        <!-- Tombol Batal -->
        <div class="mb-3 text-end">
            <a href="admin_menu.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left-circle"></i> Kembali ke Menu
            </a>
        </div>
        <table class="table table-bordered table-hover bg-white">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>ID User</th>
                    <th>ID Kendaraan</th>
                    <th>Harga</th> <!-- Tambahan kolom harga -->
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_array($pemesanan)): ?>
                    <tr>
                        <td><?= $row['id_pemesanan'] ?></td>
                        <td><?= $row['id_pelanggan'] ?></td>
                        <td><?= $row['id_kendaraan'] ?></td>
                        <td>Rp<?= number_format($row['harga'], 0, ',', '.') ?></td>
                        <td><?= $row['tgl_sewa'] ?></td>
                        <td><?= $row['tgl_selesai'] ?></td>
                        <form method="POST" action="">
                            <input type="hidden" name="id_pemesanan" value="<?= $row['id_pemesanan'] ?>">
                            <td>
                                <select name="status" class="form-select form-select-sm">
                                    <option value="diproses" <?= $row['status'] == 'diproses' ? 'selected' : '' ?>>Diproses
                                    </option>
                                    <option value="selesai" <?= $row['status'] == 'selesai' ? 'selected' : '' ?>>Selesai
                                    </option>
                                </select>
                            </td>
                            <td>
                                <button type="submit" name="update" class="btn btn-sm btn-success">
                                    <i class="bi bi-check-lg"></i> Update
                                </button>
                                <a href="admin_orders.php?delete=<?= $row['id_pemesanan'] ?>" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Yakin ingin menghapus data ini?')">
                                    <i class="bi bi-trash"></i> Hapus
                                </a>
                            </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <footer>
        &copy; <?= date('Y') ?> Aplikasi Rental Kendaraan
    </footer>

</body>

</html>