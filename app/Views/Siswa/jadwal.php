<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Jadwal Belajar - Mitra Edu Center</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f1f5f9; }
    </style>
</head>
<body class="antialiased flex justify-center text-slate-800">

    <div class="w-full max-w-md bg-[#F8FAFC] min-h-screen relative shadow-2xl pb-10 overflow-x-hidden pt-20">
        
        <!-- Fixed Top Navbar -->
        <nav class="fixed top-0 left-1/2 -translate-x-1/2 z-50 w-full max-w-md bg-white border-b border-slate-100 py-4 px-6 flex items-center shadow-sm">
            <a href="<?= base_url('siswa/dashboard') ?>" class="w-10 h-10 flex items-center justify-center bg-slate-50 rounded-full text-slate-600 mr-3 hover:bg-slate-100 transition-colors">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <h1 class="text-lg font-extrabold text-slate-800 tracking-tight">Jadwal Belajar</h1>
        </nav>

        <div class="px-6 py-4 space-y-6">
            <div class="space-y-4">
                <?php 
                    $jadwalAktif = array_filter($pendaftaran, function($item) {
                        return !in_array($item['status_pendaftaran'], ['Menunggu ACC', 'pending', 'Menunggu Validasi']);
                    });
                ?>

                <?php if (empty($jadwalAktif)): ?>
                    <div class="bg-white p-10 rounded-[32px] border border-dashed border-slate-300 text-center">
                        <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-300 text-2xl">
                            <i class="fa-regular fa-calendar-xmark"></i>
                        </div>
                        <p class="text-sm font-bold text-slate-400">Belum ada jadwal aktif.</p>
                        <p class="text-xs text-slate-400 mt-1">Selesaikan pendaftaran Anda terlebih dahulu.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($jadwalAktif as $js): ?>
                        <?php 
                            $hariIndo = [
                                'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 
                                'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Minggu'
                            ];
                            $hariIni = $hariIndo[date('l')];
                            $hariBesok = $hariIndo[date('l', strtotime('+1 day'))];
                            
                            // Pecah string hari (misal "Senin - Selasa") menjadi array individual
                            $listHari = array_map('trim', explode('-', $js['hari']));
                        ?>
                        
                        <?php foreach ($listHari as $hariItem): ?>
                            <?php 
                                // Tentukan label berdasarkan hari saat ini
                                $labelStatus = "Sesi Belajar";
                                if ($hariItem == $hariIni) {
                                    $labelStatus = "Hari Ini";
                                } elseif ($hariItem == $hariBesok) {
                                    $labelStatus = "Besok";
                                }
                            ?>
                            <div class="bg-gradient-to-br from-blue-500 to-blue-600 p-5 rounded-2xl text-white shadow-lg shadow-blue-500/30">
                                <div class="flex items-center justify-between mb-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                                            <i class="fa-regular fa-calendar-check text-white text-lg"></i>
                                        </div>
                                        <div>
                                            <p class="text-[10px] text-blue-100 font-medium uppercase tracking-wider"><?= $labelStatus ?></p>
                                            <p class="text-sm font-bold"><?= esc($hariItem) ?></p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-[10px] text-blue-100 font-medium uppercase tracking-wider">Sesi Jam</p>
                                        <p class="text-sm font-bold"><?= isset($js['jam_mulai']) ? date('H:i', strtotime($js['jam_mulai'])) : '--:--' ?> - <?= isset($js['jam_selesai']) ? date('H:i', strtotime($js['jam_selesai'])) : '--:--' ?> WIB</p>
                                    </div>
                                </div>
                                <div class="pt-3 border-t border-white/10 flex justify-between items-center text-[10px]">
                                    <span class="font-bold bg-white/20 px-2 py-0.5 rounded"><?= esc($js['kategori_tingkat']) ?></span>
                                    <span class="opacity-80 italic">ID Pendaftaran: <?= $js['id_pendaftaran'] ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div class="bg-blue-600 p-6 rounded-[32px] text-white shadow-xl shadow-blue-500/20 relative overflow-hidden">
                <i class="fa-solid fa-circle-info absolute -right-4 -bottom-4 text-8xl text-white/10 rotate-12"></i>
                <h4 class="font-bold text-sm mb-2 relative">Catatan Penting</h4>
                <p class="text-[11px] leading-relaxed text-blue-100 relative">Harap hadir 10 menit sebelum sesi dimulai. Jika berhalangan hadir, silakan kabari pengajar melalui grup WhatsApp yang tersedia.</p>
            </div>
        </div>
    </div>

</body>
</html>