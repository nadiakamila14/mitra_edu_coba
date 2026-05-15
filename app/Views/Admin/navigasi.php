<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Mitra Edu Center' ?></title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="<?= base_url('asset/css/style.css') ?>">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-slate-50 antialiased">

    <!-- Container data untuk notifikasi global -->
    <?php if (session()->getFlashdata('success')) : ?>
        <div id="flash-success" data-message="<?= session()->getFlashdata('success') ?>" class="hidden"></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')) : ?>
        <div id="flash-error" data-message="<?= session()->getFlashdata('error') ?>" class="hidden"></div>
    <?php endif; ?>

    <nav class="fixed top-0 z-50 w-full bg-white border-b border-slate-100">
        <div class="px-6 py-3.5 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <button data-drawer-target="main-sidebar" data-drawer-toggle="main-sidebar" aria-controls="main-sidebar" type="button" class="p-2 text-slate-500 sm:hidden border border-slate-200 rounded-xl hover:bg-slate-50">
                    <i class="fa-solid fa-bars-staggered"></i>
                </button>
                <a href="<?= base_url() ?>" class="flex items-center gap-2">
                    <span class="text-xl font-extrabold text-brand-dark tracking-tighter uppercase">Mitra Edu Center</span>
                </a>
            </div>
            
            <div class="flex items-center gap-3">
                <button id="userDropdownBtn" data-dropdown-toggle="user-dropdown" class="flex items-center gap-2 px-3 py-1.5 border border-slate-200 rounded-xl hover:bg-slate-50 transition-all">
                    <img class="w-7 h-7 rounded-lg" src="https://ui-avatars.com/api/?name=Admin&background=F4F9FF&color=0086C7" alt="avatar">
                    <span class="hidden sm:block text-xs font-bold text-slate-600">Superadmin</span>
                    <i class="fa-solid fa-chevron-down text-[10px] text-slate-400"></i>
                </button>
                <div id="user-dropdown" class="z-50 hidden my-4 text-base list-none bg-white border border-slate-200 rounded-2xl w-44 shadow-lg">
                    <div class="px-4 py-3 border-b border-slate-50">
                        <span class="block text-xs font-bold text-slate-900"><?= session()->get('nama_lengkap') ?></span>
                        <span class="block text-[10px] text-slate-500 truncate"><?= session()->get('email') ?></span>
                    </div>
                    <ul class="py-2 px-2">
                        <li><a href="#" class="block px-3 py-2 text-xs font-bold text-slate-600 hover:bg-slate-50 hover:text-brand-dark rounded-lg">Profile Settings</a></li>
                        <li><a href="<?= base_url('logout') ?>" class="btn-logout block px-3 py-2 text-xs font-bold text-red-500 hover:bg-red-50 rounded-lg">Sign out</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <aside id="main-sidebar" class="fixed top-0 left-0 z-40 w-64 h-screen pt-20 transition-transform -translate-x-full bg-white border-r border-slate-100 sm:translate-x-0" aria-label="Sidebar">
        <div class="h-full px-4 py-6 overflow-y-auto bg-white">
            <ul class="space-y-2 font-medium">
                <li>
                    <a href="<?= base_url('admin/dashboard') ?>" class="flex items-center p-3 rounded-xl font-bold text-sm transition-all group <?= (url_is('admin/dashboard*')) ? 'bg-blue-50 text-blue-600 border border-blue-100' : 'text-slate-400 hover:bg-slate-50 hover:text-slate-600' ?>">
                        <i class="fa-solid fa-chart-pie w-5 text-center"></i>
                        <span class="ms-3">Dashboard</span>
                    </a>
                </li>
                <li>
                    <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-4 px-3">Master Data</p>
                </li>
                <li>
                    <a href="<?= base_url('admin/listdata') ?>" class="flex items-center p-3 rounded-xl font-bold text-sm transition-all group <?= (url_is('admin/listdata*')) ? 'bg-blue-50 text-blue-600 border border-blue-100' : 'text-slate-400 hover:bg-slate-50 hover:text-slate-600' ?>">
                        <i class="fa-regular fa-user w-5 text-center"></i>
                        <span class="ms-3">Data Admin</span>
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('admin/jadwal') ?>" class="flex items-center p-3 rounded-xl font-bold text-sm transition-all group <?= (url_is('admin/jadwal*')) ? 'bg-blue-50 text-blue-600 border border-blue-100' : 'text-slate-400 hover:bg-slate-50 hover:text-slate-600' ?>">
                        <i class="fa-regular fa-calendar w-5 text-center"></i>
                        <span class="ms-3">Data Jadwal</span>
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('admin/teacher') ?>" class="flex items-center p-3 rounded-xl font-bold text-sm transition-all group <?= (url_is('admin/teacher*')) ? 'bg-blue-50 text-blue-600 border border-blue-100' : 'text-slate-400 hover:bg-slate-50 hover:text-slate-600' ?>">
                        <i class="fa-solid fa-chalkboard-user w-5 text-center"></i>
                        <span class="ms-3">Data Guru</span>
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('admin/kelas') ?>" class="flex items-center p-3 rounded-xl font-bold text-sm transition-all group <?= (url_is('admin/kelas*')) ? 'bg-blue-50 text-blue-600 border border-blue-100' : 'text-slate-400 hover:bg-slate-50 hover:text-slate-600' ?>">
                        <i class="fa-regular fa-building w-5 text-center"></i>
                        <span class="ms-3">Daftar Kelas</span>
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('admin/testimoni') ?>" class="flex items-center p-3 rounded-xl font-bold text-sm transition-all group <?= (url_is('admin/testimoni*')) ? 'bg-blue-50 text-blue-600 border border-blue-100' : 'text-slate-400 hover:bg-slate-50 hover:text-slate-600' ?>">
                        <i class="fa-regular fa-comment-dots w-5 text-center"></i>
                        <span class="ms-3">Master Testimoni</span>
                    </a>
                </li>
                
                <li class="pt-4 mt-4 border-t border-slate-50">
                    <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-4 px-3">Laporan & Absensi</p>
                </li>
                <li>
                    <a href="<?= base_url('guru/absensi') ?>" class="flex items-center p-3 rounded-xl font-bold text-sm transition-all group <?= (strpos(current_url(), 'guru/absensi') !== false) ? 'bg-blue-50 text-blue-600 border border-blue-100' : 'text-slate-400 hover:bg-slate-50 hover:text-slate-600' ?>">
                        <i class="fa-regular fa-calendar-check w-5 text-center"></i>
                        <span class="ms-3">Absensi Guru</span>
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('guru/report/absensi') ?>" class="flex items-center p-3 rounded-xl font-bold text-sm transition-all group <?= (strpos(current_url(), 'report/absensi') !== false) ? 'bg-blue-50 text-blue-600 border border-blue-100' : 'text-slate-400 hover:bg-slate-50 hover:text-slate-600' ?>">
                        <i class="fa-solid fa-chart-line w-5 text-center"></i>
                        <span class="ms-3">Report Bulanan</span>
                    </a>
                </li>
                <li>
                    <a href="#" class="flex items-center p-3 rounded-xl font-bold text-sm transition-all group text-slate-400 hover:bg-slate-50 hover:text-slate-600">
                        <i class="fa-solid fa-chart-pie w-5 text-center"></i>
                        <span class="ms-3">Analytics</span>
                    </a>
                </li>
                
                <li class="pt-4 mt-4 border-t border-slate-50">
                    <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-4 px-3">Sistem</p>
                </li>
                <li>
            </ul>
        </div>
    </aside>

    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
    <script src="<?= base_url('asset/javascript/script.js') ?>"></script>

</body>
</html>