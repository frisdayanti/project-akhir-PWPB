<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Semua Kategori</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f8f2;
            margin: 0;
            padding: 20px;
        }

        h2 {
            margin-bottom: 20px;
            color: #145d32;
        }

        .kategori-wrapper {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 16px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            transition: 0.2s;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 16px rgba(0,0,0,0.08);
        }

        .card h3 {
            margin-top: 0;
            color: #145d32;
        }

        a.back-btn {
            display: inline-block;
            margin-bottom: 20px;
            padding: 10px 20px;
            background: #1f8f4a;
            color: white;
            border-radius: 8px;
            text-decoration: none;
        }
    </style>
</head>
<body>

<a class="back-btn" href="index.php">⬅ Kembali</a>

<h2>Semua Kategori Pelajaran</h2>

<div class="kategori-wrapper">

    <div class="card">
        <h3>Matematika</h3>
        <p>Aljabar, Geometri, Statistika, Kalkulus, dan lainnya.</p>
    </div>

    <div class="card">
        <h3>TIK & Coding</h3>
        <p>HTML, CSS, PHP, Python, JavaScript, dan lainnya.</p>
    </div>

    <div class="card">
        <h3>Seni & Kreatif</h3>
        <p>Seni rupa, ilustrasi, desain digital, editing, dan lainnya.</p>
    </div>

    <div class="card">
        <h3>IPA</h3>
        <p>Fisika, Kimia, Biologi, eksperimen dan penjelasannya.</p>
    </div>

    <div class="card">
        <h3>IPS</h3>
        <p>Sejarah, ekonomi, sosiologi, geografi, dan lainnya.</p>
    </div>

    <div class="card">
        <h3>Bahasa Indonesia</h3>
        <p>Analisis teks, puisi, cerpen, dan materi lain.</p>
    </div>

    <div class="card">
        <h3>Bahasa Inggris</h3>
        <p>Grammar, Speaking, Listening, dan latihan soal.</p>
    </div>

    <div class="card">
        <h3>PKN</h3>
        <p>Kewarganegaraan, hukum, demokrasi, proyek dan lainnya.</p>
    </div>

</div>

</body>
</html>
