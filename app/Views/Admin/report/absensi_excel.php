<table border="1">
    <thead>
        <tr>
            <th colspan="7" style="font-weight: bold; font-size: 14px;">REKAPITULASI ABSENSI SISWA</th>
        </tr>
        <tr>
            <th colspan="7" style="font-weight: bold;">Periode: <?= $bulan ?> / <?= $tahun ?></th>
        </tr>
        <tr>
            <th>No</th>
            <th>Nama Siswa</th>
            <th>Kategori</th>
            <th>Hadir</th>
            <th>Izin</th>
            <th>Sakit</th>
            <th>Alpha</th>
            <th>Total Pertemuan</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach ($rekap as $r) : ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $r['nama_lengkap'] ?></td>
                <td><?= $r['kategori_tingkat'] ?></td>
                <td><?= $r['total_hadir'] ?></td>
                <td><?= $r['total_izin'] ?></td>
                <td><?= $r['total_sakit'] ?></td>
                <td><?= $r['total_alpha'] ?></td>
                <td><?= $r['total_pertemuan'] ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
