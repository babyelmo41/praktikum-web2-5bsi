<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa oleh Aulia Izza Fahlevi - 2310020002</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700&family=Exo+2:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body {
            background: radial-gradient(circle at top, #1a093b, #0b0c22);
            color: #eaeaea;
            font-family: 'Exo 2', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }

        .card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(12px);
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 0 25px rgba(0, 255, 255, 0.1);
            width: 90%;
            max-width: 520px;
            animation: fadeInUp 1s ease both;
        }

        .card-header {
            background: linear-gradient(90deg, #7f00ff, #00ffe0);
            border-top-left-radius: 16px;
            border-top-right-radius: 16px;
            color: white;
            font-family: 'Orbitron', sans-serif;
            text-shadow: 0 0 12px rgba(138, 46, 255, 0.5);
        }

        .card-body {
            padding: 2rem 1.5rem;
        }

        /* Warna teks utama selaras dengan judul (ungu lembut futuristik) */
        .card-title,
        .card-text {
            color: #b8b5ff;
            font-weight: 500;
            letter-spacing: 0.4px;
        }

        /* Warna highlight tetap neon cyan */
        .card-text strong {
            color: #00f5ff;
            text-shadow: 0 0 6px rgba(0, 255, 255, 0.5);
        }

        .card-footer {
            background: rgba(255, 255, 255, 0.03);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #bbb;
            font-size: 0.9rem;
        }

        footer {
            margin-top: 20px;
            font-size: 0.9rem;
            color: #aaa;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(25px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>

    <div class="card text-center">
        <div class="card-header py-3">
            <h4 class="mb-0">Data Mahasiswa</h4>
        </div>
        <div class="card-body">
            <h5 class="card-title mb-3">Selamat Datang di Web Metode Row</h5>
            <p class="card-text fs-5">
                <?= 'Nama saya <strong>' . $row->nama_mhs . '</strong> dan NPM <strong>' . $row->npm . '</strong>'; ?>
            </p>
        </div>
        <div class="card-footer">
            &copy; <?= date('Y'); ?> Aulia Izza Fahlevi - 2310020002
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>