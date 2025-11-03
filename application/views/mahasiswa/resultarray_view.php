<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa oleh Aulia Izza Fahlevi - 2310020002</title>

    <!-- Bootstrap 5 CDN -->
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
            flex-direction: column;
            justify-content: center;
        }

        h1 {
            font-family: 'Orbitron', sans-serif;
            background: linear-gradient(90deg, #00eaff, #8a2eff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 0 12px rgba(138, 46, 255, 0.4);
            font-weight: 700;
        }

        .card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(12px);
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 0 25px rgba(0, 255, 255, 0.1);
            width: 90%;
            max-width: 720px;
            margin: 0 auto;
            animation: fadeInUp 1s ease both;
        }

        .table {
            color: #f1f1f1;
            margin-bottom: 0;
        }

        .table thead {
            background: linear-gradient(90deg, #7f00ff, #00ffe0);
            color: #fff;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(0, 255, 255, 0.1);
            transition: 0.3s ease-in-out;
        }

        .table td,
        .table th {
            border-color: rgba(255, 255, 255, 0.08);
        }

        footer {
            margin-top: 25px;
            text-align: center;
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

    <div class="container py-5 fade-in">
        <div class="text-center mb-4">
            <h1>Data Mahasiswa</h1>
            <h5 class="text-light">oleh Aulia Izza Fahlevi - 2310020002</h5>
        </div>

        <div class="card shadow-lg">
            <div class="card-body">
                <table class="table table-bordered table-hover align-middle text-center">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NPM</th>
                            <th>Nama Mahasiswa</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        if (!empty($mahasiswa)) {
                            foreach ($mahasiswa as $row) { ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= $row['npm']; ?></td>
                                    <td><?= $row['nama_mhs']; ?></td>
                                </tr>
                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='3' class='text-center text-muted'>Tidak ada data mahasiswa.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <footer>© <?= date('Y'); ?> Aulia Izza Fahlevi - 2310020002</footer>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>