<?= $this->extend('Admin/navigasi') ?>
<?= $this->section('content') ?>

<div class="p-6 sm:ml-64 pt-28 bg-white min-h-screen">
    <div class="max-w-[1200px] mx-auto">

        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-xl font-extrabold text-slate-800">Master Data Jadwal</h1>
                <p class="text-xs text-slate-500">Kelola kuota dan waktu operasional di sini.</p>
            </div>
        </div>
            
             <!-- Search & Button Section -->
        <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-8">
            <form action="" method="get" class="relative w-full md:w-96" onsubmit="return false;">
                <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 text-xs"></i>
                <input type="text" name="keyword" id="live-search" value="<?= esc($keyword ?? '') ?>"
                    class="w-full bg-white border border-slate-100 rounded-2xl pl-10 pr-4 py-3 text-sm focus:ring-2 focus:ring-[#31C5FF]/20 focus:border-[#31C5FF] transition-all outline-none"
                    placeholder="Cari hari">
            </form>

                <!-- Bagian Pagination (Ganti 'admin_group' jadi 'jadwal_group') -->
                <div class="flex items-center gap-1">
                    <?php 
                        $pagerDetails = $pager->getDetails('jadwal_group'); 
                        if (!empty($pagerDetails['links']) && count($jadwal) > 0) : 
                    ?> 
                        <!-- ... kode link pagination kamu te tap sama, hanya ganti getDetails-nya ... -->
                    <?php endif; ?>
                </div>
                
             <button data-modal-target="modal-tambah" data-modal-toggle="modal-tambah" 
                class="btn-gradient px-6 py-3 rounded-2xl font-bold text-sm flex items-center justify-center gap-2 text-white shadow-lg shadow-[#31C5FF]/30">
                <i class="fa-solid fa-plus text-xs"></i> Tambah Slot Jadwal
            </button>
            </div>

         <!-- Tabel-->
        <div id="ajax-table-wrapper" class="bg-white rounded-[1rem] shadow-sm border border-slate-120 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-[#f9f9f9] border-b border-[#f9f9f9]/50">
                        <tr>
                            <th class="px-6 py-4 text-[12px] font-extrabold text-slate-800 uppercase">Paket</th>
                            <th class="px-6 py-4 text-[12px] font-extrabold text-slate-800 uppercase">Hari</th>
                            <th class="px-6 py-4 text-[12px] font-bold text-slate-800 uppercase text-center">Jam Mulai</th>
                            <th class="px-6 py-4 text-[12px] font-bold text-slate-800 uppercase text-center">Jam Selesai</th>
                            <th class="px-6 py-4 text-[12px] font-bold text-slate-800 uppercase text-center">Kuota Slot</th>
                            <th class="px-6 py-4 text-[12px] font-bold text-slate-800 uppercase text-center">Aksi</th>
                        </tr>
                    </thead>
                <tbody class="divide-y divide-slate-50">
                    <?php if (!empty($jadwal)) : ?>
                        <?php foreach ($jadwal as $j) : ?>
                        <tr class="hover:bg-slate-50 transition-all">
                            <td class="px-6 py-4 font-medium text-slate-500">
                                <span class="px-2 py-1 bg-blue-50 text-blue-600 rounded-md text-[10px] font-bold uppercase">
                                    <?= $j['jenis_paket'] ?? '-' ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 font-medium text-slate-500"><?= $j['hari'] ?></td>
                            <td class="px-6 py-4 text-center text-slate-500 font-medium"><?= $j['jam_mulai'] ?></td>
                            <td class="px-6 py-4 text-center text-slate-500 font-medium"><?= $j['jam_selesai'] ?></td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-3 py-1 bg-green-50 text-green-600 rounded-full text-xs font-bold">
                                    <?= $j['kuota_slot'] ?> Slot
                                </span>
                            </td>
                            <td class="px-6 py-5 text-center">
                                <div class="flex justify-center gap-4">
                                    <button type="button" class="btn-edit-jadwal text-[#31C5FF]" 
                                        data-jadwal='<?= json_encode($j) ?>'>
                                        <i class="fa-regular fa-pen-to-square text-lg"></i>
                                    </button>
                                    <a href="<?= base_url('admin/jadwal/delete/'.$j['id_jadwal']) ?>" class="btn-hapus text-red-300 hover:text-red-400 transition-colors">
                                        <i class="fa-regular fa-trash-can text-lg"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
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
                <span class="text-[12px] text-slate-400">Menampilkan  ( <?= count($jadwal) ?> )  Entries</span>
                
                <div class="flex items-center gap-1">
                    <?php 
                        $pagerDetails = $pager->getDetails('jadwal_group'); 
                        if (empty($pagerDetails['links']) && count($jadwal) > 0) : 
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


<!--form tambah jadeal-->
<div id="modal-tambah" tabindex="-1" aria-hidden="true" class="hidden fixed top-0 left-0 right-0 z-[70] w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-modal md:h-full bg-slate-900/40 backdrop-blur-sm">
    <div class="relative w-full h-full max-w-lg md:h-auto">
        <div class="relative bg-white rounded-[2.5rem] shadow-2xl p-10 border border-slate-50">
            <div class="flex justify-between items-start mb-8">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl border border-slate-200 flex items-center justify-center text-[#31C5FF] text-2xl">
                        <i class="fa-regular fa-calendar"></i>
                    </div>
                    <div>
                        <h3 class="text-md font-semibold text-slate-800">Tambah Slot Jadwal</h3>
                        <p class="text-xs text-slate-400">Atur waktu operasional dan kapasitas kuota</p>
                    </div>
                </div>
            </div>

            <form action="<?= base_url('admin/jadwal/store') ?>" method="post" class="space-y-5">
                <?= csrf_field() ?>

                <!-- Bagian Pilih Paket -->
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-4">Pilih Jenis Paket <span class="text-red-400">*</span></label>
                    <input type="hidden" name="jenis_paket" id="tambah_jenis_paket_input" value="2 Hari" required>
                    <div class="grid grid-cols-2 p-1 bg-slate-100 rounded-2xl gap-1" id="tambah_paket_tabs">
                        <button type="button" data-value="2 Hari" class="tab-btn py-3 rounded-xl text-sm font-bold transition-all ext-slate-500">Paket 2 Hari</button>
                        <button type="button" data-value="3 Hari" class="tab-btn py-3 rounded-xl text-sm font-bold transition-all text-slate-500">Paket 3 Hari</button>
                    </div>
                </div>

                <!-- Bagian Pilih Hari (Opsi akan diisi JS) --> 
                <div class="mt-4">
                    <label class="block text-sm font-bold text-slate-700 mb-2">Hari Operasional <span class="text-red-400">*</span></label>
                    <select name="hari" id="tambah_hari" class="w-full bg-white border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#31C5FF]/20 text-slate-600 appearance-none" required>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Jam Mulai <span class="text-red-400">*</span></label>
                        <div class="relative">
                            <i class="fa-regular fa-clock absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                            <input type="time" name="jam_mulai" class="w-full bg-white border border-slate-200 rounded-xl pl-10 pr-4 py-3 text-sm focus:ring-2 focus:ring-[#31C5FF]/20" required>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Jam Selesai <span class="text-red-400">*</span></label>
                        <div class="relative">
                            <i class="fa-regular fa-clock absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                            <input type="time" name="jam_selesai" class="w-full bg-white border border-slate-200 rounded-xl pl-10 pr-4 py-3 text-sm focus:ring-2 focus:ring-[#31C5FF]/20" required>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Kuota Slot <span class="text-red-400">*</span></label>
                    <div class="relative">
                        <i class="fa-solid fa-users absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                        <input type="number" name="kuota_slot" min="1" class="w-full bg-white border border-slate-200 rounded-xl pl-10 pr-4 py-3 text-sm focus:ring-2 focus:ring-[#31C5FF]/20" placeholder="Contoh: 20" required>
                    </div>
                    <p class="mt-2 text-[10px] text-slate-400 italic font-medium">*Jumlah maksimal pendaftar dalam satu sesi</p>
                </div>

                <div class="flex gap-4 pt-6">
                    <button type="button" data-modal-hide="modal-tambah" class="flex-1 py-3 border border-slate-200 text-slate-700 font-bold text-sm rounded-2xl hover:bg-slate-100 transition-all">
                        Batalkan
                    </button>
                    <button type="submit" class="flex-[2] btn-gradient py-3 rounded-2xl font-bold text-sm text-white shadow-lg shadow-[#31C5FF]/30 transition-all hover:scale-[1.02]">
                        Simpan Jadwal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!--edit jadwaal-->
<div id="modal-edit" tabindex="-1" aria-hidden="true" class="hidden fixed top-0 left-0 right-0 z-[70] w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-modal md:h-full bg-slate-900/40 backdrop-blur-sm">
    <div class="relative w-full h-full max-w-lg md:h-auto">
        <div class="relative bg-white rounded-[2.5rem] shadow-2xl p-10 border border-slate-50">
            <div class="flex justify-between items-start mb-8">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl border border-slate-200 flex items-center justify-center text-[#31C5FF] text-2xl">
                        <i class="fa-regular fa-pen-to-square"></i>
                    </div>
                    <div>
                        <h3 class="text-md font-semibold text-slate-800">Edit Slot Jadwal</h3>
                        <p class="text-xs text-slate-400">Perbarui waktu atau kapasitas kuota</p>
                    </div>
                </div>
            </div>

            <form id="form-edit-jadwal" action="" method="post" class="space-y-5">
                <?= csrf_field() ?>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-4">Pilih Jenis Paket <span class="text-red-400">*</span></label>
                    <input type="hidden" name="jenis_paket" id="edit_jenis_paket_input" required>
                    <div class="grid grid-cols-2 p-1 bg-slate-100 rounded-2xl gap-1" id="edit_paket_tabs">
                        <button type="button" data-value="2 Hari" class="tab-btn py-3 rounded-xl text-sm font-bold transition-all text-slate-500 hover:bg-slate-200">Paket 2 Hari</button>
                        <button type="button" data-value="3 Hari" class="tab-btn py-3 rounded-xl text-sm font-bold transition-all text-slate-500 hover:bg-slate-200">Paket 3 Hari</button>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Hari Operasional <span class="text-red-400">*</span></label>
                    <select name="hari" id="edit_hari" class="w-full bg-[#F4F9FF] border-none rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#31C5FF]/20 text-slate-600 appearance-none" required>
                        <!-- Opsi akan diisi via JS -->
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Jam Mulai <span class="text-red-400">*</span></label>
                        <div class="relative">
                            <i class="fa-regular fa-clock absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                            <input type="time" name="jam_mulai" id="edit_jam_mulai" class="w-full bg-[#F4F9FF] border-none rounded-xl pl-10 pr-4 py-3 text-sm focus:ring-2 focus:ring-[#31C5FF]/20" required>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Jam Selesai <span class="text-red-400">*</span></label>
                        <div class="relative">
                            <i class="fa-regular fa-clock absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                            <input type="time" name="jam_selesai" id="edit_jam_selesai" class="w-full bg-[#F4F9FF] border-none rounded-xl pl-10 pr-4 py-3 text-sm focus:ring-2 focus:ring-[#31C5FF]/20" required>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Kuota Slot <span class="text-red-400">*</span></label>
                    <div class="relative">
                        <i class="fa-solid fa-users absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                        <input type="number" name="kuota_slot" id="edit_kuota_slot" min="1" class="w-full bg-[#F4F9FF] border-none rounded-xl pl-10 pr-4 py-3 text-sm focus:ring-2 focus:ring-[#31C5FF]/20" placeholder="Contoh: 20" required>
                    </div>
                </div>

                <div class="flex gap-4 pt-6">
                    <button type="button" data-modal-hide="modal-edit" class="flex-1 py-3 border border-slate-200 text-slate-700 font-bold text-sm rounded-2xl hover:bg-slate-100 transition-all">
                        Batalkan
                    </button>
                    <button type="submit" class="flex-[2] btn-gradient py-3 rounded-2xl font-bold text-sm text-white shadow-lg shadow-[#31C5FF]/30 transition-all hover:scale-[1.02]">
                        Update Jadwal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const API_URL = "<?= base_url('admin/jadwal') ?>";
    const JADWAL_UPDATE_URL = "<?= base_url('admin/jadwal/update') ?>";
</script>
<script src="<?= base_url('asset/javascript/script.js') ?>"></script>
<?= $this->endSection() ?>