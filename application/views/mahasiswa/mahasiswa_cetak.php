<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">

    <title>Cetak Daftar Mahasiswa oleh Aulia Izza Fahlevi - 2310020002</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Exo+2:wght@400;600&family=Orbitron:wght@600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Exo 2', sans-serif;
            margin: 30px;
            color: #111;
            background: #fff;
        }

        h1 {
            font-family: 'Orbitron', sans-serif;
            text-align: center;
            font-size: 24px;
            background: linear-gradient(90deg, #00c6ff, #8a2eff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 5px;
        }

        h3 {
            text-align: center;
            font-weight: 400;
            color: #333;
            margin-top: 0;
            font-size: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
            font-size: 13px;
        }

        th,
        td {
            border: 1px solid #aaa;
            padding: 8px 10px;
            text-align: center;
        }

        th {
            background: #f4f4f9;
            color: #111;
            text-transform: uppercase;
            font-weight: 600;
        }

        tr:nth-child(even) {
            background-color: #fafafa;
        }

        tr:hover {
            background-color: #eef6ff;
        }

        footer {
            margin-top: 30px;
            text-align: center;
            font-size: 11px;
            color: #666;
        }

        /* Header tambahan (tanggal dan judul kecil) */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 11px;
            color: #555;
            margin-bottom: 10px;
        }

        @media print {
            body {
                margin: 20px 35px;
                background: white;
                -webkit-print-color-adjust: exact !important;
            }

            header {
                color: #333;
            }

            footer {
                color: #666;
            }

            table th {
                background-color: #e9ecf6 !important;
                color: #000 !important;
            }
        }
    </style>
</head>

<body>

    <header>
        <span><?= date('d/m/y, H:i'); ?></span>
        <span>Cetak Daftar Mahasiswa oleh Aulia Izza Fahlevi - 2310020002</span>
    </header>

    <h1>Daftar Mahasiswa</h1>
    <h3>oleh Aulia Izza Fahlevi - 2310020002</h3>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NPM</th>
                <th>Nama Mahasiswa</th>
                <th>Nama Prodi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            if (!empty($mahasiswa)) {
                foreach ($mahasiswa as $row) { ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $row->npm; ?></td>
                        <td><?= $row->nama_mhs; ?></td>
                        <td><?= $row->nama_prodi; ?></td>
                    </tr>
            <?php }
            } else {
                echo "<tr><td colspan='4'>Belum ada data mahasiswa.</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <footer>
        © <?= date('Y'); ?> Aulia Izza Fahlevi - 2310020002. Dicetak otomatis oleh sistem.
    </footer>

    <script>
        window.onload = function() {
            window.print();
            setTimeout(() => window.close(), 1500);
        };
    </script>

</body>

</html>