<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Riwayat Kehadiran - Mitra Edu Center</title>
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
            <h1 class="text-lg font-extrabold text-slate-800 tracking-tight">Riwayat Kehadiran</h1>
        </nav>

        <div class="px-6 py-4 space-y-6">
            <!-- Summary Section -->
            <div class="bg-white p-6 rounded-[32px] border border-slate-100 shadow-sm">
                <h4 class="font-extrabold text-sm mb-4">Statistik Kehadiran</h4>
                <div class="grid grid-cols-3 gap-2 text-center">
                    <div class="bg-green-50 p-3 rounded-2xl">
                        <p class="text-xs text-green-600 font-bold">Hadir</p>
                        <p class="text-lg font-extrabold text-green-700"><?= count(array_filter($absensi, fn($a) => $a['status_kehadiran'] == 'Hadir')) ?></p>
                    </div>
                    <div class="bg-yellow-50 p-3 rounded-2xl">
                        <p class="text-xs text-yellow-600 font-bold">Izin</p>
                        <p class="text-lg font-extrabold text-yellow-700"><?= count(array_filter($absensi, fn($a) => in_array($a['status_kehadiran'], ['Izin', 'Sakit']))) ?></p>
                    </div>
                    <div class="bg-red-50 p-3 rounded-2xl">
                        <p class="text-xs text-red-600 font-bold">Alfa</p>
                        <p class="text-lg font-extrabold text-red-700"><?= count(array_filter($absensi, fn($a) => $a['status_kehadiran'] == 'Alfa')) ?></p>
                    </div>
                </div>
            </div>
            
            <div class="space-y-3">
                <?php if (empty($absensi)): ?>
                    <div class="bg-white p-10 rounded-[32px] border border-dashed border-slate-300 text-center">
                        <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-300 text-2xl">
                            <i class="fa-solid fa-calendar-xmark"></i>
                        </div>
                        <p class="text-sm font-bold text-slate-400">Belum ada riwayat absen.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($absensi as $ab): ?>
                        <?php
                            $hariIndo = ['Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Minggu'];
                            $bulanIndo = ['Jan' => 'Jan', 'Feb' => 'Feb', 'Mar' => 'Mar', 'Apr' => 'Apr', 'May' => 'Mei', 'Jun' => 'Jun', 'Jul' => 'Jul', 'Aug' => 'Agu', 'Sep' => 'Sep', 'Oct' => 'Okt', 'Nov' => 'Nov', 'Dec' => 'Des'];
                            
                            $namaHari = $hariIndo[date('l', strtotime($ab['tanggal_pertemuan']))];
                            $tglAngka = date('d', strtotime($ab['tanggal_pertemuan']));
                            $blnSingkat = $bulanIndo[date('M', strtotime($ab['tanggal_pertemuan']))];
                            $tglDisplay = $tglAngka . ' ' . $blnSingkat;
                            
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
                            <div class="text-right">
                                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Program</p>
                                <p class="text-[10px] text-slate-600 font-medium"><?= esc($ab['kategori_tingkat']) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

</body>
</html>