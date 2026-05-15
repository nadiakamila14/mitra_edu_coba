<?= $this->extend('Admin/navigasi') ?>
<?= $this->section('content') ?>

<div class="p-6 sm:ml-64 pt-28 bg-white min-h-screen">
    <div class="max-w-[1200px] mx-auto">
        
        <div class="mb-8">
            <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">RINGKASAN SISTEM</h1>
            <p class="text-xs text-slate-500 mt-1 font-medium uppercase tracking-widest">Selamat Datang, Super Admin</p>
        </div>

        <!-- Demography Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
            <!-- Card Admin -->
            <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm flex items-center gap-5">
                <div class="w-14 h-14 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-500 text-xl">
                    <i class="fa-solid fa-user-shield"></i>
                </div>
                <div>
                    <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest">Admin</p>
                    <h3 class="text-2xl font-extrabold text-slate-800"><?= $count_admin ?></h3>
                </div>
            </div>

            <!-- Card Siswa -->
            <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm flex items-center gap-5">
                <div class="w-14 h-14 rounded-2xl bg-green-50 flex items-center justify-center text-green-500 text-xl">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <div>
                    <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest">Siswa</p>
                    <h3 class="text-2xl font-extrabold text-slate-800"><?= $count_siswa ?></h3>
                </div>
            </div>

            <!-- Card Guru -->
            <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm flex items-center gap-5">
                <div class="w-14 h-14 rounded-2xl bg-orange-50 flex items-center justify-center text-orange-500 text-xl">
                    <i class="fa-solid fa-chalkboard-user"></i>
                </div>
                <div>
                    <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest">Guru</p>
                    <h3 class="text-2xl font-extrabold text-slate-800"><?= $count_teacher ?></h3>
                </div>
            </div>

            <!-- Card Kelas -->
            <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm flex items-center gap-5">
                <div class="w-14 h-14 rounded-2xl bg-purple-50 flex items-center justify-center text-purple-500 text-xl">
                    <i class="fa-solid fa-building"></i>
                </div>
                <div>
                    <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest">Kelas</p>
                    <h3 class="text-2xl font-extrabold text-slate-800"><?= $count_kelas ?></h3>
                </div>
            </div>
        </div>

        <!-- Content Grid Below -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Left: Pendaftaran Terbaru -->
            <div class="lg:col-span-2 space-y-6">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold text-slate-800">Pendaftaran Terbaru</h2>
                    <span class="px-3 py-1 bg-yellow-50 text-yellow-600 rounded-full text-[10px] font-bold"><?= $pending_pendaftaran ?> Menunggu ACC</span>
                </div>
                
                <div class="bg-white border border-slate-100 rounded-[2rem] overflow-hidden shadow-sm">
                    <table class="w-full text-left">
                        <thead class="bg-slate-50 border-b border-slate-100">
                            <tr>
                                <th class="px-6 py-4 text-[11px] font-extrabold text-slate-400 uppercase">Siswa</th>
                                <th class="px-6 py-4 text-[11px] font-extrabold text-slate-400 uppercase">Program</th>
                                <th class="px-6 py-4 text-[11px] font-extrabold text-slate-400 uppercase text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            <?php if(!empty($recent_pendaftaran)): foreach($recent_pendaftaran as $rp): ?>
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4">
                                    <p class="text-sm font-bold text-slate-700"><?= esc($rp['nama_lengkap']) ?></p>
                                    <p class="text-[10px] text-slate-400"><?= date('d M Y', strtotime($rp['tanggal_daftar'])) ?></p>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-500 font-medium"><?= esc($rp['kategori_tingkat']) ?></td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-3 py-1 <?= ($rp['status_pendaftaran'] == 'Aktif') ? 'bg-green-50 text-green-600' : 'bg-yellow-50 text-yellow-600' ?> rounded-full text-[10px] font-extrabold">
                                        <?= strtoupper($rp['status_pendaftaran']) ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; else: ?>
                            <tr><td colspan="3" class="p-10 text-center text-slate-400 text-xs">Belum ada pendaftaran masuk.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Right: Aksi Cepat -->
            <div class="space-y-6">
                <h2 class="text-lg font-bold text-slate-800">Aksi Cepat</h2>
                <div class="bg-slate-50 p-8 rounded-[2.5rem] border border-slate-100 space-y-4">
                    <a href="<?= base_url('admin/jadwal') ?>" class="flex items-center gap-4 p-4 bg-white rounded-2xl border border-slate-100 hover:border-brand-light transition-all group">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-500 flex items-center justify-center group-hover:bg-brand-light group-hover:text-white transition-all">
                            <i class="fa-solid fa-calendar-plus"></i>
                        </div>
                        <span class="text-sm font-bold text-slate-600">Atur Jadwal Baru</span>
                    </a>
                    <a href="<?= base_url('admin/listdata') ?>" class="flex items-center gap-4 p-4 bg-white rounded-2xl border border-slate-100 hover:border-brand-light transition-all group">
                        <div class="w-10 h-10 rounded-xl bg-green-50 text-green-500 flex items-center justify-center group-hover:bg-green-500 group-hover:text-white transition-all">
                            <i class="fa-solid fa-user-plus"></i>
                        </div>
                        <span class="text-sm font-bold text-slate-600">Tambah Akun Admin</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>