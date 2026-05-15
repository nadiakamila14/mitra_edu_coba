<?= $this->extend('Admin/navigasi') ?>
<?= $this->section('content') ?>

<div class="p-6 sm:ml-64 pt-28 bg-white min-h-screen">
    <div class="max-w-[1200px] mx-auto">
        <!-- Breadcrumb -->
        <nav class="mb-4">
            <ol class="flex items-center text-[10px] font-extrabold uppercase tracking-widest">
                <li><a href="/guru/absensi" class="text-[#31C5FF] hover:text-[#0086C7] transition-colors">Absensi</a></li>
                <li class="mx-3 text-slate-300"><i class="fa-solid fa-chevron-right text-[8px]"></i></li>
                <li class="text-slate-400">Input Absensi</li>
            </ol>
        </nav>

        <!-- Header -->
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-xl font-extrabold text-slate-800">Input Kehadiran Siswa</h1>
                <p class="text-xs text-slate-500 mt-1">Silahkan isi status kehadiran seluruh siswa di bawah ini.</p>
            </div>
        </div>

        <!-- Filter & Action Row -->
        <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-8">
            <div class="flex items-center bg-white border border-slate-100 rounded-2xl px-5 py-3 shadow-sm group focus-within:ring-2 focus-within:ring-[#31C5FF]/10 transition-all w-full md:w-fit">
                <i class="fa-regular fa-calendar-days text-[#31C5FF] mr-4 text-sm"></i>
                <div class="flex flex-col">
                    <label for="tanggal_picker" class="text-[9px] font-extrabold text-slate-400 uppercase tracking-widest leading-none mb-1">Tanggal Pertemuan</label>
                    <input type="date" id="tanggal_picker" name="tanggal_pertemuan" form="form-absensi" value="<?= $tanggal; ?>" 
                           class="text-sm font-bold text-slate-700 border-none p-0 focus:ring-0 cursor-pointer bg-transparent outline-none">
                </div>
            </div>

            <a href="/guru/absensi" class="w-full md:w-auto px-6 py-3.5 bg-slate-50 hover:bg-slate-100 text-slate-500 text-xs font-bold rounded-2xl transition-all flex items-center justify-center gap-2 border border-slate-100">
                <i class="fa-solid fa-arrow-left text-[10px]"></i>
                Kembali ke Daftar
            </a>
        </div>

        <!-- Form Absensi -->
        <form action="/guru/absensi/simpan" method="post" id="form-absensi">
            <?= csrf_field(); ?>
            <input type="hidden" name="id_jadwal" value="<?= $id_jadwal; ?>">

            <div class="bg-white rounded-[1.5rem] shadow-sm border border-slate-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-[#f9f9f9] border-b border-[#f9f9f9]/50">
                            <tr>
                                <th class="px-8 py-5 text-[10px] font-extrabold text-slate-800 uppercase tracking-widest text-center">No</th>
                                <th class="px-8 py-5 text-[10px] font-extrabold text-slate-800 uppercase tracking-widest">Siswa</th>
                                <th class="px-8 py-5 text-[10px] font-extrabold text-slate-800 uppercase tracking-widest">Program / Kelas</th>
                                <th class="px-8 py-5 text-[10px] font-extrabold text-slate-800 uppercase tracking-widest text-center">Status Kehadiran</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            <?php $no = 1; foreach ($siswa as $s) : ?>
                                <tr class="hover:bg-slate-50/50 transition-all group">
                                    <td class="px-8 py-6 text-center">
                                        <span class="text-xs font-extrabold text-slate-400"><?= $no++; ?></span>
                                    </td>
                                    <td class="px-8 py-6">
                                        <div>
                                            <span class="block font-extrabold text-slate-800 text-sm"><?= $s['nama_lengkap']; ?></span>
                                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-tight">Siswa Aktif</span>
                                        </div>
                                    </td>
                                    <td class="px-8 py-6">
                                        <div class="flex flex-col">
                                            <span class="px-3 py-1 bg-slate-100 text-slate-600 rounded-lg text-[10px] font-bold uppercase w-fit mb-1">
                                                <?= $s['nama_program']; ?>
                                            </span>
                                            <span class="text-[10px] font-bold text-slate-300">ID Detail: <?= $s['id_detail_jadwal']; ?></span>
                                        </div>
                                    </td>
                                    <td class="px-8 py-6">
                                        <input type="hidden" name="id_siswa[]" value="<?= $s['id_user']; ?>">
                                        <input type="hidden" name="id_detail_jadwal[]" value="<?= $s['id_detail_jadwal']; ?>">
                                        
                                        <div class="flex items-center justify-center gap-2">
                                            <!-- Hadir -->
                                            <label class="relative flex-1 max-w-[80px] cursor-pointer group/label">
                                                <input type="radio" name="status[<?= $s['id_user']; ?>]" value="Hadir" checked class="peer hidden">
                                                <div class="w-full py-2.5 rounded-xl border-2 border-slate-50 bg-slate-50 text-slate-400 text-[10px] font-extrabold text-center uppercase tracking-wider peer-checked:bg-emerald-500 peer-checked:text-white peer-checked:border-emerald-400 shadow-sm transition-all hover:bg-slate-100 peer-checked:shadow-emerald-200">Hadir</div>
                                            </label>
                                            <!-- Izin -->
                                            <label class="relative flex-1 max-w-[80px] cursor-pointer">
                                                <input type="radio" name="status[<?= $s['id_user']; ?>]" value="Izin" class="peer hidden">
                                                <div class="w-full py-2.5 rounded-xl border-2 border-slate-50 bg-slate-50 text-slate-400 text-[10px] font-extrabold text-center uppercase tracking-wider peer-checked:bg-amber-500 peer-checked:text-white peer-checked:border-amber-400 shadow-sm transition-all hover:bg-slate-100 peer-checked:shadow-amber-200">Izin</div>
                                            </label>
                                            <!-- Sakit -->
                                            <label class="relative flex-1 max-w-[80px] cursor-pointer">
                                                <input type="radio" name="status[<?= $s['id_user']; ?>]" value="Sakit" class="peer hidden">
                                                <div class="w-full py-2.5 rounded-xl border-2 border-slate-50 bg-slate-50 text-slate-400 text-[10px] font-extrabold text-center uppercase tracking-wider peer-checked:bg-indigo-500 peer-checked:text-white peer-checked:border-indigo-400 shadow-sm transition-all hover:bg-slate-100 peer-checked:shadow-indigo-200">Sakit</div>
                                            </label>
                                            <!-- Alpha -->
                                            <label class="relative flex-1 max-w-[80px] cursor-pointer">
                                                <input type="radio" name="status[<?= $s['id_user']; ?>]" value="Alpha" class="peer hidden">
                                                <div class="w-full py-2.5 rounded-xl border-2 border-slate-50 bg-slate-50 text-slate-400 text-[10px] font-extrabold text-center uppercase tracking-wider peer-checked:bg-rose-500 peer-checked:text-white peer-checked:border-rose-400 shadow-sm transition-all hover:bg-slate-100 peer-checked:shadow-rose-200">Alpha</div>
                                            </label>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-10 flex justify-end">
                <button type="submit" class="btn-gradient px-10 py-4 rounded-2xl font-extrabold text-sm text-white shadow-xl shadow-[#31C5FF]/30 transition-all hover:scale-[1.02] active:scale-[0.98] flex items-center gap-3">
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                    Simpan Seluruh Absensi
                </button>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
