<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Dashboard Siswa - Mitra Edu Center</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f1f5f9; }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .btn-gradient { background: linear-gradient(180deg, #31C5FF 27%, #0086C7 88%); }
    </style>
</head>
<body class="antialiased flex justify-center text-slate-800">

    <!-- Mobile Wrapper -->
    <div class="w-full max-w-md bg-[#F8FAFC] min-h-screen relative shadow-2xl pb-28 overflow-x-hidden pt-20">
        
        <!-- Fixed Top Navbar -->
        <nav class="fixed top-0 left-1/2 -translate-x-1/2 z-50 w-full max-w-md bg-white border-b border-slate-100 py-4 px-6 flex justify-between items-center shadow-sm">
            <a href="<?= base_url('siswa/dashboard') ?>" class="flex items-center gap-2">
                <span class="text-lg font-extrabold text-brand-dark tracking-tighter uppercase">Mitra Edu Center</span>
            </a>
            <a href="<?= base_url('siswa/notifikasi') ?>" class="relative p-2 text-slate-500 rounded-full hover:bg-slate-100 transition-colors">
                <i class="fa-solid fa-bell text-xl"></i>
                <span class="absolute top-2 right-2 block h-2 w-2 rounded-full ring-2 ring-white bg-red-500"></span>
            </a>
        </nav>
        
        <!-- ============================================== -->
        <!-- TAB 1: HOME DASHBOARD                          -->
        <!-- ============================================== -->
        <div id="tab-home" class="block">
           <div class="px-6 space-y-6">

                <!-- Floating Alert Notification -->
                <?php if (!empty($latest_notif)): ?>
                    <div id="dashboard-notif" class="fixed top-24 left-1/2 -translate-x-1/2 w-[90%] max-w-sm z-[60] transform transition-all duration-700 ease-out opacity-0 -translate-y-4">
                        <div class="bg-white p-4 rounded-2xl shadow-2xl shadow-slate-200/50 border border-slate-100 relative overflow-hidden ring-1 ring-black/5">
                            <div class="absolute top-0 left-0 w-1.5 h-full <?= $latest_notif['barColor'] ?>"></div>
                            <div class="pl-3 flex justify-between items-start">
                                <div class="pr-4">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="w-2 h-2 rounded-full <?= $latest_notif['barColor'] ?> animate-pulse"></span>
                                        <h3 class="text-sm font-extrabold text-slate-800"><?= $latest_notif['judul'] ?></h3>
                                    </div>
                                    <p class="text-[11px] text-slate-500 leading-tight"><?= $latest_notif['pesan'] ?></p>
                                </div>
                                <button onclick="closeNotif()" class="text-slate-300 hover:text-slate-500 transition-colors">
                                    <i class="fa-solid fa-xmark text-sm"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <script>
                        // Munculkan alert dengan animasi saat page load
                        setTimeout(() => {
                            const el = document.getElementById('dashboard-notif');
                            el.classList.remove('opacity-0', '-translate-y-4');
                        }, 100);

                        // Fungsi tutup manual
                        function closeNotif() {
                            const el = document.getElementById('dashboard-notif');
                            el.classList.add('opacity-0', '-translate-y-4');
                            setTimeout(() => el.remove(), 700);
                        }

                        // Hilang otomatis dalam 10 detik (10000ms)
                        setTimeout(() => {
                            closeNotif();
                        }, 10000); 
                    </script>
                <?php endif; ?>

                <!-- Jadwal Section -->
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <h2 class="text-base font-bold text-slate-800">Jadwal Belajar</h2>
                        <a href="<?= base_url('siswa/jadwal') ?>" class="text-xs font-bold text-blue-500 hover:text-blue-600 transition-colors">Lihat Semua</a>
                    </div>
                    
                    <?php 
                        // Filter hanya pendaftaran yang sudah Aktif (bukan pending/menunggu)
                        $jadwalAktif = array_filter($pendaftaran, function($item) {
                            return !in_array($item['status_pendaftaran'], ['Menunggu ACC', 'pending', 'Menunggu Validasi']);
                        });
                    ?>

                    <?php if (empty($jadwalAktif)): ?>
                        <div class="bg-white p-5 rounded-2xl border border-dashed border-slate-300 text-center">
                            <p class="text-xs text-slate-500 italic">Jadwal belajar akan muncul di sini setelah pendaftaran Anda dikonfirmasi oleh admin.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($jadwalAktif as $js): ?>
                            <?php 
                                // Logika Deteksi Hari Spesifik
                                $hariIndo = [
                                    'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 
                                    'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Minggu'
                                ];
                                $hariIni = $hariIndo[date('l')];
                                $hariBesok = $hariIndo[date('l', strtotime('+1 day'))];
                                
                                // Pecah range hari (misal "Senin - Selasa" menjadi array)
                                $listHari = array_map('trim', explode('-', $js['hari']));
                                
                                $tampilHari = $js['hari']; 
                                $labelStatus = "Sesi Belajar";

                                if (in_array($hariIni, $listHari)) {
                                    $tampilHari = $hariIni;
                                    $labelStatus = "Hari Ini";
                                } elseif (in_array($hariBesok, $listHari)) {
                                    $tampilHari = $hariBesok;
                                    $labelStatus = "Besok";
                                } else {
                                    // Tampilkan hanya hari pertama agar "cukup satu hari"
                                    $tampilHari = $listHari[0] ?? 'Belum Diatur';
                                }
                            ?>
                            <div class="bg-white p-6 rounded-[32px] border border-slate-100 shadow-sm relative overflow-hidden transition-transform active:scale-[0.98]">
                                <?php if ($labelStatus == "Hari Ini"): ?>
                                    <div class="absolute top-4 right-6">
                                        <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider ring-4 ring-green-50">
                                            Hari Ini
                                        </span>
                                    </div>
                                <?php endif; ?>

                                <div class="flex items-center gap-4 mb-6">
                                    <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-500 text-xl shadow-inner">
                                        <i class="fa-solid fa-graduation-cap"></i>
                                    </div>
                                    <div>
                                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Program</p>
                                        <h3 class="text-base font-extrabold text-slate-800 leading-tight"><?= esc($js['kategori_tingkat']) ?></h3>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                                        <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-1"><?= $labelStatus ?></p>
                                        <p class="text-sm font-bold text-slate-700"><?= esc($tampilHari) ?></p>
                                    </div>
                                    <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                                        <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-1">Jam Sesi</p>
                                        <p class="text-sm font-bold text-slate-700">
                                            <?= isset($js['jam_mulai']) ? date('H:i', strtotime($js['jam_mulai'])) : '--:--' ?> - <?= isset($js['jam_selesai']) ? date('H:i', strtotime($js['jam_selesai'])) : '--:--' ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Absensi Section -->
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <h2 class="text-base font-bold text-slate-800">Absensi</h2>
                        <a href="<?= base_url('siswa/absensi') ?>" class="text-xs font-bold text-blue-500 hover:text-blue-600 transition-colors">Lihat Riwayat</a>
                    </div>

                    <?php if (empty($absensi)): ?>
                        <div class="bg-white p-5 rounded-2xl border border-dashed border-slate-300 text-center">
                            <p class="text-xs text-slate-500 italic">Belum ada data absensi yang tercatat.</p>
                        </div>
                    <?php else: ?>
                        <div class="space-y-3">
                            <?php foreach ($absensi as $ab): ?>
                                <?php
                                    $hariIndo = ['Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Minggu'];
                                    $bulanIndo = ['Jan' => 'Jan', 'Feb' => 'Feb', 'Mar' => 'Mar', 'Apr' => 'Apr', 'May' => 'Mei', 'Jun' => 'Jun', 'Jul' => 'Jul', 'Aug' => 'Agu', 'Sep' => 'Sep', 'Oct' => 'Okt', 'Nov' => 'Nov', 'Dec' => 'Des'];
                                    
                                    $namaHari = $hariIndo[date('l', strtotime($ab['tanggal_pertemuan']))];
                                    $tglAngka = date('d', strtotime($ab['tanggal_pertemuan']));
                                    $blnSingkat = $bulanIndo[date('M', strtotime($ab['tanggal_pertemuan']))];
                                    
                                    // Penentuan Warna Highlight & Badge
                                    $bgHighlight = 'bg-slate-100 text-slate-500'; // Default Belum Absen
                                    $statusTextColor = 'text-slate-400';
                                    
                                    if ($ab['status_kehadiran'] == 'Hadir') {
                                        $bgHighlight = 'bg-blue-50 text-blue-600';
                                        $statusTextColor = 'text-blue-600';
                                    } elseif (in_array($ab['status_kehadiran'], ['Izin', 'Sakit'])) {
                                        $bgHighlight = 'bg-yellow-50 text-yellow-600';
                                        $statusTextColor = 'text-yellow-600';
                                    } elseif ($ab['status_kehadiran'] == 'Alfa') {
                                        $bgHighlight = 'bg-red-50 text-red-600';
                                        $statusTextColor = 'text-red-600';
                                    }
                                ?>
                                <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between transition-all active:scale-[0.98]">
                                    <div class="flex items-center gap-3">
                                        <!-- Box Tanggal Dinamis -->
                                        <div class="w-16 h-14 <?= $bgHighlight ?> rounded-xl flex flex-col items-center justify-center font-extrabold shadow-sm transition-colors uppercase">
                                            <span class="text-2xl leading-none"><?= $tglAngka ?></span>
                                            <span class="text-xs leading-none mt-1"><?= $blnSingkat ?></span>
                                        </div>
                                        <div>
                                            <p class="text-sm font-bold text-slate-800"><?= $namaHari ?></p>
                                            <p class="text-[10px] font-extrabold uppercase tracking-wider <?= $statusTextColor ?> mt-0.5">
                                                <?= esc($ab['status_kehadiran']) ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>


        <!-- ============================================== -->
        <!-- TAB 2: PROFILE                                 -->
        <!-- ============================================== -->
        <div id="tab-profile" class="hidden">
            <div class="bg-white p-8 rounded-b-[32px] text-center -mt-[24px] border-b border-slate-100">
        <div class="w-24 h-24 bg-blue-50 rounded-full mx-auto flex justify-center items-center text-blue-500 mb-4 border-4 border-white shadow-md relative">
            <i class="fa-solid fa-user text-4xl"></i>
        </div>
                <h1 class="text-xl font-extrabold"><?= esc($user['nama_lengkap'] ?? 'Siswa MEC') ?></h1>
                <p class="text-sm text-slate-500 mt-1"><?= esc($user['email'] ?? '-') ?></p>
            </div>

            <div class="px-6 mt-6 space-y-4">
                <h2 class="text-base font-bold text-slate-800 mb-2">Informasi Pribadi</h2>
                
                <!-- Data Pribadi List -->
                <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4">
                    <div class="w-10 h-10 bg-blue-50 rounded-full flex items-center justify-center text-blue-500 shrink-0"><i class="fa-solid fa-phone"></i></div>
                    <div class="flex-1">
                        <p class="text-[11px] text-slate-400 font-bold uppercase tracking-wider">No. Telepon</p>
                        <p class="text-sm font-bold text-slate-700"><?= esc($user['no_telepon'] ?? '-') ?></p>
                    </div>
                </div>

                <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4">
                    <div class="w-10 h-10 bg-blue-50 rounded-full flex items-center justify-center text-blue-500 shrink-0"><i class="fa-solid fa-calendar"></i></div>
                    <div class="flex-1">
                        <p class="text-[11px] text-slate-400 font-bold uppercase tracking-wider">Tanggal Lahir</p>
                        <p class="text-sm font-bold text-slate-700"><?= !empty($user['tanggal_lahir']) ? date('d F Y', strtotime($user['tanggal_lahir'])) : '-' ?></p>
                    </div>
                </div>

                <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex flex-col gap-2">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-blue-50 rounded-full flex items-center justify-center text-blue-500 shrink-0"><i class="fa-solid fa-location-dot"></i></div>
                        <div class="flex-1">
                            <p class="text-[11px] text-slate-400 font-bold uppercase tracking-wider">Alamat</p>
                            <p class="text-sm font-bold text-slate-700 leading-tight"><?= esc($user['alamat'] ?? '-') ?></p>
                        </div>
                    </div>
                </div>

                <!-- Tombol Logout -->
                <div class="pt-6 mt-6 border-t border-slate-200">
                    <a href="<?= base_url('auth/logout') ?>" class="w-full bg-red-50 hover:bg-red-100 text-red-500 font-bold py-4 rounded-2xl flex items-center justify-center gap-2 transition-colors">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i> Keluar
                    </a>
                </div>
            </div>
        </div>
<!-- ============================================== -->
        <!-- BOTTOM NAVIGATION BAR (FLOATING CAPSULE)       -->
        <!-- ============================================== -->
        <div class="fixed z-50 w-[90%] max-w-sm h-16 -translate-x-1/2 bg-white border border-slate-200 rounded-full bottom-6 left-1/2 shadow-xl shadow-slate-200/50">
            <div class="grid h-full w-full grid-cols-3 mx-auto">
                
                <!-- Tombol Home -->
                <button onclick="switchTab('home')" id="btn-home" type="button" class="inline-flex flex-col items-center justify-center px-5 rounded-l-full hover:bg-slate-50 text-blue-500 transition-colors group">
                    <!-- Default saat pertama buka halaman: Home aktif (solid) -->
                    <i id="icon-home" class="fa-solid fa-house text-[22px] transition-transform transform active:scale-90 mb-0.5"></i>
                    <span class="text-[10px] font-bold">Home</span>
                </button>

                <!-- Tombol Tengah (+) Tambah Kursus -->
                <div class="flex items-center justify-center">
                    <a href="<?= base_url('pendaftaran') ?>" class="inline-flex items-center justify-center text-white btn-gradient shadow-lg shadow-blue-500/40 rounded-full w-12 h-12 focus:outline-none transition-transform hover:scale-105 active:scale-95">
                        <i class="fa-solid fa-plus text-xl"></i>
                        <span class="sr-only">Tambah Pendaftaran</span>
                    </a>
                </div>

                <!-- Tombol Profile -->
                <button onclick="switchTab('profile')" id="btn-profile" type="button" class="inline-flex flex-col items-center justify-center px-5 rounded-r-full hover:bg-slate-50 text-slate-400 transition-colors group">
                    <!-- Default saat pertama buka halaman: Profile tidak aktif (regular) -->
                    <i id="icon-profile" class="fa-solid fa-user text-[22px] transition-transform transform active:scale-90 mb-0.5"></i>
                    <span class="text-[10px] font-bold">Profil</span>
                </button>

            </div>
        </div>
    </div> <!-- Penutup Wrapper Mobile -->

    <!-- Javascript untuk Tab System -->
    <script src="<?= base_url('asset/javascript/script.js') ?>"></script>
</body>
</html>