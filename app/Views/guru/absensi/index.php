<?= $this->extend('Admin/navigasi') ?>
<?= $this->section('content') ?>

<div class="p-6 sm:ml-64 pt-28 bg-white min-h-screen">
    <div class="max-w-[1200px] mx-auto">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
            <div>
                <h1 class="text-xl font-extrabold text-slate-800">Daftar Jadwal Mengajar</h1>
                <p class="text-xs text-slate-500 mt-1">Pilih jadwal untuk melakukan absensi siswa.</p>
            </div>
            <div class="bg-white px-4 py-3 rounded-2xl shadow-sm border border-slate-100 flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center text-[#31C5FF]">
                    <i class="fa-regular fa-calendar-check text-lg"></i>
                </div>
                <div>
                    <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest block">Hari Ini</span>
                    <span class="text-sm font-bold text-slate-700"><?= date('l, d F Y') ?></span>
                </div>
            </div>
        </div>

        <?php if (session()->getFlashdata('success')) : ?>
            <div class="mb-6 p-4 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-2xl shadow-sm flex items-center">
                <i class="fa-solid fa-circle-check mr-3 text-emerald-500"></i>
                <span class="text-sm font-bold"><?= session()->getFlashdata('success') ?></span>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')) : ?>
            <div class="mb-6 p-4 bg-rose-50 border border-rose-100 text-rose-700 rounded-2xl shadow-sm flex items-center">
                <i class="fa-solid fa-circle-exclamation mr-3 text-rose-500"></i>
                <span class="text-sm font-bold"><?= session()->getFlashdata('error') ?></span>
            </div>
        <?php endif; ?>

        <!-- Grid Jadwal -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php if (!empty($jadwal)) : ?>
                <?php foreach ($jadwal as $j) : ?>
                    <div class="bg-white rounded-[1.5rem] shadow-sm border border-slate-100 overflow-hidden hover:shadow-md hover:border-[#31C5FF]/30 transition-all duration-300 group">
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-6">
                                <span class="px-3 py-1 bg-blue-50 text-blue-600 rounded-lg text-[10px] font-bold uppercase tracking-wider">
                                    <?= $j['jenis_paket'] ?>
                                </span>
                                <span class="text-[10px] font-bold text-slate-300 uppercase">ID: <?= $j['id_jadwal'] ?></span>
                            </div>
                            
                            <h3 class="text-lg font-extrabold text-slate-800 mb-2 group-hover:text-[#31C5FF] transition-colors"><?= $j['hari'] ?></h3>
                            <div class="flex items-center text-slate-500 text-sm mb-6 bg-slate-50 w-fit px-3 py-1.5 rounded-xl border border-slate-100">
                                <i class="fa-regular fa-clock mr-2 text-[#31C5FF]"></i>
                                <span class="font-bold text-xs"><?= date('H:i', strtotime($j['jam_mulai'])) ?> - <?= date('H:i', strtotime($j['jam_selesai'])) ?></span>
                            </div>

                            <div class="flex items-center justify-between pt-6 border-t border-slate-50">
                                <div class="flex flex-col">
                                    <span class="text-[10px] text-slate-400 uppercase font-extrabold tracking-widest">Kapasitas</span>
                                    <span class="text-sm font-extrabold text-slate-700"><?= $j['kuota_slot'] ?> <span class="text-[10px] text-slate-400 font-bold ml-1">Siswa</span></span>
                                </div>
                                <a href="/guru/absensi/input/<?= $j['id_jadwal'] ?>" 
                                   class="btn-gradient px-5 py-2.5 rounded-xl font-bold text-xs flex items-center justify-center gap-2 text-white shadow-lg shadow-[#31C5FF]/20 hover:scale-[1.02] transition-all">
                                    Input Absensi
                                    <i class="fa-solid fa-arrow-right-long text-[10px]"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <div class="col-span-full bg-white p-16 rounded-[2rem] border border-dashed border-slate-200 flex flex-col items-center justify-center text-center">
                    <div class="w-20 h-20 bg-slate-50 rounded-3xl flex items-center justify-center mb-6 text-slate-300">
                        <i class="fa-regular fa-calendar-xmark text-3xl"></i>
                    </div>
                    <h3 class="text-lg font-extrabold text-slate-800">Tidak Ada Jadwal</h3>
                    <p class="text-xs text-slate-500 max-w-xs mx-auto leading-relaxed">Anda belum memiliki jadwal mengajar yang terdaftar saat ini. Silahkan hubungi admin untuk informasi lebih lanjut.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
