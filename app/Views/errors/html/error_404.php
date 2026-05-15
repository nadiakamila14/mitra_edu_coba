<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Halaman Tidak Ditemukan</title>
    <style>
        body {
            background-color: #ffffff; /* Background putih bersih tanpa shadows */
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            color: #333;
        }

        .container {
            text-align: center;
            max-width: 500px;
            padding: 20px;
        }

        .illustration {
            width: 100%;
            max-width: 600px;
            height: auto;
            margin-bottom: 24px;
        }

        h1 {
            font-size: 36px; /* Desktop size */
            font-weight: 700;
            margin: 0 0 12px 0;
        }

        p {
            font-size: 16px; /* Desktop size */
            color: #666;
            margin-bottom: 30px;
            line-height: 1.5;
        }

        /* Responsif Mobile */
        @media (max-width: 768px) {
            h1 {
                font-size: 28px; /* Mobile size */
            }
            p {
                font-size: 14px; /* Mobile size */
            }
            .illustration {
                max-width: 240px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <!-- Mengacu pada path asset yang kamu berikan -->
    <img src="<?= base_url('asset/image/404.svg') ?>" alt="404 Illustration" class="illustration">
    
    <h1>404 — Halaman Tidak Ditemukan</h1>
    <p>Halaman yang kamu cari tidak tersedia atau sudah dipindahkan.</p>
    
    <a href="<?= base_url() ?>" class="btn-back">Kembali ke Beranda</a>
</div>

</body>
</html>