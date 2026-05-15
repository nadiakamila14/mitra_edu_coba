<?= $this->extend('Admin/navigasi') ?>
<?= $this->section('content') ?>

<div class="p-6 sm:ml-64 pt-28 bg-white min-h-screen">
    <div class="max-w-[1200px] mx-auto">
        <!-- Breadcrumb -->
        <nav class="mb-4">
            <ol class="flex items-center text-[10px] font-extrabold uppercase tracking-widest">
                <li><a href="<?= base_url('admin/listdata') ?>" class="text-[#31C5FF] hover:text-[#0086C7] transition-colors">Dashboard</a></li>
                <li class="mx-3 text-slate-300"><i class="fa-solid fa-chevron-right text-[8px]"></i></li>
                <li class="text-slate-400">Report Absensi</li>
            </ol>
        </nav>

        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
            <div>
                <h1 class="text-xl font-extrabold text-slate-800">Rekapitulasi Absensi Bulanan</h1>
                <p class="text-xs text-slate-500 mt-1">Laporan kehadiran siswa berdasarkan periode dan kategori tingkat.</p>
            </div>
            <div class="flex items-center gap-3">
                <button onclick="window.print()" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition-all flex items-center gap-2">
                    <i class="fa-solid fa-print"></i>
                    Cetak PDF
                </button>
                <a href="<?= base_url('admin/report/absensi/excel?' . http_build_query($_GET)) ?>" class="px-5 py-2.5 bg-emerald-50 text-emerald-600 hover:bg-emerald-100 text-xs font-bold rounded-xl transition-all flex items-center gap-2">
                    <i class="fa-solid fa-file-excel"></i>
                    Ekspor Excel
                </a>
            </div>
        </div>

        <!-- Filter Row -->
        <form action="" method="get" class="bg-white border border-slate-100 rounded-[1.5rem] p-6 mb-8 shadow-sm">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 items-end">
                <div>
                    <label class="block text-[9px] font-extrabold text-slate-400 uppercase tracking-widest mb-2">Pilih Bulan</label>
                    <select name="bulan" class="w-full bg-slate-50 border-none rounded-xl px-4 py-3 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-[#31C5FF]/20">
                        <?php 
                        $months = [
                            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
                            '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
                            '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
                        ];
                        foreach ($months as $val => $label) : ?>
                            <option value="<?= $val ?>" <?= $bulan == $val ? 'selected' : '' ?>><?= $label ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-[9px] font-extrabold text-slate-400 uppercase tracking-widest mb-2">Pilih Tahun</label>
                    <select name="tahun" class="w-full bg-slate-50 border-none rounded-xl px-4 py-3 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-[#31C5FF]/20">
                        <?php for ($y = date('Y'); $y >= 2024; $y--) : ?>
                            <option value="<?= $y ?>" <?= $tahun == $y ? 'selected' : '' ?>><?= $y ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-[9px] font-extrabold text-slate-400 uppercase tracking-widest mb-2">Kategori Tingkat</label>
                    <select name="kategori" class="w-full bg-slate-50 border-none rounded-xl px-4 py-3 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-[#31C5FF]/20">
                        <option value="">Semua Kategori</option>
                        <?php foreach ($listKategori as $kat) : ?>
                            <option value="<?= $kat['kategori_tingkat'] ?>" <?= $sel_kategori == $kat['kategori_tingkat'] ? 'selected' : '' ?>><?= $kat['kategori_tingkat'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn-gradient w-full py-3 rounded-xl font-bold text-sm text-white shadow-lg shadow-[#31C5FF]/20">
                    <i class="fa-solid fa-magnifying-glass mr-2"></i>
                    Tampilkan Data
                </button>
            </div>
        </form>

        <!-- Result Table -->
        <div class="bg-white rounded-[1.5rem] shadow-sm border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-[#f9f9f9] border-b border-[#f9f9f9]/50">
                        <tr>
                            <th class="px-8 py-5 text-[10px] font-extrabold text-slate-800 uppercase tracking-widest text-center">No</th>
                            <th class="px-8 py-5 text-[10px] font-extrabold text-slate-800 uppercase tracking-widest">Siswa</th>
                            <th class="px-8 py-5 text-[10px] font-extrabold text-slate-800 uppercase tracking-widest">Kategori</th>
                            <th class="px-4 py-5 text-[10px] font-extrabold text-emerald-600 uppercase tracking-widest text-center">Hadir</th>
                            <th class="px-4 py-5 text-[10px] font-extrabold text-amber-600 uppercase tracking-widest text-center">Izin</th>
                            <th class="px-4 py-5 text-[10px] font-extrabold text-indigo-600 uppercase tracking-widest text-center">Sakit</th>
                            <th class="px-4 py-5 text-[10px] font-extrabold text-rose-600 uppercase tracking-widest text-center">Alpha</th>
                            <th class="px-8 py-5 text-[10px] font-extrabold text-slate-400 uppercase tracking-widest text-center">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <?php if (!empty($rekap)) : ?>
                            <?php $no = 1; foreach ($rekap as $r) : ?>
                                <tr class="hover:bg-slate-50/50 transition-all">
                                    <td class="px-8 py-5 text-center text-xs font-bold text-slate-400"><?= $no++ ?></td>
                                    <td class="px-8 py-5 text-sm font-extrabold text-slate-700"><?= $r['nama_lengkap'] ?></td>
                                    <td class="px-8 py-5">
                                        <span class="px-3 py-1 bg-blue-50 text-blue-600 rounded-lg text-[10px] font-bold uppercase">
                                            <?= $r['kategori_tingkat'] ?>
                                        </span>
                                    </td>
                                    <td class="px-4 py-5 text-center">
                                        <span class="text-sm font-bold text-emerald-600"><?= $r['total_hadir'] ?></span>
                                    </td>
                                    <td class="px-4 py-5 text-center">
                                        <span class="text-sm font-bold text-amber-600"><?= $r['total_izin'] ?></span>
                                    </td>
                                    <td class="px-4 py-5 text-center">
                                        <span class="text-sm font-bold text-indigo-600"><?= $r['total_sakit'] ?></span>
                                    </td>
                                    <td class="px-4 py-5 text-center">
                                        <span class="text-sm font-bold text-rose-600"><?= $r['total_alpha'] ?></span>
                                    </td>
                                    <td class="px-8 py-5 text-center">
                                        <span class="text-xs font-extrabold text-slate-700 bg-slate-100 px-3 py-1 rounded-full"><?= $r['total_pertemuan'] ?></span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="8" class="px-8 py-20 text-center">
                                    <div class="flex flex-col items-center">
                                        <i class="fa-regular fa-folder-open text-4xl text-slate-200 mb-4"></i>
                                        <p class="text-slate-400 text-sm font-bold">Tidak ada data absensi untuk periode ini.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    /* Paksa warna hitam putih */
    * {
        color: black !important;
        background-color: transparent !important;
        box-shadow: none !important;
        text-shadow: none !important;
    }

    /* Sembunyikan Sidebar, Navigasi, Form Filter, dan Button Action */
    aside, nav, form, button, .flex.items-center.gap-3 { 
        display: none !important; 
    }
    
    /* Reset layout utama */
    .sm\:ml-64 { margin-left: 0 !important; }
    .p-6 { padding: 0 !important; }
    .pt-28 { padding-top: 0 !important; }
    main { padding-top: 0 !important; }
    
    /* Pastikan container content terlihat */
    .min-h-screen { min-height: 0 !important; }
    .max-w-\[1200px\] { max-width: 100% !important; width: 100% !important; }
    
    /* Reset wrapper tabel agar tidak memotong border di pojok */
    .bg-white.rounded-\[1\.5rem\].shadow-sm.border.border-slate-100.overflow-hidden {
        border-radius: 0 !important;
        overflow: visible !important;
        border: none !important;
        box-shadow: none !important;
    }
    
    /* Gaya tabel untuk cetak hitam putih */
    table { 
        width: 100% !important; 
        border-collapse: collapse !important; 
        border: 1.5px solid black !important;
    }
    th, td { 
        border: 1px solid black !important; 
        padding: 10px 8px !important;
        background: none !important;
    }
    th {
        text-transform: uppercase;
        font-size: 10px !important;
    }
    
    /* Reset gaya badge/status agar hanya teks hitam */
    .bg-blue-50, .bg-slate-100, .bg-slate-50, .bg-emerald-50, .bg-amber-50, .bg-indigo-50, .bg-rose-50 {
        background: none !important;
        border: none !important;
        padding: 0 !important;
    }
}
</style>

<?= $this->endSection() ?>
