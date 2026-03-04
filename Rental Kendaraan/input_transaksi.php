<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $id_pemesanan = $_POST['id_pemesanan'];
    $tgl_transaksi = date('Y-m-d'); // otomatis hari ini
    $total_bayar = str_replace('.', '', $_POST['total_bayar']); // hilangkan titik
    $metode = $_POST['metode_pembayaran'];

    $query = "INSERT INTO transaksi (id_pemesanan, tgl_transaksi, total_bayar, metode_pembayaran, status_pembayaran)
              VALUES ('$id_pemesanan', '$tgl_transaksi', '$total_bayar', '$metode', 'selesai')";

    if (mysqli_query($conn, $query)) {
        $id_transaksi = mysqli_insert_id($conn);
        header("Location: struk_transaksi.php?id=$id_transaksi");
        exit;
    } else {
        echo "<script>alert('Gagal menyimpan transaksi');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Input Pembayaran</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #e0f7fa, #fce4ec);
            font-family: 'Segoe UI', sans-serif;
        }

        .form-container {
            max-width: 600px;
            margin: 60px auto;
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 0 18px rgba(0, 0, 0, 0.1);
            animation: slideFadeIn 1s ease-out;
        }

        .form-header {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }

        .form-header i {
            font-size: 50px;
            color: #28a745;
        }

        @keyframes slideFadeIn {
            from {
                transform: translateY(-40px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
    </style>
</head>

<body>

<div class="form-container">
    <div class="form-header">
        <i class="bi bi-cash-coin"></i>
        <h2>Form Pembayaran</h2>
    </div>

    <form method="POST" action="">
        <div class="mb-3">
            <label for="id_pemesanan" class="form-label">ID Pemesanan</label>
            <select name="id_pemesanan" class="form-select" required onchange="this.form.submit()">
                <option value="">-- Pilih ID Pemesanan --</option>
                <?php
                $pemesanan = mysqli_query($conn, "SELECT id_pemesanan FROM pemesanan");
                while ($row = mysqli_fetch_assoc($pemesanan)) {
                    $selected = (isset($_POST['id_pemesanan']) && $_POST['id_pemesanan'] == $row['id_pemesanan']) ? 'selected' : '';
                    echo "<option value='{$row['id_pemesanan']}' $selected>{$row['id_pemesanan']}</option>";
                }
                ?>
            </select>
        </div>

        <?php
        $total_bayar = '';
        if (isset($_POST['id_pemesanan']) && $_POST['id_pemesanan'] != '') {
            $id_pemesanan = $_POST['id_pemesanan'];
            $q = mysqli_query($conn, "SELECT p.tgl_sewa, p.tgl_selesai, k.harga
                                      FROM pemesanan p 
                                      JOIN kendaraan k ON p.id_kendaraan = k.id_kendaraan
                                      WHERE p.id_pemesanan = '$id_pemesanan'");
            $data = mysqli_fetch_assoc($q);
            if ($data) {
                $start = new DateTime($data['tgl_sewa']);
                $end = new DateTime($data['tgl_selesai']);
                $days = max($start->diff($end)->days, 1);
                $total_bayar = $days * $data['harga'];
            }
        }
        ?>

        <div class="mb-3">
            <label for="tgl_transaksi" class="form-label">Tanggal Transaksi</label>
            <input type="date" name="tgl_transaksi" class="form-control" value="<?= date('Y-m-d') ?>" readonly>
        </div>

        <div class="mb-3">
            <label for="total_bayar" class="form-label">Total Bayar</label>
            <input type="text" name="total_bayar" class="form-control"
                   value="<?= $total_bayar ? number_format($total_bayar, 0, ',', '.') : '' ?>" readonly required>
        </div>

        <div class="mb-3">
            <label for="metode_pembayaran" class="form-label">Metode Pembayaran</label>
            <select name="metode_pembayaran" class="form-select" required>
                <option value="">-- Pilih Metode --</option>
                <option value="tunai" <?= isset($_POST['metode_pembayaran']) && $_POST['metode_pembayaran'] == 'tunai' ? 'selected' : '' ?>>Tunai</option>
                <option value="transfer" <?= isset($_POST['metode_pembayaran']) && $_POST['metode_pembayaran'] == 'transfer' ? 'selected' : '' ?>>Transfer</option>
            </select>
        </div>

        <div class="d-flex justify-content-between">
            <button type="submit" name="simpan" class="btn btn-success"><i class="bi bi-save"></i> Simpan</button>
            <button type="reset" class="btn btn-warning"><i class="bi bi-arrow-repeat"></i> Reset</button>
            <a href="admin_menu.php" class="btn btn-secondary"><i class="bi bi-box-arrow-left"></i> Batal</a>
        </div>
    </form>
</div>

</body>
</html>
