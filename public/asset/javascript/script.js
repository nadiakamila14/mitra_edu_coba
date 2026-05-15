tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
                    colors: {
                        brand: { light: '#31C5FF', dark: '#0086C7', bg: '#F4F9FF' }
                    }
                }
            }
        }

document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('live-search');
    const tableWrapper = document.getElementById('ajax-table-wrapper');

    function initModals() {
        const modalEditEl = document.getElementById('modal-edit');
        const formEditJadwal = document.getElementById('form-edit-jadwal');
        const modalEdit = (modalEditEl && typeof Modal !== 'undefined') ? new Modal(modalEditEl) : null;

        document.querySelectorAll('.btn-edit-admin').forEach(btn => {
            btn.onclick = function() {
                try {
                    const data = JSON.parse(this.getAttribute('data-admin'));
                    document.getElementById('form-edit').action = `${API_URL}/update/${data.id_user}`;
                    document.getElementById('edit_nama').value = data.nama_lengkap;
                    document.getElementById('edit_email').value = data.email;
                    document.getElementById('edit_telp').value = data.no_telepon || '';
                    document.getElementById('edit_alamat').value = data.alamat || '';
                    if (modalEdit) modalEdit.show();
                } catch (e) { console.error(e); }
            };
        });

        // Logika Tombol Edit Teacher
        document.querySelectorAll('.btn-edit-teacher').forEach(btn => {
            btn.onclick = function() {
                try {
                    const data = JSON.parse(this.getAttribute('data-teacher'));
                    const formEdit = document.getElementById('form-edit');
                    if (formEdit) {
                        formEdit.action = `${API_URL}/update/${data.id_user}`;
                        document.getElementById('edit_nama').value = data.nama_lengkap;
                        document.getElementById('edit_email').value = data.email;
                        document.getElementById('edit_telp').value = data.no_telepon || '';
                        document.getElementById('edit_alamat').value = data.alamat || '';
                        if (modalEdit) modalEdit.show();
                    }
                } catch (e) { console.error("Gagal parse data guru:", e); }
            };
        });

        // Logika Tombol Edit Testimoni
        document.querySelectorAll('.btn-edit-testimoni').forEach(btn => {
            btn.onclick = function() {
                try {
                    const data = JSON.parse(this.getAttribute('data-testimoni'));
                    const formEdit = document.getElementById('form-edit-testimoni');
                    if (formEdit) {
                        formEdit.action = `${API_URL}/update/${data.id_testimoni}`;
                        document.getElementById('edit_nama').value = data.nama;
                        document.getElementById('edit_universitas').value = data.universitas;
                        document.getElementById('edit_jurusan').value = data.jurusan;
                        document.getElementById('edit_sekolah').value = data.asal_sekolah;
                        document.getElementById('edit_deskripsi').value = data.deskripsi;
                        if (modalEdit) modalEdit.show();
                    }
                } catch (e) { console.error("Gagal parse data testimoni:", e); }
            };
        });

        // Logika Tombol Edit Jadwal
        document.querySelectorAll('.btn-edit-jadwal').forEach(btn => {
            btn.onclick = function(e) {
                e.preventDefault();
                try {
                    const data = JSON.parse(this.getAttribute('data-jadwal'));
                    
                    // Update action form (Gunakan path absolut atau variabel global)
                    if (formEditJadwal) {
                        formEditJadwal.action = `/admin/jadwal/update/${data.id_jadwal}`;
                    }

                    // Isi input form
                    document.getElementById('edit_jam_mulai').value = data.jam_mulai;
                    document.getElementById('edit_jam_selesai').value = data.jam_selesai;
                    document.getElementById('edit_kuota_slot').value = data.kuota_slot;

                    // Pilih tab paket secara otomatis (ini akan mengisi dropdown hari)
                    const targetTab = document.querySelector(`#edit_paket_tabs button[data-value="${data.jenis_paket}"]`);
                    if (targetTab) {
                        targetTab.click();
                        setTimeout(() => {
                            document.getElementById('edit_hari').value = data.hari;
                        }, 50);
                    }
                    if (modalEdit) modalEdit.show();
                } catch (err) { console.error("Gagal parse data jadwal:", err); }
            };
        });
    }

    if (searchInput) {
        let timer;
        searchInput.addEventListener('input', function() {
            clearTimeout(timer);
            timer = setTimeout(() => {
                const keyword = searchInput.value;
                tableWrapper.style.opacity = '0.5';

                fetch(`${API_URL}?keyword=${encodeURIComponent(keyword)}`, {
                    headers: { "X-Requested-With": "XMLHttpRequest" }
                })
                .then(res => res.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    const newContent = doc.getElementById('ajax-table-wrapper').innerHTML;
                    
                    tableWrapper.innerHTML = newContent;
                    tableWrapper.style.opacity = '1';
                    initModals(); 
                    initDeleteButtons(); // Re-bind hapus setelah update tabel
                })
                .catch(err => {
                    console.error(err);
                    tableWrapper.style.opacity = '1';
                });
            }, 400); // Delay 400ms biar server nggak kaget
        });
    }

    function initDeleteButtons() {
        const hapusButtons = document.querySelectorAll('.btn-hapus');
        hapusButtons.forEach(button => {
            button.onclick = function(e) {
                e.preventDefault();
                const href = this.getAttribute('href');

                Swal.fire({
                    icon: undefined, 
                    html: `
                        <div class="flex justify-center mb-2">
                            <img src="/asset/image/hapus.svg" class="w-28 h-auto" alt="Hapus">
                        </div>
                        <h2 class="text-xl font-extrabold text-slate-800 mb-2 text-center">Hapus Data?</h2>
                        <p class="text-sm text-slate-500 text-center leading-relaxed">Data yang dihapus tidak dapat dikembalikan lagi secara permanen.</p>
                    `,
                    showCancelButton: true,
                    confirmButtonText: "Ya, Hapus!",
                    cancelButtonText: "Batal",
                    reverseButtons: true, 
                    buttonsStyling: false, 
                    customClass: {
                        popup: 'rounded-[1rem] p-6',
                        actions: 'w-full flex gap-3 mt-8',
                        confirmButton: 'flex-1 btn-gradient py-3 rounded-xl font-bold text-sm text-white shadow-lg shadow-[#31C5FF]/30',
                        cancelButton: 'flex-1 bg-white py-3 border border-slate-200 rounded-xl font-bold text-sm text-slate-500 hover:bg-slate-50 transition-all'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = href;
                    }
                });
            };
        });
    }

    initModals();
    initDeleteButtons();

    function setupTabPaket(tabsContainerId, inputHiddenId, selectHariId) {
        const container = document.getElementById(tabsContainerId);
        if (!container) return;
        const tabs = container.querySelectorAll('.tab-btn');
        const hiddenInput = document.getElementById(inputHiddenId);
        const selectHari = document.getElementById(selectHariId);
        const opsiHari = {
            '2 Hari': ['Senin-Selasa', 'Selasa-Rabu', 'Rabu-Kamis', 'Kamis-Jumat'],
            '3 Hari': ['Senin-Selasa-Rabu', 'Selasa-Rabu-Kamis', 'Rabu-Kamis-Jumat']
        };
        tabs.forEach(tab => {
            tab.addEventListener('click', function() {
                const val = this.getAttribute('data-value');
                hiddenInput.value = val;
                tabs.forEach(t => {
                    t.classList.remove('bg-gradient-to-r', 'from-[#31C5FF]', 'to-[#0086C7]', 'text-white', 'shadow-lg', 'shadow-[#31C5FF]/30', 'bg-white', 'shadow-sm');
                    t.classList.add('text-slate-500');
                });
                this.classList.add('bg-gradient-to-r', 'from-[#31C5FF]', 'to-[#0086C7]', 'text-white', 'shadow-lg', 'shadow-[#31C5FF]/30');
                this.classList.remove('text-slate-500', 'bg-white');
                selectHari.innerHTML = '<option value="" disabled selected>Pilih Hari</option>';
                opsiHari[val].forEach(hari => {
                    const opt = document.createElement('option');
                    opt.value = hari;
                    opt.textContent = hari;
                    selectHari.appendChild(opt);
                });
            });
        });
    }
    setupTabPaket('tambah_paket_tabs', 'tambah_jenis_paket_input', 'tambah_hari');
    setupTabPaket('edit_paket_tabs', 'edit_jenis_paket_input', 'edit_hari');
});

//BAGIAN FORM PENDAFTARAN
function showStep(step) {
            // Inisialisasi awal jika masuk ke Step 2
            if(step === 2) {
                filterPaket('2 Hari');
            }

            // Logika Update Invoice saat masuk ke Step 3
            if(step === 3) {
                // 1. Ambil Data Jenjang & Harga
                const jenjangRadio = document.querySelector('input[name="jenjang"]:checked');
                if (jenjangRadio) {
                    const labelJenjang = jenjangRadio.closest('label');
                    const namaJenjang = labelJenjang.querySelector('h4').innerText;
                    document.getElementById('inv-jenjang').innerText = namaJenjang;

                    // Cari data harga di array kelas
                    const idKelas = jenjangRadio.value;
                    const dataKelas = allKelas.find(k => k.id_kelas == idKelas);
                    const hargaKursus = parseInt(dataKelas ? dataKelas.harga_kelas : 0);
                    const totalBayar = hargaKursus + biayaRegistrasi;

                    document.getElementById('inv-harga').innerText = 'Rp ' + hargaKursus.toLocaleString('id-ID');
                    document.getElementById('inv-total').innerText = 'Rp ' + totalBayar.toLocaleString('id-ID');
                    document.getElementById('input_total_final').value = totalBayar;
                }

                // 2. Ambil Data Hari
                const hariRadio = document.querySelector('input[name="hari_belajar"]:checked');
                if (hariRadio) {
                    document.getElementById('inv-hari').innerText = hariRadio.value;
                }

                // 3. Ambil Data Jam (Teks dari span di dalam label)
                const jamRadio = document.querySelector('input[name="jam_sesi"]:checked');
                if (jamRadio) {
                    const labelJam = jamRadio.closest('label');
                    document.getElementById('inv-jam').innerText = labelJam.querySelector('span').innerText;
                }
            }

            // Sembunyikan semua step
            document.getElementById('step-1').classList.add('hidden');
            document.getElementById('step-2').classList.add('hidden');
            document.getElementById('step-3').classList.add('hidden');
            document.getElementById('step-4').classList.add('hidden');
            
            // Tampilkan step yang diminta
            document.getElementById('step-' + step).classList.remove('hidden');
            
            // Logika Update Stepper UI
            const stepper2 = document.getElementById('stepper-icon-2');
            const stepper3 = document.getElementById('stepper-icon-3');
            const stepper4 = document.getElementById('stepper-icon-4');

            if (step >= 2) {
                stepper2.classList.remove('text-gray-400');
                stepper2.classList.add('text-brand-dark');
                stepper2.querySelector('span').classList.replace('bg-gray-100', 'bg-blue-100');
            } else {
                stepper2.classList.add('text-gray-400');
                stepper2.classList.remove('text-brand-dark');
                stepper2.querySelector('span').classList.replace('bg-blue-100', 'bg-gray-100');
            }

            if (step >= 3) {
                stepper3.classList.remove('text-gray-400');
                stepper3.classList.add('text-brand-dark');
                stepper3.querySelector('span').classList.replace('bg-gray-100', 'bg-blue-100');
            } else {
                stepper3.classList.add('text-gray-400');
                stepper3.classList.remove('text-brand-dark');
                stepper3.querySelector('span').classList.replace('bg-blue-100', 'bg-gray-100');
            }

            if (step >= 4) {
                stepper4.classList.remove('text-gray-400');
                stepper4.classList.add('text-brand-dark');
                stepper4.querySelector('span').classList.replace('bg-gray-100', 'bg-blue-100');
            } else {
                stepper4.classList.add('text-gray-400');
                stepper4.classList.remove('text-brand-dark');
                stepper4.querySelector('span').classList.replace('bg-blue-100', 'bg-gray-100');
            }
        }

        function filterPaket(paket) {
            const containerHari = document.getElementById('container-hari');
            const tabs = document.querySelectorAll('.tab-paket');
            
            // Update UI Tab Aktif
            tabs.forEach(t => {
                t.classList.remove('bg-white', 'text-brand-dark', 'shadow-sm');
                t.classList.add('text-slate-500');
            });
            const activeBtn = paket === '2 Hari' ? document.getElementById('btn-paket-2') : document.getElementById('btn-paket-3');
            activeBtn.classList.add('bg-white', 'text-brand-dark', 'shadow-sm');
            activeBtn.classList.remove('text-slate-500');

            // Ambil kombinasi hari unik untuk paket tersebut
            const availableHari = [...new Set(allJadwal.filter(j => j.jenis_paket === paket).map(j => j.hari))];

            containerHari.innerHTML = '';
            availableHari.forEach(hari => {
                const label = document.createElement('label');
                label.className = 'relative cursor-pointer group';
                label.innerHTML = `
                    <input type="radio" name="hari_belajar" value="${hari}" class="sr-only peer" onchange="filterJam('${paket}', '${hari}')">
                    <div class="flex items-center gap-4 px-5 py-4 border-2 border-slate-100 rounded-2xl transition-all hover:border-brand-light/30 peer-checked:border-brand-light peer-checked:bg-blue-50/50 peer-checked:ring-4 peer-checked:ring-brand-light/10">
                        <div class="w-5 h-5 rounded-full border-2 border-slate-300 flex items-center justify-center shrink-0 transition-all peer-checked:border-brand-dark peer-checked:bg-brand-dark">
                            <div class="w-2 h-2 rounded-full bg-white scale-0 peer-checked:scale-100 transition-transform"></div>
                        </div>
                        <span class="text-sm font-bold text-slate-600 peer-checked:text-brand-dark transition-colors">${hari}</span>
                    </div>
                `;
                containerHari.appendChild(label);
            });

            // Kosongkan container jam saat paket berubah agar pilihan jam sebelumnya hilang
            document.getElementById('container-jam').innerHTML = '';
        }

        function filterJam(paket, hari) {
            const containerJam = document.getElementById('container-jam');
            const sectionJam = document.getElementById('section-jam');
            
            // Cari jam yang sesuai dengan paket dan hari
            const availableSesi = allJadwal.filter(j => j.jenis_paket === paket && j.hari === hari);

            containerJam.innerHTML = '';
            availableSesi.forEach(sesi => {
                // Membersihkan format waktu HH:mm:ss menjadi HH:mm
                const mulai = sesi.jam_mulai.substring(0, 5);
                const selesai = sesi.jam_selesai.substring(0, 5);
                
                const label = document.createElement('label');
                label.className = 'relative cursor-pointer group';
                label.innerHTML = `
                    <input type="radio" name="jam_sesi" value="${sesi.id_jadwal}" class="sr-only peer">
                    <div class="flex items-center justify-center py-3.5 px-6 border-2 border-slate-100 rounded-full transition-all hover:border-brand-light/30 peer-checked:border-brand-light peer-checked:bg-blue-50/50 peer-checked:ring-4 peer-checked:ring-brand-light/10">
                        <span class="text-xs font-bold text-slate-500 peer-checked:text-brand-dark transition-colors">${mulai} - ${selesai} WIB</span>
                    </div>
                `;
                containerJam.appendChild(label);
            });
        }

        document.addEventListener("DOMContentLoaded", function() {
            // Cek URL, apakah ada tulisan ?step=...
            const urlParams = new URLSearchParams(window.location.search);
            const stepDariUrl = parseInt(urlParams.get('step'));
            
            // Jika ada step di URL, gunakan itu. Jika tidak ada, mulai dari Step 1
            const stepAwal = stepDariUrl ? stepDariUrl : 1; 

            // Tampilkan step yang sesuai secara otomatis
            showStep(stepAwal);
        });

        //HALAMAN SISWA
        //bagian dashboard siswa
        function switchTab(tabName) {
            // Sembunyikan semua tab
            document.getElementById('tab-home').classList.add('hidden');
            document.getElementById('tab-home').classList.remove('block');
            document.getElementById('tab-profile').classList.add('hidden');
            document.getElementById('tab-profile').classList.remove('block');

            // Reset warna icon jadi abu-abu (slate-400)
            document.getElementById('btn-home').classList.remove('text-blue-500');
            document.getElementById('btn-home').classList.add('text-slate-400');
            
            document.getElementById('btn-profile').classList.remove('text-blue-500');
            document.getElementById('btn-profile').classList.add('text-slate-400');

            // Tampilkan tab yang dipilih & aktifkan warnanya jadi biru (blue-500)
            if (tabName === 'home') {
                document.getElementById('tab-home').classList.remove('hidden');
                document.getElementById('tab-home').classList.add('block');
                document.getElementById('btn-home').classList.replace('text-slate-400', 'text-blue-500');
            } else if (tabName === 'profile') {
                document.getElementById('tab-profile').classList.remove('hidden');
                document.getElementById('tab-profile').classList.add('block');
                document.getElementById('btn-profile').classList.replace('text-slate-400', 'text-blue-500');
            }
        }

    // Logika Global Toggle Password Visibility (Berlaku untuk semua modal list data)
    document.addEventListener('click', function(e) {
        const btn = e.target.closest('.btn-toggle-password');
        if (btn) {
            e.preventDefault();
            const targetId = btn.getAttribute('data-target');
            const input = document.getElementById(targetId);
            const icon = btn.querySelector('i, svg');

            if (input) {
                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';
                
                // Gunakan replace agar lebih stabil dalam menukar icon
                if (isPassword) {
                    icon.classList.replace('fa-eye', 'fa-eye-slash');
                } else {
                    icon.classList.replace('fa-eye-slash', 'fa-eye');
                }
            }
        }
    });

    // --- Logika Global SweetAlert2 Toast (Flash Data) ---
    const successMsg = document.getElementById('flash-success')?.dataset.message;
    const errorMsg = document.getElementById('flash-error')?.dataset.message;

    const Toast = (typeof Swal !== 'undefined') ? Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
    }) : null;

    if (Toast) {
        if (successMsg) Toast.fire({ icon: 'success', title: successMsg });
        if (errorMsg) Toast.fire({ icon: 'error', title: errorMsg });
    }

    // --- Logika Global Konfirmasi Logout ---
    document.addEventListener('click', function(e) {
        const logoutBtn = e.target.closest('.btn-logout');
        if (logoutBtn) {
            e.preventDefault();
            const href = logoutBtn.getAttribute('href');
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Anda akan keluar dari sistem ini.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#0086C7',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Keluar!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) window.location.href = href;
            });
        }
    });
