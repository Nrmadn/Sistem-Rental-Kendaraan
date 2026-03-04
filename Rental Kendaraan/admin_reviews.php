<?php
include 'koneksi.php';
$review = mysqli_query($conn, "
    SELECT r.*, p.id_pelanggan 
    FROM review r 
    JOIN pemesanan p ON r.id_pemesanan = p.id_pemesanan 
    ORDER BY tanggal DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Review & Rating</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #e0f7fa, #fef9f9);
            font-family: 'Segoe UI', sans-serif;
        }

        .container {
            margin-top: 60px;
            padding: 30px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 0 18px rgba(0,0,0,0.1);
            animation: slideDown 0.8s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        .table thead {
            background-color: #006d77;
            color: white;
        }

        .table td, .table th {
            vertical-align: middle;
            text-align: center;
        }

        .badge-rating {
            font-size: 1rem;
            padding: 8px 12px;
            border-radius: 8px;
        }

        .star {
            color: #f7b801;
            font-size: 1.2rem;
        }

        .review-icon {
            font-size: 1.5rem;
            color: #3b82f6;
        }

        .btn-back {
            margin-top: 25px;
            display: inline-block;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="text-center mb-4">
        <i class="bi bi-chat-left-quote-fill review-icon"></i>
        <h2>Data Review dan Rating Pelanggan</h2>
    </div>

    <table class="table table-bordered table-striped table-hover">
        <thead>
            <tr>
                <th>ID Review</th>
                <th>ID Pemesanan</th>
                <th>ID Pelanggan</th>
                <th>Rating</th>
                <th>Review</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($review)) : ?>
                <tr>
                    <td><?= $row['id_review'] ?></td>
                    <td><?= $row['id_pemesanan'] ?></td>
                    <td><?= $row['id_pelanggan'] ?></td>
                    <td>
                        <span class="badge bg-warning text-dark badge-rating">
                            <?= str_repeat('<i class="bi bi-star-fill star"></i>', $row['rating']) ?>
                        </span>
                    </td>
                    <td><?= htmlspecialchars($row['review']) ?></td>
                    <td><?= date('d-m-Y H:i', strtotime($row['tanggal'])) ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <div class="text-end">
        <a href="admin_menu.php" class="btn btn-secondary btn-back">
            <i class="bi bi-arrow-left-circle"></i> Kembali ke Menu
        </a>
    </div>
</div>

</body>
</html>
