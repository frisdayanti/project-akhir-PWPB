<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0faf4;
            margin: 0;
            padding: 30px;
        }

        h1 {
            color: #155d38;
            margin-bottom: 5px;
        }

        p.sub {
            color: #333;
            margin-bottom: 30px;
        }

        .contact-wrapper {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 16px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
            transition: 0.25s;
            animation: fadeIn 0.5s ease-in-out;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 18px rgba(0, 0, 0, 0.10);
        }

        .icon {
            width: 70px;
            margin-bottom: 10px;
        }

        .back-btn {
            margin-top: 25px;
        }

        .back-btn a {
            text-decoration: none;
            padding: 10px 16px;
            background: #0e7396;
            color: white;
            border-radius: 8px;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body>

    <h1>Hubungi Kami</h1>
    <p class="sub">Silakan hubungi kami melalui kontak berikut.</p>

    <div class="contact-wrapper">

        <div class="card">
            <img src="https://cdn-icons-png.flaticon.com/512/732/732200.png" class="icon">
            <h3>Email</h3>
            <p>Kirim pesan kapan saja ke email resmi kami.</p>
            <b>support@example.com</b>
        </div>

        <div class="card">
            <img src="https://cdn-icons-png.flaticon.com/512/724/724664.png" class="icon">
            <h3>WhatsApp</h3>
            <p>Fast response untuk bantuan cepat.</p>
            <b>+62 812 3456 7890</b>
        </div>

        <div class="card">
            <img src="https://cdn-icons-png.flaticon.com/512/597/597177.png" class="icon">
            <h3>Instagram</h3>
            <p>Ikuti update & informasi terbaru.</p>
            <b>@example_official</b>
        </div>

        <div class="card">
            <img src="https://cdn-icons-png.flaticon.com/512/535/535137.png" class="icon">
            <h3>Alamat</h3>
            <p>Kunjungi kantor kami pada jam kerja.</p>
            <b>Jl. Mawar No. 10, Indonesia</b>
        </div>

    </div>

    <div class="back-btn">
        <a href="index.php">← Kembali</a>
    </div>

</body>
</html>
