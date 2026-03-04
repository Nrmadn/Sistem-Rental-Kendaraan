<?php
include 'koneksi.php';

if (!isset($_GET['id'])) {
    echo "ID tidak ditemukan!";
    exit;
}

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM kendaraan WHERE id_kendaraan = '$id'");
if (mysqli_num_rows($result) == 0) {
    echo "Data kendaraan tidak ditemukan!";
    exit;
}
$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kendaraan</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(to right, #f0f2f5, #dbeafe);
            font-family: 'Segoe UI', sans-serif;
        }
        .container {
            margin-top: 60px;
            background-color: #fff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            animation: fadeInDown 0.8s ease-out;
        }
        @keyframes fadeInDown {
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
            margin-bottom: 30px;
            color: #333;
        }
        .form-label i {
            margin-right: 6px;
            color: #0d6efd;
        }
        .btn-primary i,
        .btn-secondary i {
            margin-right: 6px;
        }
        .radio-group {
            display: flex;
            gap: 20px;
            align-items: center;
        }
        .radio-group label {
            display: flex;
            align-items: center;
            gap: 6px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2><i class="bi bi-pencil-square"></i> Edit Kendaraan</h2>
    <form method="POST" enctype="multipart/form-data" action="proses_edit_kendaraan.php">
        <input type="hidden" name="id_kendaraan" value="<?= $data['id_kendaraan'] ?>">

        <div class="mb-3">
            <label class="form-label"><i class="bi bi-truck-front"></i>Jenis Kendaraan</label>
            <select name="jenis_kendaraan" class="form-select" required>
                <option value="Roda 2" <?= ($data['jenis_kendaraan'] == 'Roda 2') ? 'selected' : '' ?>>🛵 Roda 2</option>
                <option value="Roda 4" <?= ($data['jenis_kendaraan'] == 'Roda 4') ? 'selected' : '' ?>>🚙 Roda 4</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label"><i class="bi bi-tags"></i> Merk</label>
            <input type="text" name="merk" class="form-control" value="<?= $data['merk'] ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label"><i class="bi bi-gear"></i> Tipe</label>
            <input type="text" name="tipe" class="form-control" value="<?= $data['tipe'] ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label"><i class="bi bi-123"></i> Nomor Plat</label>
            <input type="text" name="no_plat" class="form-control" value="<?= $data['no_plat'] ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label"><i class="bi bi-cash-coin"></i> Harga Sewa</label>
            <input type="number" name="harga" class="form-control" value="<?= $data['harga'] ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label"><i class="bi bi-palette"></i> Warna</label>
            <input type="text" name="warna" class="form-control" value="<?= $data['warna'] ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label"><i class="bi bi-check-circle"></i> Status</label>
            <div class="radio-group">
                <label>
                    <input type="radio" name="status" value="tersedia" <?= $data['status'] == 'tersedia' ? 'checked' : '' ?>>
                    ✅ Tersedia
                </label>
                <label>
                    <input type="radio" name="status" value="tidak tersedia" <?= $data['status'] == 'tidak tersedia' ? 'checked' : '' ?>>
                    ❌ Tidak Tersedia
                </label>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label"><i class="bi bi-image"></i> Foto Baru (Opsional)</label>
            <input type="file" name="foto" class="form-control">
            <div class="mt-1 text-muted">Foto saat ini: <strong><?= $data['foto'] ?></strong></div>
        </div>

        <div class="d-flex justify-content-between">
            <button type="submit" name="simpan" class="btn btn-primary">
                <i class="bi bi-save"></i> Simpan Perubahan
            </button>
            <a href="admin_kendaraan.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </form>
</div>

</body>
</html>
