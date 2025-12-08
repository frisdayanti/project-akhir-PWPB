<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tips & Trik</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef8ef;
            margin: 0;
            padding: 20px;
        }

        h2 {
            color: #0a6638;
            margin-bottom: 5px;
        }

        p.sub {
            margin-top: 0;
            color: #444;
        }

        .tips-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .card {
            background: #fff;
            padding: 20px;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.07);
            text-align: left;
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 18px rgba(0,0,0,0.15);
        }

        .card h3 {
            margin: 0;
            color: #0b5e40;
        }

        .btn-area {
            margin-top: 25px;
            display: flex;
            gap: 15px;
        }

        .btn {
            padding: 10px 18px;
            background: #0b7a4e;
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
        }

        .btn.back {
            background: #0b5e40;
        }

        .icon {
            width: 45px;
            height: 45px;
            display: block;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<h2>Tips & Trik</h2>
<p class="sub">Strategi belajar singkat untuk hasil maksimal.</p>

<div class="tips-container">

    <div class="card">
        <img src="https://cdn-icons-png.flaticon.com/512/892/892781.png" class="icon">
        <h3>Pomodoro</h3>
        <p>Fokus 25 menit + istirahat 5 menit untuk hasil efisien.</p>
    </div>

    <div class="card">
        <img src="https://cdn-icons-png.flaticon.com/512/4727/4727249.png" class="icon">
        <h3>Mindmap</h3>
        <p>Menghubungkan ide secara visual agar lebih mudah diingat.</p>
    </div>

    <div class="card">
        <img src="https://cdn-icons-png.flaticon.com/512/3176/3176362.png" class="icon">
        <h3>Aktif Mengajar</h3>
        <p>Ajarkan materi ke teman untuk membuatnya lebih melekat.</p>
    </div>

</div>

<div class="btn-area">
   
    <a href="index.php" class="btn back">← Kembali</a>
</div>

</body>
</html>
