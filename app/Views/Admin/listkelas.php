<?= $this->extend('Admin/navigasi') ?>
<?= $this->section('content') ?>

<div class="p-6 sm:ml-64 pt-28 bg-white min-h-screen">
    <div class="max-w-[1200px] mx-auto">
        
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-xl font-extrabold text-slate-800">Master Data Kelas</h1>
                <p class="text-xs text-slate-500">Kelola kategori tingkat, deskripsi, dan harga kelas.</p>
            </div>
        </div>

        <!-- Search & Button Section -->
        <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-8">
            <form action="" method="get" class="relative w-full md:w-96" onsubmit="return false;">
                <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 text-xs"></i>
                <input type="text" name="keyword" id="live-search" value="<?= esc($keyword ?? '') ?>"
                    class="w-full bg-white border border-slate-100 rounded-2xl pl-10 pr-4 py-3 text-sm focus:ring-2 focus:ring-[#31C5FF]/20 focus:border-[#31C5FF] transition-all outline-none"
                    placeholder="Cari tingkat atau deskripsi...">
            </form>

            <button data-modal-target="modal-tambah" data-modal-toggle="modal-tambah"
                class="btn-gradient px-6 py-3 rounded-2xl font-bold text-sm flex items-center justify-center gap-2 text-white shadow-lg shadow-[#31C5FF]/30">
                <i class="fa-solid fa-plus text-xs"></i> Tambah Data Kelas
            </button>
        </div>

        <!-- Tabel -->
        <div id="ajax-table-wrapper" class="bg-white rounded-[1rem] shadow-sm border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-[#f9f9f9] border-b border-[#f9f9f9]/50">
                        <tr>
                            <th class="px-8 py-4 text-[12px] font-bold text-slate-800 uppercase">Tingkat</th>
                            <th class="px-6 py-4 text-[12px] font-bold text-slate-800 uppercase">Deskripsi</th>
                            <th class="px-6 py-4 text-[12px] font-bold text-slate-800 uppercase text-center">Harga</th>
                            <th class="px-6 py-4 text-[12px] font-bold text-slate-800 uppercase text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <?php if(!empty($kelas)): foreach($kelas as $row): ?>
                        <tr class="hover:bg-slate-50/20 transition-colors">
                            <td class="px-8 py-5">
                                <span class="px-3 py-1 bg-blue-50 text-blue-600 rounded-lg text-[11px] font-bold uppercase tracking-wider">
                                    <?= esc($row['kategori_tingkat']) ?>
                                </span>
                            </td>
                            <td class="px-6 py-5 text-slate-500 text-sm italic"><?= esc($row['deskripsi']) ?></td>
                            <td class="px-6 py-5 text-center font-bold text-slate-700 text-sm">
                                Rp <?= number_format($row['harga_kelas'], 0, ',', '.') ?>
                            </td>
                            <td class="px-6 py-5 text-center">
                                <div class="flex justify-center gap-4">
                                    <button type="button" class="btn-edit-kelas text-[#31C5FF]"
                                        data-kelas='<?= json_encode($row) ?>'>
                                        <i class="fa-regular fa-pen-to-square text-lg"></i>
                                    </button>
                                    <a href="<?= base_url('admin/kelas/delete/'.$row['id_kelas']) ?>" 
                                       class="btn-hapus text-red-300 hover:text-red-400 transition-colors">
                                        <i class="fa-regular fa-trash-can text-lg"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; else: ?>
                        <tr>
                            <td colspan="4" class="px-6 py-20">
                                <div class="flex flex-col items-center justify-center">
                                    <img src="<?= base_url('asset/image/empty state.svg') ?>" alt="Empty State" class="w-48 h-auto mb-6">
                                    <p class="text-slate-400 text-sm md:text-base text-center font-medium leading-relaxed">
                                        Belum ada informasi yang bisa ditampilkan.<br>
                                        Tambahkan data agar sistem dapat mulai bekerja.
                                    </p>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="p-8 border-t border-slate-50 flex justify-between items-center">
                <span class="text-[12px] text-slate-400">Total: <?= count($kelas) ?> Entries</span>
                <div class="flex items-center gap-1">
                    <?= $pager->links('kelas_group', 'default_full') ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div id="modal-tambah" tabindex="-1" aria-hidden="true" class="hidden fixed top-0 left-0 right-0 z-[70] w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-modal md:h-full bg-slate-900/40 backdrop-blur-sm">
    <div class="relative w-full h-full max-w-lg md:h-auto">
        <div class="relative bg-white rounded-[2rem] shadow-sm p-10 border border-slate-50">
            <h3 class="text-lg font-extrabold text-slate-800 mb-6">Tambah Data Kelas</h3>
            <form action="<?= base_url('admin/kelas/store') ?>" method="post" class="space-y-5">
                <?= csrf_field() ?>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Kategori Tingkat <span class="text-red-400">*</span></label>
                    <input type="text" name="kategori_tingkat" class="w-full bg-[#F4F9FF] border-none rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#31C5FF]/20" placeholder="Contoh: SMA Kelas 12" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Deskripsi <span class="text-red-400">*</span></label>
                    <textarea name="deskripsi" rows="3" class="w-full bg-[#F4F9FF] border-none rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#31C5FF]/20 resize-none" placeholder="Masukkan deskripsi singkat kelas" required></textarea>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Harga Kelas (Rp) <span class="text-red-400">*</span></label>
                    <input type="number" name="harga_kelas" class="w-full bg-[#F4F9FF] border-none rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#31C5FF]/20" placeholder="Contoh: 500000" required>
                </div>
                <div class="mt-6 flex gap-4">
                    <button type="button" data-modal-hide="modal-tambah" class="flex-1 py-3 border border-slate-100 text-slate-400 rounded-xl font-bold text-sm hover:bg-slate-50 transition-colors">Batal</button>
                    <button type="submit" class="btn-gradient flex-[2] py-3 rounded-xl font-bold text-sm text-white shadow-lg shadow-[#31C5FF]/20">Simpan Kelas</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div id="modal-edit" tabindex="-1" aria-hidden="true" class="hidden fixed top-0 left-0 right-0 z-[70] w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-modal md:h-full bg-slate-900/40 backdrop-blur-sm">
    <div class="relative w-full h-full max-w-lg md:h-auto">
        <div class="relative bg-white rounded-[2rem] shadow-sm p-10 border border-slate-50">
            <h3 class="text-lg font-extrabold text-slate-800 mb-6">Edit Data Kelas</h3>
            <form id="form-edit-kelas" action="" method="post" class="space-y-5">
                <?= csrf_field() ?>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Kategori Tingkat <span class="text-red-400">*</span></label>
                    <input type="text" name="kategori_tingkat" id="edit_kategori" class="w-full bg-[#F4F9FF] border-none rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#31C5FF]/20" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Deskripsi <span class="text-red-400">*</span></label>
                    <textarea name="deskripsi" id="edit_deskripsi" rows="3" class="w-full bg-[#F4F9FF] border-none rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#31C5FF]/20 resize-none" required></textarea>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Harga Kelas (Rp) <span class="text-red-400">*</span></label>
                    <input type="number" name="harga_kelas" id="edit_harga" class="w-full bg-[#F4F9FF] border-none rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#31C5FF]/20" required>
                </div>
                <div class="mt-6 flex gap-4">
                    <button type="button" data-modal-hide="modal-edit" class="flex-1 py-3 border border-slate-100 text-slate-400 rounded-xl font-bold text-sm hover:bg-slate-50 transition-colors">Batal</button>
                    <button type="submit" class="btn-gradient flex-[2] py-3 rounded-xl font-bold text-sm text-white shadow-lg shadow-[#31C5FF]/20">Update Kelas</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>const API_URL = "<?= base_url('admin/kelas') ?>";</script>
<script src="<?= base_url('asset/javascript/script.js') ?>"></script>

<?= $this->endSection() ?>