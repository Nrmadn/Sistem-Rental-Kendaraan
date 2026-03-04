<?php
include 'koneksi.php';

$id_kendaraan = intval($_POST['id_kendaraan']);
$id_pelanggan = intval($_POST['id_pelanggan']);
$tgl_sewa = $_POST['tgl_sewa'];
$tgl_selesai = $_POST['tgl_selesai'];

// Validasi tanggal
if (empty($tgl_sewa) || empty($tgl_selesai) || strtotime($tgl_selesai) < strtotime($tgl_sewa)) {
    die("Tanggal sewa atau tanggal selesai tidak valid.");
}

// Cek status kendaraan
$cek = $conn->prepare("SELECT status FROM kendaraan WHERE id_kendaraan = ?");
$cek->bind_param("i", $id_kendaraan);
$cek->execute();
$res = $cek->get_result();

if ($res && $res->num_rows > 0) {
    $data_kendaraan = $res->fetch_assoc();

    if ($data_kendaraan['status'] === 'tersedia') {
        // Simpan pemesanan
        $insert = $conn->prepare("INSERT INTO pemesanan (id_kendaraan, id_pelanggan, tgl_sewa, tgl_selesai, status) VALUES (?, ?, ?, ?, 'dipesan')");
        $insert->bind_param("iiss", $id_kendaraan, $id_pelanggan, $tgl_sewa, $tgl_selesai);

        if ($insert->execute()) {
            $id_pemesanan = $insert->insert_id;

            // Update status kendaraan
            $update_status = $conn->prepare("UPDATE kendaraan SET status = 'tidak tersedia' WHERE id_kendaraan = ?");
            $update_status->bind_param("i", $id_kendaraan);
            $update_status->execute();

            // Arahkan ke halaman struk
            header("Location: struk.php?id_pemesanan=$id_pemesanan");
            exit;
        } else {
            echo "❌ Gagal menyimpan pemesanan: " . $insert->error;
        }
    } else {
        echo "⚠ Kendaraan tidak tersedia untuk disewa.";
    }
} else {
    echo "❌ Data kendaraan tidak ditemukan.";
}
?>