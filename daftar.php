<?php
// daftar.php
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun</title>

    <!-- CSS langsung di dalam file -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #e9f8ef; /* hijau soft */
            margin: 0;
            padding: 0;
        }

        .form-container {
            width: 350px;
            margin: 80px auto;
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        }

        h2 {
            text-align: center;
            margin-bottom: 15px;
            color: #4aa564;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #b6e2c1;
            background: #f4faf5;
            font-size: 14px;
        }

        .btn-submit {
            width: 100%;
            padding: 12px;
            background: #5dbb76;
            border: none;
            color: white;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            font-size: 15px;
        }

        .btn-submit:hover {
            background: #4aa564;
        }

        .to-login {
            text-align: center;
            margin-top: 10px;
            font-size: 14px;
        }

        .to-login a {
            color: #4aa564;
            font-weight: bold;
            text-decoration: none;
        }

        .to-login a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

<div class="form-container">
    <h2>Buat Akun Baru</h2>

    <form action="proses_daftar.php" method="POST">
        <input type="text" name="nama" placeholder="Nama lengkap" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>

        <button type="submit" class="btn-submit">Daftar</button>

        <p class="to-login">
            Sudah punya akun? <a href="login.php">Masuk sekarang</a>
        </p>
    </form>
</div>

</body>
</html>
