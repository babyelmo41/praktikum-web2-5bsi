<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa oleh Aulia Izza Fahlevi - 2310020002</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700&family=Exo+2:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body {
            position: relative;
            overflow: hidden;
            background: radial-gradient(circle at top, #07041a, #090921);
            color: #eaeaea;
            font-family: "Exo 2", sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        /* ======== BACKGROUND AURORA ======== */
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

        /* ======== BINTANG DAN METEOR ======== */
        .stars,
        .stars2,
        .twinkle {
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
                radial-gradient(2.5px 2.5px at 900px 300px, rgba(138, 46, 255, 0.9), transparent);
            animation: moveStars 200s linear infinite;
            opacity: 0.9;
        }

        .stars2 {
            background-image:
                radial-gradient(2px 2px at 150px 400px, rgba(255, 255, 255, 1), transparent),
                radial-gradient(1.8px 1.8px at 600px 700px, rgba(0, 255, 255, 0.8), transparent),
                radial-gradient(2.5px 2.5px at 1100px 400px, rgba(138, 46, 255, 0.9), transparent);
            animation: moveStars 260s linear infinite reverse;
            opacity: 0.8;
        }

        @keyframes moveStars {
            from {
                transform: translateY(0);
            }

            to {
                transform: translateY(-1000px);
            }
        }

        .twinkle {
            background-image:
                radial-gradient(2px 2px at 100px 200px, rgba(255, 255, 255, 0.9), transparent),
                radial-gradient(2px 2px at 500px 600px, rgba(0, 255, 255, 0.9), transparent),
                radial-gradient(3px 3px at 900px 400px, rgba(138, 46, 255, 0.9), transparent);
            animation: twinkleAnim 3s infinite ease-in-out alternate;
            z-index: -4;
        }

        @keyframes twinkleAnim {
            0% {
                opacity: 0.3;
                transform: scale(1);
            }

            50% {
                opacity: 1;
                transform: scale(1.2);
            }

            100% {
                opacity: 0.5;
                transform: scale(1);
            }
        }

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

        /* ======== KONTEN ======== */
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
            border-radius: 18px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 0 25px rgba(0, 255, 255, 0.1);
            width: 90%;
            max-width: 480px;
            padding: 1.8rem;
            animation: fadeInUp 1s ease both;
        }

        label {
            color: #b8b5ff;
            font-weight: 500;
            margin-top: 10px;
        }

        .form-control {
            background-color: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #e6f8ff;
            border-radius: 10px;
            transition: all 0.3s ease;
            caret-color: #00eaff;
        }

        .form-control::placeholder {
            color: rgba(200, 255, 255, 0.7);
            opacity: 1;
        }

        .form-control:focus {
            color: #ffffff;
            border-color: #00eaff;
            box-shadow: 0 0 15px rgba(0, 255, 255, 0.4);
            background-color: rgba(255, 255, 255, 0.12);
        }

        .btn-primary {
            background: linear-gradient(90deg, #00ffe0, #0078ff);
            border: none;
            color: #0f0f0f;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 0 12px rgba(0, 255, 255, 0.4);
        }

        .btn-primary:hover {
            box-shadow: 0 0 25px rgba(0, 255, 255, 0.9);
            transform: translateY(-2px);
            filter: brightness(1.1);
        }

        footer {
            margin-top: 20px;
            font-size: 0.9rem;
            color: #aaa;
            text-align: center;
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

        .form-select {
            background-color: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: rgba(200, 255, 255, 0.9);
            /* default text seperti input */
            border-radius: 10px;
            transition: all 0.3s ease;
            caret-color: #00eaff;
            padding-right: 2rem;
            appearance: none;
            background-image: url("data:image/svg+xml;utf8,<svg fill='%23a0ffff' height='24' viewBox='0 0 24 24' width='24' xmlns='http://www.w3.org/2000/svg'><path d='M7 10l5 5 5-5z'/></svg>");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 1rem;
        }

        /* Glow saat fokus */
        .form-select:focus {
            color: #ffffff;
            border-color: #00eaff;
            box-shadow: 0 0 10px rgba(0, 255, 255, 0.4);
            background-color: rgba(255, 255, 255, 0.12);
        }

        /* Opsi dropdown */
        .form-select option {
            background-color: #0b0c22;
            color: #eaeaea;
        }

        /* Placeholder: "Pilih Program Studi" */
        .form-select option[disabled][selected] {
            color: rgba(200, 255, 255, 0.7);
            /* sama seperti placeholder input */
            opacity: 1;
        }
    </style>
</head>

<body>
    <!-- Latar belakang -->
    <div class="stars"></div>
    <div class="stars2"></div>
    <div class="twinkle"></div>
    <div class="meteor"></div>
    <div class="meteor"></div>
    <div class="meteor"></div>

    <div class="text-center mb-4">
        <h1>Edit Mahasiswa</h1>
        <h5 class="text-light">oleh Aulia Izza Fahlevi - 2310020002</h5>
    </div>

    <div class="card shadow-lg">
        <form action="<?= site_url('mahasiswa/perbaharui/' . $mahasiswa->id_mahasiswa); ?>" method="post">
            <div class="mb-3">
                <label for="npm" class="form-label">NPM</label>
                <input
                    type="text"
                    name="npm"
                    id="npm"
                    class="form-control"
                    value="<?= $mahasiswa->npm ?>"
                    placeholder="Masukkan NPM"
                    required>
            </div>

            <div class="mb-3">
                <label for="nama_mhs" class="form-label">Nama Mahasiswa</label>
                <input
                    type="text"
                    name="nama_mhs"
                    id="nama_mhs"
                    class="form-control"
                    value="<?= $mahasiswa->nama_mhs ?>"
                    placeholder="Masukkan nama mahasiswa"
                    required>
            </div>

            <div class="mb-3">
                <label for="id_prodi" class="form-label">Program Studi</label>
                <select name="id_prodi" id="id_prodi" class="form-select" required>
                    <option value="" disabled>Pilih Program Studi</option>
                    <?php foreach ($prodi as $ps) : ?>
                        <option value="<?= $ps->id_prodi ?>" <?= ($ps->id_prodi == $mahasiswa->id_prodi) ? 'selected' : '' ?>>
                            <?= $ps->nama_prodi ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="text-center mt-4">
                <button type="submit" class="btn btn-primary px-4 py-2">🔄 Perbaharui</button>
            </div>
        </form>
    </div>


    <footer>© <?= date('Y'); ?> Aulia Izza Fahlevi - 2310020002</footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>