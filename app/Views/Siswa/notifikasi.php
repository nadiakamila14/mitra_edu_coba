<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Notifikasi - Mitra Edu Center</title>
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
            <h1 class="text-lg font-extrabold text-slate-800 tracking-tight">Notifikasi</h1>
        </nav>

        <div class="px-6 py-4">
            <div class="space-y-4">
                <?php if (empty($notifikasi)): ?>
                    <div class="text-center py-20">
                        <div class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-300 text-3xl">
                            <i class="fa-solid fa-bell-slash"></i>
                        </div>
                        <p class="text-sm font-bold text-slate-400">Belum ada notifikasi.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($notifikasi as $n): ?>
                        <?php 
                            $barColor = 'bg-blue-500';
                            if($n['tipe'] == 'success') {
                                $barColor = 'bg-green-500';
                            } elseif($n['tipe'] == 'warning') {
                                $barColor = 'bg-yellow-400';
                            }
                        ?>
                        <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm relative overflow-hidden transition-all active:scale-[0.98]">
                            <div class="absolute top-0 left-0 w-1 h-full <?= $barColor ?>"></div>
                            <div class="pl-2">
                                <div class="flex justify-between items-start mb-1">
                                    <h3 class="text-sm font-extrabold text-slate-800"><?= $n['judul'] ?></h3>
                                    <span class="text-[10px] text-slate-400 font-medium"><?= date('d M', strtotime($n['waktu'])) ?></span>
                                </div>
                                <p class="text-xs text-slate-500 leading-relaxed"><?= $n['pesan'] ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <!-- Contoh Notifikasi Lainnya (Statis/Announcement) -->
                    <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm relative overflow-hidden transition-all active:scale-[0.98]">
                        <div class="absolute top-0 left-0 w-1 h-full bg-purple-500"></div>
                        <div class="pl-2">
                            <div class="flex justify-between items-start mb-1">
                                <h3 class="text-sm font-extrabold text-slate-800">Pengumuman Libur</h3>
                                <span class="text-[10px] text-slate-400 font-medium">Hari ini</span>
                            </div>
                            <p class="text-xs text-slate-500 leading-relaxed">Halo Mitra Muda! Kegiatan belajar mengajar akan diliburkan pada tanggal merah nasional besok.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Mark all as read button -->
            <?php if (!empty($notifikasi)): ?>
                <div class="mt-8">
                    <button class="w-full py-3 text-xs font-bold text-slate-400 hover:text-blue-500 transition-colors">
                        Tandai semua telah dibaca
                    </button>
                </div>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>