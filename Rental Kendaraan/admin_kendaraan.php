<?php
include 'koneksi.php';

// Tambah kendaraan
if (isset($_POST['tambah'])) {
    $jenis = $_POST['jenis_kendaraan'];
    $merk = $_POST['merk'];
    $tipe = $_POST['tipe'];
    $no_plat = $_POST['no_plat'];
    $harga = $_POST['harga'];
    $warna = $_POST['warna'];
    $status = $_POST['status'];

    $foto_name = $_FILES['foto']['name'];
    $foto_tmp = $_FILES['foto']['tmp_name'];
    $foto_path = "uploads/" . $foto_name;
    move_uploaded_file($foto_tmp, $foto_path);

    $query = "INSERT INTO kendaraan (jenis_kendaraan, merk, tipe, no_plat, harga, warna, status, foto) 
              VALUES ('$jenis', '$merk', '$tipe', '$no_plat', '$harga', '$warna', '$status', '$foto_name')";
    mysqli_query($conn, $query);
}

// Hapus kendaraan
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM kendaraan WHERE id_kendaraan = '$id'");
}

// Edit kendaraan
if (isset($_POST['edit'])) {
    $id = $_POST['id_kendaraan'];
    $jenis = $_POST['jenis_kendaraan'];
    $merk = $_POST['merk'];
    $tipe = $_POST['tipe'];
    $no_plat = $_POST['no_plat'];
    $harga = $_POST['harga'];
    $warna = $_POST['warna'];
    $status = $_POST['status'];

    $foto_query = "";
    if (!empty($_FILES['foto']['name'])) {
        $foto_name = $_FILES['foto']['name'];
        $foto_tmp = $_FILES['foto']['tmp_name'];
        move_uploaded_file($foto_tmp, "uploads/" . $foto_name);
        $foto_query = ", foto='$foto_name'";
    }

    $update = "UPDATE kendaraan SET 
                jenis_kendaraan='$jenis', 
                merk='$merk', 
                tipe='$tipe', 
                no_plat='$no_plat', 
                harga='$harga', 
                warna='$warna', 
                status='$status'
                $foto_query
                WHERE id_kendaraan='$id'";
    mysqli_query($conn, $update);
    echo "<script>window.location='admin_kendaraan.php';</script>";
}

// Ambil data kendaraan + fitur pencarian
$filter = "";
if (isset($_GET['cari']) && $_GET['cari'] != "") {
    $cari = $conn->real_escape_string($_GET['cari']);
    $filter = "WHERE jenis_kendaraan LIKE '%$cari%' OR merk LIKE '%$cari%' OR tipe LIKE '%$cari%' OR no_plat LIKE '%$cari%'";
}

$data = $conn->query("SELECT * FROM kendaraan $filter ORDER BY id_kendaraan DESC");
?>

<!DOCTYPE html>
<html>

<head>
    <title>Data Kendaraan</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <style>
        body {
            background: rgb(201, 202, 213);
            font-family: 'Segoe UI', sans-serif;
        }

        .container-full {
            max-width: 100%;
            padding: 30px 60px;
        }

        h2 {
            text-align: center;
            margin-bottom: 40px;
            color: #333;
        }

        .form-row {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 15px;
        }

        .form-row .form-control,
        .form-row select {
            flex: 1;
            min-width: 180px;
        }

        .btn-group-custom {
            margin-top: 10px;
        }

        table th,
        table td {
            vertical-align: middle !important;
            text-align: center;
            padding: 12px !important;
        }

        .table img {
            width: 160px;
            height: auto;
            object-fit: cover;
            border-radius: 8px;
        }

        .search-group {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
        }

        .search-group input {
            flex: 1;
        }

        .tambah-btn {
            margin-top: 10px;
        }

        .aksi-btn {
            display: flex;
            gap: 5px;
            justify-content: center;
        }

        @media (max-width: 768px) {
            .form-row {
                flex-direction: column;
            }

            .aksi-btn {
                flex-direction: column;
            }
        }

        @keyframes fadeInTop {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .container-full {
            animation: fadeInTop 0.8s ease-out;
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        body {
            background: linear-gradient(to right, rgb(209, 213, 222), rgb(214, 220, 226));
            font-family: 'Segoe UI', sans-serif;
        }

        .table tbody tr:hover {
            background-color: rgba(236, 230, 230, 0.62);
            transition: background-color 0.3s ease;
        }

        form input[type="text"],
        form input[type="number"],
        form input[type="file"],
        form select {
            background-color: #f0f4f8;
            /* Ubah warna sesuai selera */
            border: 1px solid #ccc;
            border-radius: 6px;
            padding: 8px;
            transition: 0.3s;
        }

        form input[type="text"]:focus,
        form input[type="number"]:focus,
        form input[type="file"]:focus,
        form select:focus {
            background-color: #e0ecff;
            /* warna saat aktif */
            border-color: #4a90e2;
        }

        .table {
            background-color: #f0f4f8 !important;
        }

        .table thead th {
            background-color: #dbe9f4 !important;
        }

        .table td {
            background-color: #f8fbff !important;
        }

        footer {
            text-align: center;
            padding: 15px;
            font-size: 14px;
            color: #666;
            margin-top: 50px;
        }
    </style>
</head>

<body>
    <div class="container-full bg-white rounded shadow-sm">
        <h2>Data Kendaraan</h2>

        <!-- Form Pencarian -->
        <form method="GET" class="search-group">
            <input type="text" name="cari" class="form-control" placeholder="Cari kendaraan..."
                value="<?= $_GET['cari'] ?? '' ?>">
            <button type="submit" class="btn btn-success">Cari</button>
            <a href="admin_kendaraan.php" class="btn btn-secondary">Reset</a>
        </form>

        <!-- Form Tambah Kendaraan -->
        <h3 class="mb-4 fw-bold text-primary text-center">Tambah Kendaraan</h3>
        <form method="POST" enctype="multipart/form-data" class="form-row border rounded p-4 bg-light">
            <select name="jenis_kendaraan" class="form-control" required>
                <option value="">🚗 Jenis Kendaraan</option>
                <option value="Roda 2">🛵 Roda 2</option>
                <option value="Roda 4">🚙 Roda 4</option>
            </select>
            <input type="text" name="merk" class="form-control" placeholder="🏷️ Merk" required>
            <input type="text" name="tipe" class="form-control" placeholder="⚙️ Tipe" required>
            <input type="text" name="no_plat" class="form-control" placeholder="🔢 No. Plat" required>
            <input type="number" name="harga" class="form-control" placeholder="💰 Harga Sewa" required>
            <input type="text" name="warna" class="form-control" placeholder="🎨 Warna" required>

            <!-- Ubah pilihan status menjadi select yang rapi -->
            <select name="status" class="form-control" required>
                <option value="">🔧 Status</option>
                <option value="tersedia">✅ Tersedia</option>
                <option value="tidak tersedia">❌ Tidak Tersedia</option>
            </select>

            <input type="file" name="foto" class="form-control" required>

            <div class="btn-group-custom">
                <button type="submit" name="tambah" class="btn btn-primary tambah-btn">Tambah Kendaraan</button>
            </div>
        </form>


        <!-- Tabel Kendaraan -->
        <!-- Tabel Kendaraan -->
        <div class="table-responsive mt-4">
            <table class="table table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Foto</th>
                        <th>Jenis</th>
                        <th>Merk</th>
                        <th>Tipe</th>
                        <th>No. Plat</th>
                        <th>Harga</th>
                        <th>Warna</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $data->fetch_assoc()) { ?>
                        <tr>
                            <td><img src="uploads/<?= $row['foto']; ?>" alt="Foto"></td>
                            <td><?= $row['jenis_kendaraan']; ?></td>
                            <td><?= $row['merk']; ?></td>
                            <td><?= $row['tipe']; ?></td>
                            <td><?= $row['no_plat']; ?></td>
                            <td>Rp<?= number_format($row['harga'], 0, ',', '.'); ?></td>
                            <td><?= $row['warna']; ?></td>
                            <td><?= $row['status']; ?></td>
                            <td>
                                <form method="POST" enctype="multipart/form-data" class="d-inline">
                                    <input type="hidden" name="id_kendaraan" value="<?= $row['id_kendaraan']; ?>">
                                    <input type="hidden" name="jenis_kendaraan" value="<?= $row['jenis_kendaraan']; ?>">
                                    <input type="hidden" name="merk" value="<?= $row['merk']; ?>">
                                    <input type="hidden" name="tipe" value="<?= $row['tipe']; ?>">
                                    <input type="hidden" name="no_plat" value="<?= $row['no_plat']; ?>">
                                    <input type="hidden" name="harga" value="<?= $row['harga']; ?>">
                                    <input type="hidden" name="warna" value="<?= $row['warna']; ?>">
                                    <input type="hidden" name="status" value="<?= $row['status']; ?>">
                                    <div class="aksi-btn">
                                        <input type="file" name="foto" class="form-control">
                                        <a href="edit_kendaraan.php?id=<?= $row['id_kendaraan']; ?>"
                                            class="btn btn-warning btn-sm">Edit</a>
                                        <a href="?hapus=<?= $row['id_kendaraan']; ?>" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Hapus kendaraan ini?')">Hapus</a>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <!-- Tombol Kembali -->
        <div class="text-center mt-4">
            <a href="admin_menu.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali ke Menu
            </a>
        </div>
    </div>
</body>
<footer>
    🚗 Sistem Informasi Penyewaan Kendaraan © <?= date("Y"); ?> • Dibuat oleh Anda
</footer>

</html>