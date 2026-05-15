<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Mitra Edu Center</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
        }
        .bg-login {
            background-image: url('<?= base_url('asset/image/login.jpeg') ?>');
            background-size: cover;
            background-position: center;
        }
        /* Menghilangkan icon mata bawaan browser (Edge/Chrome) agar tidak double */
        input::-ms-reveal,
        input::-ms-clear {
            display: none;
        }
    </style>
</head>
<body class="bg-login min-h-screen flex items-center justify-center lg:justify-end p-4 lg:pr-28 relative">
    
    <!-- Overlay untuk background agar tetap terbaca -->
    <div class="absolute inset-0 bg-slate-900/30 z-0"></div>

    <!-- Card Login: Putih Solid -->
    <div class="relative z-10 w-full max-w-[450px] bg-white rounded-[1rem] shadow-2xl p-10 border border-slate-200">
        <div class="text-center mb-8">
            <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight uppercase">Mitra Edu Center</h1>
            <p class="text-sm text-slate-500 mt-2 font-medium">Silakan masuk untuk mengelola sistem</p>
        </div>

        <!-- Container data untuk notifikasi -->
        <?php if (session()->getFlashdata('success')) : ?>
            <div id="flash-success" data-message="<?= session()->getFlashdata('success') ?>" class="hidden"></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')) : ?>
            <div id="flash-error" data-message="<?= session()->getFlashdata('error') ?>" class="hidden"></div>
        <?php endif; ?>

        <form action="<?= base_url('auth/login') ?>" method="post" class="space-y-6">
            <?= csrf_field() ?>
            <div>
                <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-widest mb-3 ml-1">Alamat Email</label>
                <div class="relative">
                    <input type="email" name="email" required
                        class="w-full bg-white border border-slate-200 rounded-xl px-5 py-4 text-sm outline-none focus:ring-4 focus:ring-[#31C5FF]/10 focus:border-[#31C5FF] transition-all placeholder:text-slate-400" 
                        placeholder="admin@example.com" value="<?= old('email') ?>">
                </div>
            </div>

            <div>
                <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-widest mb-3 ml-1">Password</label>
                <div class="relative">
                    <input type="password" name="password" id="password-input" required
                        class="w-full bg-white border border-slate-200 rounded-xl px-5 pr-14 py-4 text-sm outline-none focus:ring-4 focus:ring-[#31C5FF]/10 focus:border-[#31C5FF] transition-all placeholder:text-slate-400" 
                        placeholder="••••••••">
                    <button type="button" class="btn-toggle-password absolute inset-y-0 right-0 flex items-center pr-5 text-slate-400 hover:text-brand-light transition-colors z-30" data-target="password-input">
                        <i class="fa-regular fa-eye"></i>
                    </button>
                </div>
            </div>

            <div class="pt-4">
                <button type="submit" 
                    class="w-full bg-gradient-to-r from-[#31C5FF] to-[#0086C7] text-white py-4 rounded-2xl font-bold text-sm shadow-xl shadow-blue-500/20 hover:scale-[1.02] transition-all active:scale-95">
                    Sign In
                </button>
            </div>
        </form>

        <div class="mt-8 text-center">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">© <?= date('Y') ?> Mitra Edu Center</p>
        </div>
    </div>

    <style>
        .bg-gradient-to-r {
            background: linear-gradient(180deg, #31C5FF 27%, #0086C7 88%);
        }
    </style>
    <script src="<?= base_url('asset/javascript/script.js') ?>"></script>
</body>
</html>