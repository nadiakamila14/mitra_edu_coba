<?= $this->extend('admin/navigasi') ?>
<?= $this->section('content') ?>

<div class="p-6 sm:ml-64 pt-28 bg-white min-h-screen">
    <div class="max-w-[1200px] mx-auto">
        
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-xl font-extrabold text-slate-800">Master Data Testimoni</h1>
                <p class="text-xs text-slate-500">Kelola cerita sukses dan testimoni siswa.</p>
            </div>
        </div>

        <!-- Search & Button Section -->
        <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-8">
            <form action="" method="get" class="relative w-full md:w-96" onsubmit="return false;">
                <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 text-xs"></i>
                <input type="text" name="keyword" id="live-search" value="<?= esc($keyword ?? '') ?>"
                    class="w-full bg-white border border-slate-100 rounded-2xl pl-10 pr-4 py-3 text-sm focus:ring-2 focus:ring-[#31C5FF]/20 focus:border-[#31C5FF] transition-all outline-none"
                    placeholder="Cari nama, universitas, atau sekolah...">
            </form>

            <button data-modal-target="modal-tambah" data-modal-toggle="modal-tambah"
                class="btn-gradient px-6 py-3 rounded-2xl font-bold text-sm flex items-center justify-center gap-2 text-white shadow-lg shadow-[#31C5FF]/30">
                <i class="fa-solid fa-plus text-xs"></i> Tambah Testimoni
            </button>
        </div>

        <!-- Tabel -->
        <div id="ajax-table-wrapper" class="bg-white rounded-[1rem] shadow-sm border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-[#f9f9f9] border-b border-[#f9f9f9]/50">
                        <tr>
                            <th class="px-8 py-4 text-[12px] font-bold text-slate-800 uppercase">Nama</th>
                            <th class="px-6 py-4 text-[12px] font-bold text-slate-800 uppercase">Universitas</th>
                            <th class="px-6 py-4 text-[12px] font-bold text-slate-800 uppercase">Jurusan</th>
                            <th class="px-6 py-4 text-[12px] font-bold text-slate-800 uppercase">Asal Sekolah</th>
                            <th class="px-6 py-4 text-[12px] font-bold text-slate-800 uppercase">Deskripsi</th>
                            <th class="px-6 py-4 text-[12px] font-bold text-slate-800 uppercase text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <?php if(!empty($testimoni)): foreach($testimoni as $row): ?>
                        <tr class="hover:bg-slate-50/20 transition-colors">
                            <td class="px-8 py-5">
                                <p class="text-slate-700 text-sm font-bold"><?= esc($row['nama']) ?></p>
                            </td>
                            <td class="px-6 py-5 text-slate-700 text-sm"><?= esc($row['universitas']) ?></td>
                            <td class="px-6 py-5 text-slate-700 text-sm"><?= esc($row['jurusan']) ?></td>
                            <td class="px-6 py-5 text-slate-700 text-sm"><?= esc($row['asal_school'] ?? $row['asal_sekolah']) ?></td>
                            <td class="px-6 py-5 text-slate-500 text-sm italic max-w-xs">
                                <p class="truncate"><?= esc($row['deskripsi']) ?></p>
                            </td>
                            <td class="px-6 py-5 text-center">
                                <div class="flex justify-center gap-4">
                                    <button type="button" class="btn-edit-testimoni text-[#31C5FF]"
                                        data-testimoni='<?= json_encode($row) ?>'>
                                        <i class="fa-regular fa-pen-to-square text-lg"></i>
                                    </button>
                                    <a href="<?= base_url('admin/testimoni/delete/'.$row['id_testimoni']) ?>" 
                                       class="btn-hapus text-red-300 hover:text-red-400 transition-colors">
                                        <i class="fa-regular fa-trash-can text-lg"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; else: ?>
                        <tr>
                            <td colspan="6" class="px-6 py-20">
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

            <!-- UI Pagination Kustom (Tanpa File Tambahan) -->
            <div class="p-8 border-t border-slate-50 flex justify-between items-center">
                <span class="text-[12px] text-slate-400">Menampilkan  ( <?= $pager->getTotal('testimoni_group') ?> )  Entries</span>
                
                <div class="flex items-center gap-1">
                    <?php 
                        $pagerDetails = $pager->getDetails('testimoni_group'); 
                        if (empty($pagerDetails['links']) && $pager->getTotal('testimoni_group') > 0) : 
                    ?>
                        <button class="w-8 h-8 flex items-center justify-center rounded-lg font-bold text-[10px] bg-[#31C5FF] text-white shadow-lg">1</button>
                    <?php elseif (!empty($pagerDetails['links'])) : ?>
                        <?php if ($pagerDetails['previous']) : ?>
                            <a href="<?= $pagerDetails['previous'] ?>" class="w-8 h-8 flex items-center justify-center bg-white border border-slate-200 rounded-lg text-slate-400 hover:bg-slate-50 transition-all">
                                <i class="fa-solid fa-chevron-left text-[10px]"></i>
                            </a>
                        <?php endif ?>

                        <?php foreach ($pagerDetails['links'] as $link) : ?>
                            <a href="<?= $link['uri'] ?>" 
                               class="w-8 h-8 flex items-center justify-center rounded-lg font-bold text-[10px] transition-all <?= $link['active'] ? 'bg-[#31C5FF] text-white shadow-lg shadow-[#31C5FF]/20' : 'bg-white border border-slate-200 text-slate-400 hover:bg-slate-50' ?>">
                                <?= $link['title'] ?>
                            </a>
                        <?php endforeach ?>

                        <?php if ($pagerDetails['next']) : ?>
                            <a href="<?= $pagerDetails['next'] ?>" class="w-8 h-8 flex items-center justify-center bg-white border border-slate-200 rounded-lg text-slate-400 hover:bg-slate-50 transition-all">
                                <i class="fa-solid fa-chevron-right text-[10px]"></i>
                            </a>
                        <?php endif ?>
                    <?php endif ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div id="modal-tambah" tabindex="-1" aria-hidden="true" class="hidden fixed top-0 left-0 right-0 z-[70] w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-modal md:h-full bg-slate-900/40 backdrop-blur-sm">
    <div class="relative w-full h-full max-w-lg md:h-auto">
        <div class="relative bg-white rounded-[1rem] shadow-xl p-10 border border-slate-50">
            <div class="flex justify-between items-start mb-8">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl border border-slate-200 flex items-center justify-center text-[#31C5FF] text-2xl">
                        <i class="fa-regular fa-comment-dots"></i>
                    </div>
                    <div>
                        <h3 class="text-md font-semibold text-slate-800">Tambah Testimoni</h3>
                        <p class="text-xs text-slate-400">Silakan isi semua data dengan lengkap</p>
                    </div>
                </div>
            </div>
            <form action="<?= base_url('admin/testimoni/store') ?>" method="post" class="space-y-4">
                <?= csrf_field() ?>
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Nama Lengkap <span class="text-red-400">*</span></label>
                        <input type="text" name="nama" class="w-full bg-[#F4F9FF] border-none rounded-xl px-4 py-3 text-sm" placeholder="Contoh: Indah Perwitasari" required>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Universitas <span class="text-red-400">*</span></label>
                        <input type="text" name="universitas" class="w-full bg-[#F4F9FF] border-none rounded-xl px-4 py-3 text-sm" placeholder="Contoh: IPB University" required>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Jurusan <span class="text-red-400">*</span></label>
                        <input type="text" name="jurusan" class="w-full bg-[#F4F9FF] border-none rounded-xl px-4 py-3 text-sm" placeholder="Contoh: Ilmu Peternakan" required>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Asal Sekolah <span class="text-red-400">*</span></label>
                    <input type="text" name="asal_sekolah" class="w-full bg-[#F4F9FF] border-none rounded-xl px-4 py-3 text-sm" placeholder="Contoh: SMAN 6 Kab. Tangerang" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Deskripsi Testimoni <span class="text-red-400">*</span></label>
                    <textarea name="deskripsi" rows="3" class="w-full bg-[#F4F9FF] border-none rounded-xl px-4 py-3 text-sm resize-none" placeholder="Masukkan kutipan testimoni siswa..." required></textarea>
                </div>
                <div class="mt-6 flex gap-4">
                    <button type="button" data-modal-hide="modal-tambah" class="flex-1 py-3 border border-slate-100 text-slate-400 rounded-xl font-bold text-sm">Batal</button>
                    <button type="submit" class="btn-gradient flex-[2] py-3 rounded-xl font-bold text-sm text-white">Simpan Testimoni</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div id="modal-edit" tabindex="-1" aria-hidden="true" class="hidden fixed top-0 left-0 right-0 z-[70] w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-modal md:h-full bg-slate-900/40 backdrop-blur-sm">
    <div class="relative w-full h-full max-w-lg md:h-auto">
        <div class="relative bg-white rounded-[1rem] shadow-xl p-10 border border-slate-50">
            <div class="flex justify-between items-start mb-8">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl border border-slate-200 flex items-center justify-center text-[#31C5FF] text-2xl">
                        <i class="fa-regular fa-pen-to-square"></i>
                    </div>
                    <div>
                        <h3 class="text-md font-semibold text-slate-800">Edit Testimoni</h3>
                        <p class="text-xs text-slate-400">Perbarui cerita sukses siswa terpilih</p>
                    </div>
                </div>
            </div>
            <form id="form-edit-testimoni" action="" method="post" class="space-y-4">
                <?= csrf_field() ?>
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Nama Lengkap</label>
                        <input type="text" name="nama" id="edit_nama" class="w-full bg-[#F4F9FF] border-none rounded-xl px-4 py-3 text-sm" required>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Universitas</label>
                        <input type="text" name="universitas" id="edit_universitas" class="w-full bg-[#F4F9FF] border-none rounded-xl px-4 py-3 text-sm" required>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Jurusan</label>
                        <input type="text" name="jurusan" id="edit_jurusan" class="w-full bg-[#F4F9FF] border-none rounded-xl px-4 py-3 text-sm" required>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Asal Sekolah</label>
                    <input type="text" name="asal_sekolah" id="edit_sekolah" class="w-full bg-[#F4F9FF] border-none rounded-xl px-4 py-3 text-sm" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Deskripsi</label>
                    <textarea name="deskripsi" id="edit_deskripsi" rows="3" class="w-full bg-[#F4F9FF] border-none rounded-xl px-4 py-3 text-sm resize-none" required></textarea>
                </div>
                <div class="mt-6 flex gap-4">
                    <button type="button" data-modal-hide="modal-edit" class="flex-1 py-3 border border-slate-100 text-slate-400 rounded-xl font-bold text-sm">Batal</button>
                    <button type="submit" class="btn-gradient flex-[2] py-3 rounded-xl font-bold text-sm text-white">Update Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>const API_URL = "<?= base_url('admin/testimoni') ?>";</script>
<script src="<?= base_url('asset/javascript/script.js') ?>"></script>
<?= $this->endSection() ?>
