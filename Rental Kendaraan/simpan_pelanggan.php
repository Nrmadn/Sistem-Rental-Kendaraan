<?php
include 'koneksi.php';

$nama   = $_POST['nama'];
$alamat = $_POST['alamat'];
$email  = $_POST['email'];
$no_hp  = $_POST['no_hp'];
$id_kendaraan = $_POST['id_kendaraan'] ?? ''; // Ambil dari input hidden di form pelanggan

// Simpan data pelanggan terlebih dahulu
$stmt = $conn->prepare("INSERT INTO pelanggan (nama, alamat, email, no_hp) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $nama, $alamat, $email, $no_hp);

if ($stmt->execute()) {
    $id_pelanggan = $stmt->insert_id;

    // Setelah data tersimpan, redirect ke FormRental dengan id_pelanggan dan id_kendaraan
    if (!empty($id_kendaraan)) {
        header("Location: FormRental.php?id_pelanggan=$id_pelanggan&id_kendaraan=$id_kendaraan");
    } else {
        header("Location: FormRental.php?id_pelanggan=$id_pelanggan");
    }
    exit;
} else {
    echo "Gagal menyimpan data pelanggan: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
