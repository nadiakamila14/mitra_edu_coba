<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mitra Edu Center</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            light: '#31C5FF',
                            dark: '#0086C7',
                            bg: '#ffff',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        /* Gradient Button Styles - Atas ke Bawah */
        .btn-gradient {
            background: linear-gradient(180deg, #31C5FF 27%, #0086C7 88%);
            color: white;
            border: 3px solid #C4EFFF; /* Border biru muda */
            transition: all 0.3s ease-in-out;
            box-shadow: 0 4px 6px -1px rgba(0, 134, 199, 0.2), 0 2px 4px -1px rgba(0, 134, 199, 0.1);
        }
        
        /* Hover State - Warna Solid seperti image_801bc0.png */
        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 134, 199, 0.3), 0 4px 6px -2px rgba(0, 134, 199, 0.15);
            background: #0086C7; /* Berubah jadi solid */
            border-color: #BBEAFF;
        }

        /* Text Gradient untuk Statistik */
        .text-gradient {
            background: linear-gradient(90deg, #31C5FF 27%, #0086C7 88%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            color: transparent;
        }

        /* Swiper Custom Pagination & Navigation */
        .swiper-pagination-bullet-active {
            background-color: #31C5FF !important;
            width: 24px !important;
            border-radius: 8px !important;
        }
        .custom-swiper-button {
            color: #31C5FF !important;
            background: white;
            border-radius: 50%;
            width: 40px !important;
            height: 40px !important;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        }
        .custom-swiper-button::after {
            font-size: 16px !important;
            font-weight: bold;
        }
        .custom-swiper-button:hover {
            background: #F4F9FF;
        }

        /* Menghindari container slider yang terpotong shadow-nya */
        .swiper {
            padding-bottom: 3rem !important;
            padding-top: 1rem !important;
            padding-left: 0.5rem !important;
            padding-right: 0.5rem !important;
        }
    </style>
</head>
<body class="font-sans text-gray-800 antialiased overflow-x-hidden bg-white">

    <nav class="fixed top-4 left-4 right-4 md:left-1/2 md:-translate-x-1/2 md:w-[95%] max-w-6xl bg-white/95 backdrop-blur-md z-50 rounded-xl shadow-md py-3 px-6 md:px-8 transition-all border border-gray-100">
        <div class="flex justify-between items-center w-full">
            <a href="#" class="flex items-center z-50">
                <img src="<?= base_url('asset/image/logomec.png') ?>" alt="Mitra Edu Center Logo" class="h-8 md:h-10 w-auto object-contain">
            </a>

            <div class="hidden md:flex items-center space-x-8 text-sm font-semibold">
                <a href="<?= base_url('/') ?>" class="bg-blue-100 text-brand-dark px-5 py-2 rounded-full">Home</a>
                <a href="#" class="text-gray-600 hover:text-brand-dark transition">Tentang Kami</a>
                <a href="#" class="text-gray-600 hover:text-brand-dark transition flex items-center gap-1">
                    Produk 
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </a>
                <a href="#" class="text-gray-600 hover:text-brand-dark transition">Testimoni</a>
            </div>

            <div class="hidden md:block">
                <a href="#" class="btn-gradient px-6 py-2.5 rounded-xl font-semibold text-sm inline-flex items-center gap-1">
                    Daftar Sekarang 
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
            </div>

            <button id="mobile-menu-btn" class="md:hidden text-gray-600 z-50 focus:outline-none">
                <svg id="icon-menu" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                <svg id="icon-close" class="w-7 h-7 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
    </nav>

    <div id="mobile-menu" class="fixed inset-0 bg-white z-40 transform translate-x-full transition-transform duration-300 flex flex-col justify-center items-center space-y-8 text-xl font-semibold">
        <a href="<?= base_url('/') ?>" class="text-brand-dark bg-blue-50 px-6 py-2 rounded-full">Home</a>
        <a href="#" class="text-gray-600">Tentang Kami</a>
        <a href="#" class="text-gray-600">Produk</a>
        <a href="#" class="text-gray-600">Testimoni</a>
        <a href="#" class="btn-gradient px-8 py-3 rounded-xl mt-4 flex items-center gap-2">
            Daftar Sekarang
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
        </a>
    </div>

    <section class="relative w-full overflow-hidden">
        <img src="<?= base_url('asset/image/Banner Personal.png') ?>" alt="Hero Background" class="absolute inset-0 w-full h-full object-cover object-bottom z-0">
        
        <div class="relative z-10 max-w-7xl mx-auto px-6 md:px-12 pt-36 md:pt-40 pb-0 flex flex-col md:flex-row min-h-[500px]">
            
            <div class="w-full md:max-w-[699px] text-center md:text-left pb-8 md:pb-32 z-20">
                <h1 class="text-[32px] md:text-[42px] font-bold text-white leading-[1.2] mb-6 drop-shadow-md">
                    Belajar Jadi Lebih Mudah Bersama Mitra Belajarmu!
                </h1>
                
                <p class="text-[14px] md:text-[16px] text-white mb-8 drop-shadow-md leading-relaxed">
                    Lebih dari sekadar bimbingan belajar, Mitra Edu Center siap mendampingi kamu memahami materi, meraih nilai terbaik, dan masuk sekolah/kampus impian dengan cara yang menyenangkan.
                </p>
                
                <a href="#" class="btn-gradient px-4 py-3 rounded-xl font-semibold text-[16px] inline-flex items-center gap-2 border-white/50">
                    Mulai Belajar Sekarang
                </a>
            </div>
            
            <div class="w-full md:absolute md:bottom-0 md:-right-4 flex justify-center md:justify-end items-end z-10 mt-8 md:mt-0 pointer-events-none">
                <img src="<?= base_url('asset/image/hero Visual.png') ?>" alt="Hero Figure" class="h-[250px] md:h-[380px] lg:h-[500px] w-auto object-contain object-bottom drop-shadow-2xl pointer-events-auto block">
            </div>
            
        </div>
    </section>

    <section class="py-16 px-6 bg-gray-50">
        <div class="max-w-5xl mx-auto flex flex-col items-center justify-center gap-4 md:gap-6 text-center font-semibold text-[22px] md:text-[36px] text-gray-800 leading-tight">
            
            <div class="flex flex-wrap items-center justify-center gap-3 md:gap-4">
                <span>Smart learning, real progress</span>
                <img src="<?= base_url('asset/image/iconsmart.png') ?>" alt="Icon Smart" class="h-10 md:h-[48px] w-auto object-contain"> 
                <span>Pendampingan intensif.</span>
            </div>
            
            <div class="flex flex-wrap items-center justify-center gap-3 md:gap-4">
                <span>Belajar tanpa batas.</span> 
                <img src="<?= base_url('asset/image/iconbook.png') ?>" alt="Icon Book" class="h-10 md:h-[48px] w-auto object-contain">
                <span>Kami handle strateginya,</span> 
            </div>
            
            <div class="flex flex-wrap items-center justify-center gap-3 md:gap-4">
                <span>kamu fokus naik level.</span>
                <img src="<?= base_url('asset/image/iconroket.png') ?>" alt="Icon Roket" class="h-10 md:h-[48px] w-auto object-contain"> 
            </div>

        </div>
    </section>

    <section class="w-full py-20 px-6 md:px-12 bg-[#E8F5FA] relative overflow-hidden rounded-t-[48px]">
        <div class="max-w-7xl mx-auto text-center mb-12">
            <h2 class="text-[26px] md:text-[36px] font-bold mb-4 text-gray-900">Siap Naik Level? Pilih Program Belajarmu Sekarang!</h2>
            <p class="text-[14px] md:text-[16px] text-gray-600">Dapatkan pengalaman belajar yang lebih terarah, interaktif, dan bantu kamu berkembang di setiap langkah.</p>
        </div>

        <div class="max-w-7xl mx-auto flex flex-col lg:flex-row items-start gap-12 relative">
            
            <div class="w-full lg:w-5/12 flex justify-center lg:justify-end items-start pt-4">
                <div class="relative w-full sm:w-[80%] lg:w-full rounded-3xl overflow-hidden flex justify-center">
                     <img src="<?= base_url('asset/image/produk.png') ?>" alt="Student" class="relative z-10 w-full h-auto object-contain">
                </div>
            </div>

            <div class="w-full lg:w-7/12 overflow-visible relative">
                <div class="swiper productSwiper">
                    <div class="swiper-wrapper items-start">
                        <?php 
                        // Helper array untuk variasi warna badge
                        $colors = [
                            ['bg' => 'bg-[#EAF6FB]', 'text' => 'text-[#0086C7]', 'dot' => 'bg-[#0086C7]'],
                            ['bg' => 'bg-[#FFF0F0]', 'text' => 'text-[#E02424]', 'dot' => 'bg-[#E02424]'],
                            ['bg' => 'bg-[#FFF9E6]', 'text' => 'text-[#D69E2E]', 'dot' => 'bg-[#D69E2E]'],
                            ['bg' => 'bg-[#F3E8FF]', 'text' => 'text-[#9061F9]', 'dot' => 'bg-[#9061F9]'],
                        ];
                        ?>
                        <?php if (!empty($kelas)): foreach ($kelas as $index => $row): 
                            $color = $colors[$index % count($colors)];
                        ?>
                            <div class="swiper-slide h-auto flex justify-center md:justify-start">
                                <div class="bg-white rounded-2xl p-8 border border-gray-100 shadow-sm hover:shadow-lg transition-shadow duration-300 w-full max-w-[488px]">
                                    <span class="<?= $color['bg'] ?> <?= $color['text'] ?> px-4 py-1.5 rounded-full text-sm font-bold w-fit mb-6 inline-flex items-center gap-2">
                                        <span class="w-1.5 h-1.5 rounded-full <?= $color['dot'] ?> flex-shrink-0"></span> <?= esc($row['kategori_tingkat']) ?>
                                    </span>
                                    <ul class="space-y-4 text-gray-700 font-medium text-[14px] md:text-[16px]">
                                        <?php 
                                        // Memisahkan deskripsi berdasarkan baris baru jika ada
                                        $points = explode("\n", str_replace("\r", "", $row['deskripsi']));
                                        foreach ($points as $point): if(trim($point) !== ''):
                                        ?>
                                        <li class="flex items-start gap-3">
                                            <svg class="w-5 h-5 flex-shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="8" stroke="#31C5FF" stroke-width="2"/><circle cx="12" cy="12" r="4" fill="#31C5FF"/></svg>
                                            <?= esc(trim($point)) ?>
                                        </li>
                                        <?php endif; endforeach; ?>
                                    </ul>
                                    <a href="<?= base_url('pendaftaran')?>" class="text-[#31C5FF] font-bold mt-8 inline-flex items-center gap-2 hover:text-[#0086C7] transition">
                                        Daftar Sekarang <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; endif; ?>
                    </div>
                    
                    <div class="flex items-center justify-center md:justify-start gap-4 mt-6 pl-2">
                        <div class="swiper-button-prev custom-swiper-button static mt-0 mx-0"></div>
                        <div class="swiper-pagination static w-auto mt-0 mx-0"></div>
                        <div class="swiper-button-next custom-swiper-button static mt-0 mx-0"></div>
                    </div>
                </div>
            </div>
            
        </div>
    </section>
    <section class="py-20 px-6 max-w-4xl mx-auto text-center">
        <h2 class="text-[26px] md:text-[36px] font-bold mb-12 text-gray-700 leading-relaxed">
            Pendampingan belajar yang tepat untuk membantu kamu memahami materi lebih dalam, belajar lebih efektif, dan mencapai target akademikmu.
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            <div>
                <div class="text-5xl font-extrabold text-gradient mb-2">150+</div>
                <div class="text-gray-600 font-medium">Siswa Aktif Terdaftar</div>
            </div>
            <div>
                <div class="text-5xl font-extrabold text-gradient mb-2">100+</div>
                <div class="text-gray-600 font-medium">Lolos PTN Ternama</div>
            </div>
            <div>
                <div class="text-5xl font-extrabold text-gradient mb-2">10+</div>
                <div class="text-gray-600 font-medium">Tahun Pengalaman</div>
            </div>
        </div>
        <a href="#" class="btn-gradient px-4 py-3 rounded-xl font-semibold inline-block">Kenali Kami Lebih Dekat</a>
    </section>
    <section class="py-16 px-6 md:px-12 max-w-7xl mx-auto overflow-hidden">
        <div class="flex flex-col md:flex-row justify-between items-start mb-10 gap-4">
            <div>
                <h2 class="text-[26px] md:text-[36px] font-bold mb-2">Jejak Sukses Siswa Kami</h2>
                <p class="text-[14px] md:text-[16px] text-gray-600">Beberapa siswa yang berhasil melanjutkan ke PTN ternama bersama kami.</p>
            </div>
            <a href="#" class="btn-gradient px-4 py-3 rounded-xl font-semibold text-sm flex-shrink-0">Temukan Cerita Sukses Lainnya &rarr;</a>
        </div>

        <div class="swiper testimonialSwiper">
            <div class="swiper-wrapper">
                <div class="swiper-slide h-auto">
                    <div class="bg-brand-bg p-8 rounded-2xl h-full border border-gray-100 flex flex-col justify-between">
                        <div>
                            <div class="font-bold text-sm text-brand-dark mb-4">IPB University • SNBP 2023 Ilmu Peternakan</div>
                            <p class="text-gray-600 mb-8 italic">"Yang paling kerasa sih jadi lebih ngerti konsep, bukan cuma hafal. Waktu ujian jadi lebih tenang juga."</p>
                        </div>
                        <div>
                            <div class="font-bold">Indah Perwitasari</div>
                            <div class="text-[14px] md:text-[16px] text-gray-600">SMAN 6 Kab. Tangerang</div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide h-auto">
                    <div class="bg-brand-bg p-8 rounded-2xl h-full border border-gray-100 flex flex-col justify-between">
                        <div>
                            <div class="font-bold text-sm text-brand-dark mb-4">UNTIRTA • SNBT 2023 Teknik Metalurgi</div>
                            <p class="text-gray-600 mb-8 italic">"Dulu sering bingung mau mulai dari mana, di sini lebih diarahkan. Ngebantu banget sih buat persiapan."</p>
                        </div>
                        <div>
                            <div class="font-bold">Faturizki</div>
                            <div class="text-sm text-gray-500">SMAN 6 Kab. Tangerang</div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide h-auto">
                    <div class="bg-brand-bg p-8 rounded-2xl h-full border border-gray-100 flex flex-col justify-between">
                        <div>
                            <div class="font-bold text-sm text-brand-dark mb-4">Universitas Udayana • Kesehatan Masyarakat</div>
                            <p class="text-gray-600 mb-8 italic">"Belajarnya santai tapi tetep dapet. Aku jadi lebih disiplin juga dibanding sebelumnya."</p>
                        </div>
                        <div>
                            <div class="font-bold">ELYA FUJI</div>
                            <div class="text-sm text-gray-500">SMAN 6 Kab. Tangerang</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex items-center justify-center gap-4 mt-8">
                <div class="swiper-button-prev custom-swiper-button static mt-0 mx-0" id="testi-prev"></div>
                <div class="swiper-pagination static w-auto mt-0 mx-0" id="testi-pag"></div>
                <div class="swiper-button-next custom-swiper-button static mt-0 mx-0" id="testi-next"></div>
            </div>
        </div>
    </section>
    <section class="min-h-screen font-sans grid place-items-center">
            <div class="w-full max-w-6xl relative">
    
            <div class="
            /* Mobile: Posisi normal di atas teks */
            relative flex justify-center w-full mb-0 z-10 
            
            /* Desktop: Melayang absolute di kanan */
            md:absolute md:top-auto md:bottom-0 md:right-10 md:w-auto md:h-full md:flex-col md:justify-end md:mb-0
            ">
            <img 
                src="<?= base_url("asset/image/cta'.png") ?>" 
                alt="Mitra Edu Center Student"
                class="
                /* Mobile: Lebar proporsional, agak kecil */
                h-auto w-[65%] max-w-[280px]
                
                /* Desktop: Lebar tetap, menempel di bawah kartu */
                md:w-[28rem] md:h-auto md:object-contain md:max-w-none
                "
            />
            </div>

            <div class="z-0 w-full bg-[#EAF7FD] rounded-3xl p-6 md:p-16 shadow-sm overflow-hidden">
            <div class="w-full md:max-w-xl">
                <h1 class="text-[26px] md:text-[36px] font-bold text-gray-900 leading-snug md:text-5xl">
                Mulai Perjalananmu Bersama Mitra Edu Center
                </h1>
                <p class="mt-4 text-[14px] md:text-[16px] text-gray-600 leading-relaxed pb-4">
                Daftar sekarang dan rasakan pendampingan belajar yang lebih terarah untuk mencapai tujuan akademikmu.
                </p>
                <a href="#" class="btn-gradient px-6 py-2.5 rounded-xl font-semibold text-sm inline-flex items-center gap-1">
                    Daftar Sekarang 
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
            </div>
        </div>
        </div>
    </section>
    <footer class="w-full bg-white border-t border-gray-100 mt-16 pt-16">
        <div class="max-w-7xl mx-auto px-6 md:px-12 flex flex-col md:flex-row justify-between gap-12 mb-16">
            
            <div class="w-full md:w-1/4">
                <a href="#" class="inline-block mb-6">
                    <img src="<?= base_url('asset/image/logomec.png') ?>" alt="Mitra Edu Center Logo" class="h-10 w-auto object-contain">
                </a>
                <p class="text-gray-500 text-sm leading-relaxed max-w-xs">
                    Partner belajar terpercaya untuk membantu siswa meraih prestasi terbaik dan masa depan gemilang.
                </p>
            </div>
            
            <div class="flex flex-col gap-4 text-gray-600 text-sm max-w-xs">
                <h4 class="font-bold text-gray-900 text-base mb-2">Lokasi Kami</h4>
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-brand-dark flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    <span class="leading-relaxed">Perum Mustika Blok C17/20, Ds. Pasir Nangka, Kec. Tigaraksa 15720 Kab. Tangerang - Banten</span>
                </div>
            </div>

            <div class="flex flex-col gap-4 text-gray-600 text-sm">
                <h4 class="font-bold text-gray-900 text-base mb-2">Hubungi Kami</h4>
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-brand-dark flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    <span>0813 2378 9317</span>
                </div>
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-brand-dark flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    <span>mitraeducenter@gmail.com</span>
                </div>
            </div>

            <div class="flex flex-col gap-4">
                <h4 class="font-bold text-gray-900 text-base mb-2">Ikuti Kami</h4>
                <div class="flex gap-4">
                    <a href="#" class="w-10 h-10 rounded-full bg-white shadow-sm flex items-center justify-center text-brand-light hover:bg-brand-light hover:text-white transition-all border border-blue-50">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M22.675 0h-21.35c-.732 0-1.325.593-1.325 1.325v21.351c0 .731.593 1.324 1.325 1.324h11.495v-9.294h-3.128v-3.622h3.128v-2.671c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12v9.293h6.116c.73 0 1.323-.593 1.323-1.325v-21.35c0-.732-.593-1.325-1.325-1.325z"/></svg>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-white shadow-sm flex items-center justify-center text-brand-light hover:bg-brand-light hover:text-white transition-all border border-blue-50">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 1.366.062 2.633.332 3.608 1.308.975.975 1.245 2.242 1.308 3.608.058 1.266.07 1.646.07 4.85s-.012 3.584-.07 4.85c-.062 1.366-.332 2.633-1.308 3.608-.975.975-2.242 1.245-3.608 1.308-1.266.058-1.646.07-4.85.07s-3.584-.012-4.85-.07c-1.366-.062-2.633-.332-3.608-1.308-.975-.975-1.245-2.242-1.308-3.608-.058-1.266-.07-1.646-.07-4.85s.012-3.584.07-4.85c.062-1.366.332-2.633 1.308-3.608.975-.975 2.242-1.245 3.608-1.308 1.266-.058 1.646-.07 4.85-.07M12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12s.014 3.667.072 4.947c.2 4.353 2.62 6.772 6.978 6.972 1.28.058 1.688.072 4.95.072s3.67-.014 4.948-.072c4.354-.2 6.772-2.62 6.972-6.978.058-1.28.072-1.688.072-4.95s-.014-3.67-.072-4.948c-.2-4.353-2.62-6.772-6.978-6.972C15.667.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.88 1.44 1.44 0 000-2.88z"/></svg>
                    </a>
                </div>
            </div>
        </div>

        <div class="w-full py-6 px-6 md:px-12 flex flex-col md:flex-row justify-between items-center text-white text-xs md:text-sm font-medium" style="background: linear-gradient(90deg, #31C5FF 100%);">
            <div class="mb-4 md:mb-0">© <?= date('Y') ?> Mitra Edu Center. All rights reserved.</div>
            <div class="flex gap-8">
                <a href="#" class="hover:text-brand-dark transition">Privacy Policy</a>
                <a href="#" class="hover:text-brand-dark transition">Terms & Conditions</a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
        // Inisialisasi Carousel Produk
        var swiperProduk = new Swiper(".productSwiper", {
            slidesPerView: 1.1,
            spaceBetween: 20,
            navigation: {
                nextEl: ".productSwiper .swiper-button-next",
                prevEl: ".productSwiper .swiper-button-prev",
            },
            pagination: {
                el: ".productSwiper .swiper-pagination",
                clickable: true,
            },
            breakpoints: {
                640: {
                    slidesPerView: 1.5,
                    spaceBetween: 20,
                },
                1024: {
                    slidesPerView: 2.1,
                    spaceBetween: 30,
                },
            },
        });

        // Inisialisasi Carousel Testimoni
        var swiperTestimoni = new Swiper(".testimonialSwiper", {
            slidesPerView: 1.1,
            spaceBetween: 20,
            navigation: {
                nextEl: "#testi-next",
                prevEl: "#testi-prev",
            },
            pagination: {
                el: "#testi-pag",
                clickable: true,
            },
            breakpoints: {
                768: {
                    slidesPerView: 2.2,
                    spaceBetween: 20,
                },
                1024: {
                    slidesPerView: 3,
                    spaceBetween: 30,
                },
            },
        });

        // Logika Menu Hamburger Mobile
        const btnMenu = document.getElementById('mobile-menu-btn');
        const menuMobile = document.getElementById('mobile-menu');
        const iconMenu = document.getElementById('icon-menu');
        const iconClose = document.getElementById('icon-close');
        let isMenuOpen = false;

        btnMenu.addEventListener('click', () => {
            isMenuOpen = !isMenuOpen;
            if(isMenuOpen) {
                menuMobile.classList.remove('translate-x-full');
                iconMenu.classList.add('hidden');
                iconClose.classList.remove('hidden');
            } else {
                menuMobile.classList.add('translate-x-full');
                iconMenu.classList.remove('hidden');
                iconClose.classList.add('hidden');
            }
        });
    </script>
</body>
</html>