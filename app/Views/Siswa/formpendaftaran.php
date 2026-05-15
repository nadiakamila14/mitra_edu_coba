<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran - Mitra Edu Center</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            light: '#31C5FF',
                            dark: '#0086C7',
                            bg: '#F4F9FF',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        /* Custom Gradient untuk tombol agar konsisten dengan landing page */
        .btn-gradient {
            background: linear-gradient(180deg, #31C5FF 27%, #0086C7 88%);
            transition: all 0.3s ease-in-out;
        }
        .btn-gradient:hover {
            transform: translateY(-1px);
            filter: brightness(1.1);
            box-shadow: 0 10px 15px -3px rgba(0, 134, 199, 0.2);
        }
    </style>
</head>
<body class="bg-[#F8FAFC] font-sans antialiased min-h-screen flex items-center justify-center p-6">

    <div class="max-w-5xl w-full flex flex-col gap-6"> 
        <div class="w-full p-4 sm:p-8 md:px-20 md:py-4 overflow-x-auto">
            <ol class="flex items-center w-full">
                <li class="flex flex-1 items-center after:content-[''] after:w-full after:h-0.5 after:border-b after:border-gray-200 after:mx-4">
                    <div class="flex flex-col items-center">
                        <span class="flex items-center justify-center w-10 h-10 text-brand-dark bg-blue-100 rounded-full shrink-0 ring-4 ring-white">
                            <i class="fa-regular fa-user text-lg"></i>
                        </span>
                        <div class="mt-2 text-center whitespace-nowrap">
                            <h3 class="text-sm font-bold text-brand-dark leading-tight">Personal Info</h3>
                            <p class="text-[10px] text-gray-500 font-medium">Informasi Pribadi</p>
                        </div>
                    </div>
                </li>

                <li class="flex flex-1 items-center after:content-[''] after:w-full after:h-0.5 after:border-b after:border-gray-200 after:mx-4" id="stepper-step-2">
                    <div class="flex flex-col items-center text-gray-400" id="stepper-icon-2">
                        <span class="flex items-center justify-center w-10 h-10 bg-gray-100 rounded-full shrink-0 ring-4 ring-white transition-colors">
                           <i class="fa-regular fa-calendar"></i>
                        </span>
                        <div class="mt-2 text-center whitespace-nowrap">
                            <h3 class="text-sm font-bold leading-tight">Schedule</h3>
                            <p class="text-[10px] font-medium">Pilih Jadwal</p>
                        </div>
                    </div>
                </li>

                <li class="flex flex-1 items-center after:content-[''] after:w-full after:h-0.5 after:border-b after:border-gray-200 after:mx-4" id="stepper-step-3">
                    <div class="flex flex-col items-center text-gray-400" id="stepper-icon-3">
                        <span class="flex items-center justify-center w-10 h-10 bg-gray-100 rounded-full shrink-0 ring-4 ring-white transition-colors">
                            <i class="fa-regular fa-credit-card"></i>
                        </span>
                        <div class="mt-2 text-center whitespace-nowrap">
                            <h3 class="text-sm font-bold leading-tight">Payment</h3>
                            <p class="text-[10px] font-medium">Pembayaran</p>
                        </div>
                    </div>
                </li>

                <li class="flex items-center" id="stepper-step-4">
                    <div class="flex flex-col items-center text-gray-400" id="stepper-icon-4">
                        <span class="flex items-center justify-center w-10 h-10 bg-gray-100 rounded-full shrink-0 ring-4 ring-white transition-colors">
                            <i class="fa-regular fa-circle-check"></i>
                        </span>
                        <div class="mt-2 text-center whitespace-nowrap">
                            <h3 class="text-sm font-bold leading-tight">Confirmation</h3>
                            <p class="text-[10px] font-medium">Selesai</p>
                        </div>
                    </div>  
                </li>
            </ol>
        </div>

        <div class="w-full bg-white rounded-[32px] shadow-sm border border-gray-100 p-6 md:p-16 flex flex-col items-center justify-center">
            <!-- Bungkus semua step dalam SATU Form -->
            <form action="<?= base_url('pendaftaran/store') ?>" method="POST" enctype="multipart/form-data" class="w-full">
                <?= csrf_field() ?>
                <!-- Input Hidden untuk total bayar -->
                <input type="hidden" name="total_final" id="input_total_final">

            <!-- Container Step 1: Personal Info -->
            <div id="step-1" class="max-w-md w-full mx-auto">
                <div class="mb-10 text-center">
                    <h2 class="text-2xl font-extrabold text-slate-800 mb-2">Informasi Pribadi</h2>
                    <p class="text-sm text-slate-500 font-medium">Lengkapi data diri Anda untuk memulai proses pendaftaran.</p>
                </div>

                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-3">Nama Lengkap <span class="text-red-400">*</span></label>
                        <div class="relative group">
                            <i class="fa-regular fa-user absolute left-5 top-1/2 -translate-y-1/2 text-slate-400 text-sm transition-colors group-focus-within:text-brand-light"></i>
                            <input type="text" name="nama_lengkap" placeholder="Masukkan nama lengkap Anda" value="<?= old('nama_lengkap') ?>"
                                class="w-full bg-white border border-slate-200 rounded-2xl pl-12 pr-5 py-4 text-sm focus:border-brand-light/30 focus:ring-4 focus:ring-brand-light/10 transition-all outline-none text-slate-600 font-medium placeholder:text-slate-400"
                                required>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-3">Tanggal Lahir <span class="text-red-400">*</span></label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 start-0 flex items-center ps-5 pointer-events-none">
                                    <i class="fa-regular fa-calendar text-slate-400 text-sm transition-colors group-focus-within:text-brand-light"></i>
                                </div>
                                <input type="date" name="tanggal_lahir" value="<?= old('tanggal_lahir') ?>"
                                    class="w-full bg-white border border-slate-200 rounded-2xl ps-12 pr-5 py-4 text-sm focus:border-brand-light/30 focus:ring-4 focus:ring-brand-light/10 transition-all outline-none text-slate-600 font-medium placeholder:text-slate-400" 
                                    required>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-3">Nomor Telepon <span class="text-red-400">*</span></label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 start-0 flex items-center ps-5 pointer-events-none">
                                    <i class="fa-solid fa-phone text-slate-400 text-sm transition-colors group-focus-within:text-brand-light"></i>
                                </div>
                                <input type="text" name="no_telepon" placeholder="0812-3456-7890" value="<?= old('no_telepon') ?>"
                                    class="w-full bg-white border border-slate-200 rounded-2xl ps-12 pr-5 py-4 text-sm focus:border-brand-light/30 focus:ring-4 focus:ring-brand-light/10 transition-all outline-none text-slate-600 font-medium placeholder:text-slate-400" 
                                    required>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-3">Alamat Lengkap <span class="text-red-400">*</span></label>
                        <div class="relative group">
                            <i class="fa-regular fa-map absolute left-5 top-1/2 -translate-y-1/2 text-slate-400 text-sm transition-colors group-focus-within:text-brand-light"></i>
                            <input type="text" name="alamat" placeholder="Contoh: Jln. Mawar No. 123" value="<?= old('alamat') ?>"
                                class="w-full bg-white border border-slate-200 rounded-2xl pl-12 pr-5 py-4 text-sm focus:border-brand-light/30 focus:ring-4 focus:ring-brand-light/10 transition-all outline-none text-slate-600 font-medium placeholder:text-slate-400"
                                required>
                        </div>
                    </div>

                    <div class="pt-6">
                        <button type="button" onclick="showStep(2)" class="w-full btn-gradient py-4 rounded-2xl font-bold text-sm text-white shadow-lg shadow-brand-light/30 flex items-center justify-center gap-3 active:scale-[0.98]">
                            Lanjutkan ke Jadwal <i class="fa-solid fa-chevron-right text-xs"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Container Step 2: Schedule (Jenjang) -->
            <div id="step-2" class="hidden w-full max-w-4xl mx-auto">
                <div class="mb-10 text-center">
                    <h2 class="text-2xl font-extrabold text-slate-800 mb-2">Pilih Kelas</h2>
                    <p class="text-sm text-slate-500 font-medium">Silakan pilih program belajar sesuai dengan jenjang sekolah Anda saat ini.</p>
                </div>

                <div class="space-y-10">
                    <!-- Radio Card Grid -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4 md:gap-6">
                        <?php if (!empty($kelas)): ?>
                            <?php foreach ($kelas as $k): ?>
                                <?php 
                                    // Penentuan icon sederhana berdasarkan nama kategori
                                    $icon = 'fa-book-open';
                                    if (stripos($k['kategori_tingkat'], 'SD') !== false) $icon = 'fa-child-reaching';
                                    if (stripos($k['kategori_tingkat'], 'SMA') !== false) $icon = 'fa-microscope';
                                    if (stripos($k['kategori_tingkat'], 'UTBK') !== false) $icon = 'fa-user-graduate';
                                ?>
                        <label class="relative cursor-pointer group">
                            <input type="radio" name="jenjang" value="<?= $k['id_kelas'] ?>" class="sr-only peer">
                            <div class="p-4 sm:p-6 lg:p-8 bg-white border-2 border-slate-100 rounded-2xl md:rounded-[32px] flex flex-col items-center gap-3 sm:gap-4 transition-all hover:border-brand-light/30 peer-checked:border-brand-light peer-checked:bg-blue-50/50 peer-checked:ring-4 peer-checked:ring-brand-light/10">
                                <div class="w-12 h-12 sm:w-16 sm:h-16 bg-blue-100 rounded-2xl sm:rounded-3xl flex items-center justify-center text-brand-dark transition-transform group-hover:scale-110">
                                    <i class="fa-solid <?= $icon ?> text-xl sm:text-2xl"></i>
                                </div>
                                <div class="text-center">
                                    <h4 class="font-bold text-slate-800 text-base sm:text-lg leading-tight"><?= esc($k['kategori_tingkat']) ?></h4>
                                    <p class="text-[11px] text-slate-400 font-bold uppercase tracking-wider">Program Pilihan</p>
                                </div>
                            </div>
                        </label>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <!-- Section Pilih Hari -->
                    <div class="mt-16 pt-10 border-t border-slate-100 space-y-6">
                        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                            <div class="space-y-1">
                                <h3 class="text-xl font-bold text-slate-800">Pilih Paket Hari Belajar</h3>
                                <p class="text-sm text-slate-500 font-medium">Tentukan paket dan kombinasi hari belajar Anda.</p>
                            </div>
                            <!-- Tab Paket -->
                            <div class="inline-flex p-1.5 bg-slate-100 rounded-[20px] w-fit shadow-inner">
                                <button type="button" onclick="filterPaket('2 Hari')" id="btn-paket-2" class="tab-paket px-6 py-2.5 rounded-2xl text-xs font-extrabold transition-all bg-white text-brand-dark shadow-sm">
                                    Paket 2 Hari
                                </button>
                                <button type="button" onclick="filterPaket('3 Hari')" id="btn-paket-3" class="tab-paket px-6 py-2.5 rounded-2xl text-xs font-extrabold transition-all text-slate-500 hover:text-slate-700">
                                    Paket 3 Hari
                                </button>
                            </div>
                        </div>

                        <!-- Grid Opsi Hari (Radio Button Bulat) -->
                        <div id="container-hari" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                            <!-- Render via JavaScript -->
                        </div>
                    </div>

                    <!-- Section Pilih Jam -->
                    <div id="section-jam" class="mt-12 pt-10 border-t border-dashed border-slate-200 space-y-8">
                        <div class="space-y-1">
                            <h3 class="text-xl font-bold text-slate-800">Pilih Jam Belajar</h3>
                            <p class="text-sm text-slate-500 font-medium">Pilih waktu belajar yang tersedia.</p>
                        </div>

                        <div id="container-jam" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 md:gap-4">
                            <!-- Render via JavaScript -->
                        </div>
                    </div>

                    <div class="flex items-center gap-4 pt-6">
                        <button type="button" onclick="showStep(1)" class="flex-1 bg-slate-50 border border-slate-200 py-4 rounded-2xl font-bold text-sm text-slate-500 hover:bg-slate-100 transition-all active:scale-[0.98]">
                            Kembali
                        </button>
                        <button type="button" onclick="showStep(3)" class="flex-[2] btn-gradient py-4 rounded-2xl font-bold text-sm text-white shadow-lg shadow-brand-light/30 flex items-center justify-center gap-3 active:scale-[0.98]">
                            Pilih Jadwal Kursus <i class="fa-solid fa-chevron-right text-xs"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Container Step 3: Payment -->
            <div id="step-3" class="hidden w-full max-w-5xl mx-auto">
                <div class="mb-10 text-center">
                    <h2 class="text-2xl font-extrabold text-slate-800 mb-2">Konfirmasi Pembayaran</h2>
                    <p class="text-sm text-slate-500 font-medium">Selesaikan pembayaran Anda untuk mengaktifkan akun belajar.</p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 sm:gap-8 lg:gap-12">
                    
                    <!-- 1. Metode Pembayaran (Mobile: Posisi 1, Desktop: Kanan Atas) -->
                    <div class="order-1 lg:order-2 space-y-4">
                        <h3 class="text-lg font-bold text-slate-800">Metode Pembayaran</h3>
                        <div class="p-5 sm:p-6 bg-white border-2 border-brand-light/20 rounded-[24px] relative overflow-hidden group transition-all hover:border-brand-light shadow-sm">
                            <div class="flex items-center justify-between mb-4">
                                <img src="https://upload.wikimedia.org/wikipedia/id/thumb/5/55/BNI_logo.svg/1200px-BNI_logo.svg.png" alt="Bank BNI" class="h-6 object-contain">
                                <span class="text-[10px] font-bold text-brand-dark bg-blue-50 px-3 py-1 rounded-full uppercase">Transfer Bank</span>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs text-slate-500 font-medium">Nomor Rekening Tujuan:</p>
                                <div class="flex items-center gap-3">
                                    <p class="text-lg sm:text-xl font-extrabold text-slate-800 tracking-wider" id="no-rek">0823485721</p>
                                    <button class="text-brand-dark hover:text-brand-light transition-colors"><i class="fa-regular fa-copy"></i></button>
                                </div>
                                <p class="text-sm font-bold text-slate-700 mt-1 uppercase">A.N MITRA EDU CENTER</p>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Invoice Summary (Mobile: Posisi 2, Desktop: Kolom Kiri) -->
                    <div class="bg-white rounded-[32px] p-6 sm:p-8 border border-slate-200 order-2 lg:order-1 lg:row-span-3 h-fit shadow-sm">
                        <h3 class="text-lg font-bold text-slate-800 mb-6 flex items-center gap-2">
                            <i class="fa-solid fa-file-invoice text-brand-dark"></i> Ringkasan Pesanan
                        </h3>
                        
                        <div class="space-y-5 sm:space-y-6">
                            <!-- Card Jenjang -->
                            <div class="bg-slate-50/50 p-3 sm:p-4 rounded-2xl border border-slate-100 flex items-center justify-between">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center text-brand-dark shadow-sm">
                                        <i class="fa-solid fa-user-graduate text-xl"></i>
                                    </div>
                                    <div>
                                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Jenjang Dipilih</p>
                                        <p class="text-sm font-extrabold text-slate-800" id="inv-jenjang">-</p>
                                    </div>
                                </div>
                                <button type="button" onclick="showStep(2)" class="text-xs font-bold text-brand-dark hover:underline">Ubah</button>
                            </div>

                            <!-- Detail Jadwal -->
                            <div class="space-y-5">
                                <div class="flex justify-between items-center">
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Jadwal Belajar</p>
                                    <div class="text-right">
                                        <p class="text-sm font-bold text-slate-700" id="inv-hari">-</p>
                                        <p class="text-[11px] text-slate-500" id="inv-jam">-</p>
                                    </div>
                                </div>
                                <div class="flex justify-between items-center">
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Durasi Belajar</p>
                                    <div class="text-right">
                                        <p class="text-sm font-bold text-slate-700">6 Bulan</p>
                                        <p class="text-[11px] text-slate-500">(1 Semester)</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Rincian Biaya -->
                            <div class="pt-6 border-t border-dashed border-slate-200 space-y-3">
                                <div class="flex justify-between text-sm">
                                    <span class="text-slate-500 font-medium">Biaya Pendaftaran</span>
                                    <span class="text-slate-800 font-bold">Rp 150.000</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-slate-500 font-medium" id="inv-paket-label">Biaya Kursus</span>
                                    <span class="text-slate-800 font-bold" id="inv-harga">Rp 0</span>
                                </div>
                                <div class="pt-4 flex justify-between items-center border-t border-slate-200">
                                    <span class="text-base font-bold text-slate-800">Total Pembayaran</span>
                                    <span class="text-xl font-extrabold text-brand-dark" id="inv-total">Rp 0</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Unggah Bukti (Mobile: Posisi 3, Desktop: Kanan Tengah) -->
                    <div class="order-3 lg:order-3 space-y-4">
                        <h3 class="text-lg font-bold text-slate-800">Unggah Bukti Pembayaran</h3>
                        <label class="flex flex-col items-center justify-center w-full h-44 border-2 border-dashed border-slate-200 rounded-[24px] cursor-pointer bg-slate-50 hover:bg-slate-100 transition-all group">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6 text-center px-4">
                                <div class="w-12 h-12 bg-white rounded-full shadow-sm flex items-center justify-center text-slate-400 group-hover:text-brand-dark transition-colors mb-3">
                                    <i class="fa-solid fa-cloud-arrow-up text-xl"></i>
                                </div>
                                    <p class="text-sm font-bold text-slate-700" id="file-label">Klik untuk upload bukti</p>
                                <p class="text-[10px] text-slate-500 mt-1">Format JPG, PNG atau PDF (Maks. 2MB)</p>
                            </div>
                                <input type="file" name="bukti_transfer" class="hidden" onchange="updateFileName(this)" required />
                        </label>
                    </div>

                    <!-- 4. Tombol Navigasi (Mobile: Posisi 4, Desktop: Kanan Bawah) -->
                    <div class="order-4 lg:order-4 flex items-center gap-4">
                        <button type="button" onclick="showStep(2)" class="flex-1 bg-white border border-slate-200 py-4 rounded-2xl font-bold text-sm text-slate-500 hover:bg-slate-50 transition-all">
                            Kembali
                        </button>
                        <button type="submit" class="flex-[2] btn-gradient ...">
                            Konfirmasi Pembayaran <i class="fa-solid fa-check-circle"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Container Step 4: Confirmation -->
            <div id="step-4" class="hidden w-full max-w-md text-center mx-auto">
                <div class="mb-8 flex justify-center">
                    <div class="relative">
                        <!-- Background Glow -->
                        <div class="absolute inset-0 bg-brand-light/20 blur-3xl rounded-full"></div>
                        <!-- Success Image -->
                        <img src="<?= base_url('asset/image/Sukses.svg') ?>" alt="Pendaftaran Berhasil" class="relative w-48 h-48 mx-auto object-contain drop-shadow-2xl">
                    </div>
                </div>

                <h2 class="text-3xl font-extrabold text-slate-800 mb-4">Selamat Pendaftaran Berhasil!</h2>
                <p class="text-slate-500 font-medium mb-10 leading-relaxed">
                    Silahkan masuk ke dashboard untuk melihat detail jadwal Anda.
                </p>

                <a href="<?= base_url('siswa/dashboard') ?>" class="w-full btn-gradient py-4 px-8 rounded-2xl font-bold text-sm text-white shadow-lg shadow-brand-light/30 flex items-center justify-center gap-3 active:scale-[0.98]">
                    <i class="fa-solid fa-house-chimney text-xs"></i> Masuk ke Dashboard
                </a>
            </div>
            </form>
        </div>
    </div> 

    <script>
        // Integrasi Data dari Database ke JavaScript
        const allJadwal = <?= json_encode($jadwal) ?>;
        const allKelas = <?= json_encode($kelas) ?>;
        const biayaRegistrasi = 150000;
    </script>
    <script src="<?= base_url('asset/javascript/script.js') ?>"></script>
</body>