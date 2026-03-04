<?php
session_start();
include 'koneksi.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = htmlspecialchars($_POST['username']);
    $password = htmlspecialchars($_POST['password']);

    $query = "SELECT * FROM admin WHERE username = '$username' AND password = '$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_array($result);

        if ($row['username'] === 'admin' && $row['password'] === 'halobos') {
            $_SESSION['username'] = $username;

            $id_admin = $row['id_admin'];
            $waktu = date('Y-m-d H:i:s');
            mysqli_query($conn, "INSERT INTO log_login (id_admin, waktu_login) VALUES ('$id_admin', '$waktu')");

            header("Location: admin_menu.php");
            exit();
        } else {
            $error = "Hanya akun admin yang diizinkan login.";
        }
    } else {
        $error = "Username atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Login | Rental Kendaraan</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color:rgb(237, 231, 231);
            font-family: 'Open Sans', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .middle-box {
            background-color: #fff;
            border-radius: 15px;
            padding: 50px;
            width: 480px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            text-align: center;
            animation: slideDown 0.5s ease;
        }
        .login-logo {
            width: 100%;
            border-radius: 10px;
            margin-bottom: 30px;
        }
        .form-control {
            width: 100%;
            padding: 15px 18px;
            margin-bottom: 20px;
            font-size: 18px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        .btn {
            width: 100%;
            padding: 15px;
            font-size: 20px;
            color: #fff;
            background-color: #1abc9c;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        .btn:hover {
            background-color: #16a085;
        }
        .footer-text {
            margin-top: 25px;
            font-size: 14px;
            color: #888;
        }
        .error-text {
            color: red;
            margin-bottom: 15px;
            font-size: 15px;
        }
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        @media (max-width: 520px) {
            .middle-box {
                width: 90%;
                padding: 30px;
            }
        }
    </style>
</head>
<body>
    <div class="middle-box">
        <img src="uploads/sewa-motor.jpg" alt="Logo" class="login-logo">

        <?php if ($error != ''): ?>
            <div class="error-text"><?= $error ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <input type="text" name="username" class="form-control" placeholder="Username" required>
            <input type="password" name="password" class="form-control" placeholder="Password" required>
            <button type="submit" class="btn">Login</button>
        </form>

        <div class="footer-text">Rental Kendaraan © 2025</div>
    </div>
</body>
</html>