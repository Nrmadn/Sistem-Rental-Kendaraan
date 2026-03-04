<?php
include 'koneksi.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Pelanggan</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body {
            background-color: rgb(249, 247, 239);
            font-family: 'Segoe UI', sans-serif;
        }

        .container {
            margin-top: 50px;
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            padding: 30px;
            animation: slideDown 0.8s ease-out;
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
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        h2 .icon {
            width: 40px;
            margin-right: 10px;
            vertical-align: middle;
        }

        .table thead {
            background-color: #444;
            color: white;
        }

        .btn-update {
            background-color: #17a2b8;
            color: white;
        }

        .btn-update:hover {
            background-color: #138496;
        }

        .btn-delete {
            background-color: #dc3545;
            color: white;
        }

        .btn-delete:hover {
            background-color: #c82333;
        }

        .btn-back {
            margin-top: 20px;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            color: #888;
            font-size: 1.4rem;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>
        <img src="https://cdn-icons-png.flaticon.com/512/1077/1077012.png" class="icon">
        Data Pelanggan
    </h2>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Telepon</th>
                <th>Email</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT * FROM pelanggan";
            $result = mysqli_query($conn, $query);
            while ($row = mysqli_fetch_array($result)) { ?>
                <form method="POST" action="">
                    <tr>
                        <td><?= $row['id_pelanggan']; ?></td>
                        <td><input type="text" name="nama" class="form-control" value="<?= $row['nama']; ?>" required></td>
                        <td><input type="text" name="alamat" class="form-control" value="<?= $row['alamat']; ?>" required></td>
                        <td><input type="text" name="no_hp" class="form-control" value="<?= $row['no_hp']; ?>" required></td>
                        <td><input type="email" name="email" class="form-control" value="<?= $row['email']; ?>" required></td>
                        <td>
                            <input type="hidden" name="id_pelanggan" value="<?= $row['id_pelanggan']; ?>">
                            <button type="submit" name="update" class="btn btn-sm btn-update mb-1">
                                <i class="bi bi-arrow-repeat"></i> Update
                            </button>
                            <a href="?delete=<?= $row['id_pelanggan']; ?>" onclick="return confirm('Hapus data pelanggan ini?')" class="btn btn-sm btn-delete">
                                <i class="bi bi-trash"></i> Hapus
                            </a>
                        </td>
                    </tr>
                </form>
            <?php } ?>
        </tbody>
    </table>

    <!-- Tombol Kembali ke Menu -->
    <a href="admin_menu.php" class="btn btn-secondary btn-back">
        <i class="bi bi-arrow-left-circle"></i> Kembali ke Menu
    </a>
</div>

<div class="footer">
    &copy; <?= date('Y') ?> Aplikasi Rental Kendaraan
</div>

<?php
// Proses update
if (isset($_POST['update'])) {
    $id = $_POST['id_pelanggan'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $telepon = $_POST['no_hp'];
    $email = $_POST['email'];

    $update = mysqli_query($conn, "UPDATE pelanggan SET 
        nama='$nama', 
        alamat='$alamat', 
        no_hp='$telepon', 
        email='$email' 
        WHERE id_pelanggan='$id'");

    if ($update) {
        echo "<script>alert('Data berhasil diupdate!'); window.location='admin_pelanggan.php';</script>";
    } else {
        echo "<script>alert('Gagal mengupdate data!');</script>";
    }
}

// Proses delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $delete = mysqli_query($conn, "DELETE FROM pelanggan WHERE id_pelanggan='$id'");

    if ($delete) {
        echo "<script>alert('Data berhasil dihapus!'); window.location='admin_pelanggan.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data!');</script>";
    }
}
?>
</body>
</html>
