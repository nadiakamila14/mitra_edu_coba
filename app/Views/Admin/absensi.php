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
          <form action="/guru/absensi/simpan" method="post">
    <?= csrf_field(); ?>
    <input type="hidden" name="tanggal_pertemuan" value="<?= $tanggal; ?>">
    
    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Nama Siswa</th>
                <th>Program</th>
                <th>Status Kehadiran</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($siswa as $s) : ?>
            <tr>
                <td><?= $s['nama_lengkap']; ?></td>
                <td><?= $s['nama_program']; ?></td>
                <td>
                    <input type="hidden" name="id_siswa[]" value="<?= $s['id_user']; ?>">
                    <input type="hidden" name="id_detail_jadwal[]" value="<?= $s['id_detail_jadwal']; ?>">
                    
                    <input type="radio" name="status[<?= $s['id_user']; ?>]" value="Hadir" checked> Hadir
                    <input type="radio" name="status[<?= $s['id_user']; ?>]" value="Sakit"> Sakit
                    <input type="radio" name="status[<?= $s['id_user']; ?>]" value="Izin"> Izin
                    <input type="radio" name="status[<?= $s['id_user']; ?>]" value="Alpha"> Alpha
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <br>
    <button type="submit">Simpan Absensi</button>
</form>
     </div>
     </div>
</div>

