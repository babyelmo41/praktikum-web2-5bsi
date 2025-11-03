<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Data Mahasiswa oleh Aulia Izza Fahlevi - 2310020002</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700&family=Exo+2:wght@400;600&display=swap" rel="stylesheet" />
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

    <style>
        body {
            position: relative;
            overflow: hidden;
            color: #eaeaea;
            font-family: "Exo 2", sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: radial-gradient(circle at top, #07041a, #090921);
        }

        /* Aurora */
        body::before {
            content: "";
            position: fixed;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: conic-gradient(from 180deg at 50% 50%,
                    rgba(0, 255, 255, 0.15),
                    rgba(138, 46, 255, 0.3),
                    rgba(0, 255, 255, 0.15),
                    rgba(0, 255, 255, 0.05));
            filter: blur(160px);
            animation: rotateAurora 40s linear infinite;
            z-index: -5;
        }

        @keyframes rotateAurora {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        /* Bintang */
        .stars,
        .stars2,
        .stars3 {
            position: fixed;
            top: 0;
            left: 0;
            width: 300%;
            height: 300%;
            background-repeat: repeat;
            z-index: -6;
            pointer-events: none;
        }

        .stars {
            background-image:
                radial-gradient(2px 2px at 40px 60px, rgba(255, 255, 255, 1), transparent),
                radial-gradient(1.5px 1.5px at 300px 200px, rgba(0, 255, 255, 0.9), transparent),
                radial-gradient(2.5px 2.5px at 600px 500px, rgba(138, 46, 255, 0.9), transparent);
            animation: moveStars 240s linear infinite;
        }

        .stars2 {
            background-image:
                radial-gradient(1px 1px at 150px 400px, rgba(255, 255, 255, 0.9), transparent),
                radial-gradient(2px 2px at 400px 300px, rgba(0, 255, 255, 0.8), transparent),
                radial-gradient(1.5px 1.5px at 900px 700px, rgba(138, 46, 255, 0.8), transparent);
            animation: moveStars 300s linear infinite reverse;
        }

        .stars3 {
            background-image:
                radial-gradient(2px 2px at 250px 800px, rgba(255, 255, 255, 1), transparent),
                radial-gradient(1.8px 1.8px at 700px 200px, rgba(0, 255, 255, 0.8), transparent),
                radial-gradient(2.5px 2.5px at 1100px 400px, rgba(138, 46, 255, 0.9), transparent);
            animation: moveStars 350s linear infinite;
        }

        @keyframes moveStars {
            from {
                transform: translateY(0);
            }

            to {
                transform: translateY(-1000px);
            }
        }

        /* Twinkle */
        .twinkle,
        .twinkle2 {
            position: fixed;
            top: 0;
            left: 0;
            width: 200%;
            height: 200%;
            background-repeat: repeat;
            z-index: -4;
            mix-blend-mode: screen;
        }

        .twinkle {
            background-image:
                radial-gradient(2px 2px at 100px 200px, rgba(255, 255, 255, 0.9), transparent),
                radial-gradient(2px 2px at 500px 600px, rgba(0, 255, 255, 0.9), transparent),
                radial-gradient(3px 3px at 900px 400px, rgba(138, 46, 255, 0.9), transparent);
            animation: twinkleAnim 2.5s infinite ease-in-out alternate;
        }

        @keyframes twinkleAnim {
            0% {
                opacity: 0.3;
                transform: scale(1);
            }

            50% {
                opacity: 1;
                transform: scale(1.3);
            }

            100% {
                opacity: 0.4;
                transform: scale(1);
            }
        }

        /* Meteor */
        .meteor {
            position: fixed;
            top: -10%;
            left: -10%;
            width: 2px;
            height: 100px;
            background: linear-gradient(180deg, rgba(255, 255, 255, 1), transparent);
            border-radius: 50%;
            opacity: 0;
            z-index: -3;
            animation: shoot 15s linear infinite;
        }

        .meteor:nth-child(1) {
            animation-delay: 0s;
            left: 25%;
        }

        .meteor:nth-child(2) {
            animation-delay: 6s;
            left: 70%;
        }

        .meteor:nth-child(3) {
            animation-delay: 10s;
            left: 45%;
        }

        @keyframes shoot {
            0% {
                opacity: 0;
                transform: translate(0, 0) rotate(45deg);
            }

            10% {
                opacity: 1;
                transform: translate(200px, 200px) rotate(45deg);
            }

            30% {
                opacity: 0;
                transform: translate(400px, 400px) rotate(45deg);
            }

            100% {
                opacity: 0;
                transform: translate(0, 0) rotate(45deg);
            }
        }

        /* Efek getar */
        .shake-row {
            animation: shakeRow 0.6s ease-in-out;
        }

        @keyframes shakeRow {

            0%,
            100% {
                transform: translateX(0);
            }

            20%,
            60% {
                transform: translateX(-8px);
            }

            40%,
            80% {
                transform: translateX(8px);
            }
        }

        /* Fade out row */
        .fade-out-row {
            animation: fadeOutRow 0.8s ease forwards;
        }

        @keyframes fadeOutRow {
            from {
                opacity: 1;
                transform: scale(1);
            }

            to {
                opacity: 0;
                transform: scale(0.95);
            }
        }

        /* Konten */
        h1 {
            font-family: "Orbitron", sans-serif;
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
        }

        .table-hover tbody tr:hover {
            background: rgba(0, 255, 255, 0.1);
            transition: 0.3s;
        }

        .btn {
            border: none;
            font-weight: 500;
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        .btn-success {
            background: linear-gradient(90deg, #00f5ff, #0078ff);
            color: #0f0f0f;
            box-shadow: 0 0 12px rgba(0, 255, 255, 0.4);
        }

        .btn-success:hover,
        .btn-warning:hover,
        .btn-danger:hover {
            box-shadow: 0 0 25px rgba(0, 255, 255, 0.9);
            transform: translateY(-2px);
            filter: brightness(1.1);
        }

        .btn-warning {
            background: linear-gradient(90deg, #ffb300, #ff6f00);
            color: #fff;
        }

        .btn-danger {
            background: linear-gradient(90deg, #ff0077, #ff4da6);
            color: #fff;
        }

        footer {
            margin-top: 25px;
            text-align: center;
            font-size: 0.9rem;
            color: #aaa;
        }

        .fade-in {
            animation: fadeInUp 1s ease both;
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

        .btn-secondary {
            background: linear-gradient(90deg, #00f6ff, #0080ff);
            border: none;
            color: #0f0f0f;
            border-radius: 10px;
            font-family: 'Exo 2', sans-serif;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 0 12px rgba(0, 255, 255, 0.6);
        }

        .btn-secondary:hover {
            box-shadow: 0 0 25px rgba(0, 255, 255, 0.8);
            transform: translateY(-2px);
        }

        .btn-primary,
        .btn-secondary {
            font-family: 'Exo 2', sans-serif;
            /* <— ini kunci utamanya */
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        /* Pastikan semua tombol pakai font futuristik yang sama */
        .btn {
            font-family: 'Exo 2', sans-serif !important;
            font-weight: 600 !important;
            letter-spacing: 0.3px;
        }

        /* Samakan ukuran dan efek hover antar tombol */
        .btn-success,
        .btn-secondary {
            font-size: 0.95rem;
            padding: 10px 22px;
        }

        .text-center.my-5 {
            margin-top: 55px !important;
            /* Masih agak lega di atas */
            margin-bottom: 15px !important;
            /* Lebih rapat ke tabel */
            animation: fadeInButtons 1.3s ease both;
        }

        @keyframes fadeInButtons {
            from {
                opacity: 0;
                transform: translateY(-15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .d-inline-flex .btn {
            font-size: 0.95rem;
            padding: 10px 24px;
            border-radius: 10px;
        }

        .d-inline-flex .btn-success {
            background: linear-gradient(90deg, #00f5ff, #0078ff);
        }

        .d-inline-flex .btn-secondary {
            background: linear-gradient(90deg, #0078ff, #00f5ff);
        }
    </style>
</head>

<body>
    <div class="stars"></div>
    <div class="stars2"></div>
    <div class="stars3"></div>
    <div class="twinkle"></div>
    <div class="meteor"></div>
    <div class="meteor"></div>
    <div class="meteor"></div>

    <div class="container my-5 fade-in">
        <div class="text-center mb-4">
            <h1>Data Mahasiswa</h1>
            <h5 class="text-light">oleh Aulia Izza Fahlevi - 2310020002</h5>
        </div>

        <div class="text-center my-5">
            <div class="d-inline-flex gap-3">
                <a href="<?= site_url('mahasiswa/tambah'); ?>" class="btn btn-success px-4 py-2">
                    ✚ Tambah Mahasiswa
                </a>
                <a href="<?= site_url('mahasiswa/cetak'); ?>" target="_blank" class="btn btn-secondary px-4 py-2">
                    🖨️ Cetak Data
                </a>
                <a href="<?= site_url('mahasiswa/export_pdf'); ?>" class="btn btn-secondary px-3 py-2" target="_blank">
                    📄 Export PDF
                </a>
            </div>
        </div>

        <div class="card shadow-lg p-3 fade-in">
            <div class="card-body">
                <table class="table table-bordered table-hover text-center align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NPM</th>
                            <th>Nama Mahasiswa</th>
                            <th>Nama Prodi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        if (!empty($mahasiswa)) {
                            foreach ($mahasiswa as $row) { ?>
                                <tr id="row-<?= $row->id_mahasiswa; ?>">
                                    <td><?= $no++; ?></td>
                                    <td><?= $row->npm; ?></td>
                                    <td><?= $row->nama_mhs; ?></td>
                                    <td><?= $row->nama_prodi; ?></td>
                                    <td>
                                        <a href="<?= site_url('mahasiswa/edit/' . $row->id_mahasiswa); ?>" class="btn btn-warning btn-sm">Edit</a>
                                        <a href="#" onclick="confirmDelete('<?= site_url('mahasiswa/hapus/' . $row->id_mahasiswa); ?>','row-<?= $row->id_mahasiswa; ?>')" class="btn btn-danger btn-sm">Hapus</a>
                                    </td>
                                </tr>
                        <?php }
                        } else {
                            echo "<tr><td colspan='4' class='text-center text-muted'>Tidak ada data mahasiswa.</td></tr>";
                        } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <footer>© <?= date('Y'); ?> Aulia Izza Fahlevi. All Rights Reserved.</footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function exportPDF() {
            window.open("<?= site_url('mahasiswa/cetak'); ?>", "_blank");
        }

        async function confirmDelete(url, rowId) {
            const result = await Swal.fire({
                title: 'Yakin ingin menghapus data ini?',
                text: 'Data mahasiswa akan dihapus secara permanen!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                background: '#150b2e',
                color: '#eaeaea',
                confirmButtonColor: '#00eaff',
                cancelButtonColor: '#ff0077',
                backdrop: `rgba(10,10,30,0.6)`,
                customClass: {
                    popup: 'rounded-4 shadow-lg border border-info-subtle'
                },
                showClass: {
                    popup: 'animate__animated animate__fadeInUp animate__faster'
                },
                hideClass: {
                    popup: 'animate__animated animate__fadeOutDown animate__faster'
                }
            });

            if (result.isConfirmed) {
                const row = document.getElementById(rowId);
                if (row) {
                    row.classList.add('shake-row');
                    setTimeout(() => row.classList.add('fade-out-row'), 500);
                }

                await Swal.fire({
                    title: 'Data Terhapus!',
                    text: 'Data mahasiswa berhasil dihapus.',
                    icon: 'success',
                    background: '#0b0c22',
                    color: '#eaeaea',
                    showConfirmButton: false,
                    timer: 1300,
                    showClass: {
                        popup: 'animate__animated animate__tada animate__faster'
                    },
                    hideClass: {
                        popup: 'animate__animated animate__fadeOut animate__faster'
                    }
                });

                setTimeout(() => {
                    window.location.href = url;
                }, 800);
            }
        }
    </script>
</body>

</html>