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
                    initModals(); // Re-bind modal setelah update tabel
                })
                .catch(err => {
                    console.error(err);
                    tableWrapper.style.opacity = '1';
                });
            }, 400); // Delay 400ms biar server nggak kaget
        });
    }

    initModals();
});

// Initial Render
renderTable(leadsData);

/* ============================================================
   BAGIAN LOGIKA MASTER DATA JADWAL
   ============================================================ */

// 1. Konfigurasi Opsi Hari berdasarkan Jenis Paket
const hariOptions = {
    '2 Hari': ['Senin-Selasa', 'Selasa-Rabu', 'Rabu-Kamis', 'Kamis-Jumat', 'Jumat-Sabtu'],
    '3 Hari': ['Senin-Selasa-Rabu', 'Selasa-Rabu-Kamis', 'Rabu-Kamis-Jumat', 'Kamis-Jumat-Sabtu']
};

// 2. Fungsi untuk mengupdate dropdown hari secara dinamis berdasarkan paket yang dipilih
function updateHariDropdown(jenisPaket, selectElement, currentHari = '') {
    if (!selectElement) return;
    selectElement.innerHTML = '<option value="" disabled selected>Pilih Hari</option>';
    
    if (hariOptions[jenisPaket]) {
        hariOptions[jenisPaket].forEach(hari => {
            const option = document.createElement('option');
            option.value = hari;
            option.textContent = hari;
            if (hari === currentHari) option.selected = true;
            selectElement.appendChild(option);
        });
    }
}

// 3. Fungsi untuk mengatur Tab Menu Paket (aktifkan button yang diklik dan simpan nilainya)
function setActiveTab(containerId, inputId, value, onTabChange = null) {
    const container = document.getElementById(containerId);
    if (!container) return;
    const input = document.getElementById(inputId);
    const buttons = container.querySelectorAll('.tab-btn');
    
    buttons.forEach(btn => {
        const btnValue = btn.getAttribute('data-value');
        if (btnValue === value) {
            btn.classList.add('btn-gradient', 'text-white', 'shadow-lg', 'shadow-[#31C5FF]/30', 'rounded-2xl', 'hover:scale-[1.02]');
            btn.classList.remove('text-slate-500', 'hover:bg-slate-200', 'rounded-xl');
            if (input) input.value = value;
            if (onTabChange) onTabChange(value);
        } else {
            btn.classList.remove('btn-gradient', 'text-white', 'shadow-lg', 'shadow-[#31C5FF]/30', 'rounded-2xl', 'hover:scale-[1.02]');
            btn.classList.add('text-slate-500', 'hover:bg-slate-200', 'rounded-xl');
        }
    });
}

// 4. Inisialisasi Event Listener khusus untuk halaman Jadwal
document.addEventListener('DOMContentLoaded', function() {
    // --- Logika Pemilihan Paket pada Modal Tambah ---
    const tambahTabs = document.querySelectorAll('#tambah_paket_tabs .tab-btn');
    const tambahHari = document.getElementById('tambah_hari');
    
    tambahTabs.forEach(btn => {
        btn.addEventListener('click', function() {
            setActiveTab('tambah_paket_tabs', 'tambah_jenis_paket_input', this.getAttribute('data-value'), (val) => {
                updateHariDropdown(val, tambahHari);
            });
        });
    });

    // --- Logika Pemilihan Paket pada Modal Edit ---
    const editTabs = document.querySelectorAll('#edit_paket_tabs .tab-btn');
    const editHari = document.getElementById('edit_hari');
    
    editTabs.forEach(btn => {
        btn.addEventListener('click', function() {
            setActiveTab('edit_paket_tabs', 'edit_jenis_paket_input', this.getAttribute('data-value'), (val) => {
                updateHariDropdown(val, editHari);
            });
        });
    });

    // --- Menangani Klik Tombol Edit di Tabel (Mengisi data ke dalam Modal Edit) ---
    const editButtons = document.querySelectorAll('.btn-edit-jadwal');
    editButtons.forEach(button => {
        button.addEventListener('click', function() {
            const data = JSON.parse(this.getAttribute('data-jadwal'));
            setActiveTab('edit_paket_tabs', 'edit_jenis_paket_input', data.jenis_paket);
            updateHariDropdown(data.jenis_paket, editHari, data.hari);
            document.getElementById('edit_jam_mulai').value = data.jam_mulai;
            document.getElementById('edit_jam_selesai').value = data.jam_selesai;
            document.getElementById('edit_kuota_slot').value = data.kuota_slot;
            
            // Set action URL form agar mengarah ke route update yang benar
            const form = document.getElementById('form-edit-jadwal');
            if (form && typeof JADWAL_UPDATE_URL !== 'undefined') {
                form.action = JADWAL_UPDATE_URL + '/' + data.id_jadwal;
            }
            
            // Tampilkan Modal Edit menggunakan instance Flowbite
            if (typeof Modal !== 'undefined') {
                const modal = new Modal(document.getElementById('modal-edit'));
                modal.show();
            }
        });
    });

    // --- Menangani Konfirmasi Hapus Data dengan SweetAlert2 ---
    const hapusButtons = document.querySelectorAll('.btn-hapus');
    hapusButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const href = this.getAttribute('href');
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: "Apakah kamu yakin?",
                    text: "Data jadwal ini akan dihapus secara permanen!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Hapus",
                    cancelButtonText: "Batalkan",
                    reverseButtons: true, 
                    buttonsStyling: false, 
                    customClass: {
                        popup: 'rounded-xl p-10',
                        title: 'text-slate-700 text-xl font-extrabold',
                        htmlContainer: 'text-slate-500 text-sm',
                        confirmButton: 'btn-gradient px-8 py-3 rounded-2xl font-bold text-sm text-white shadow-lg shadow-[#31C5FF]/30 ml-3',
                        cancelButton: 'bg-white px-8 py-3 border border-slate-200 rounded-2xl font-bold text-sm text-slate-500 hover:bg-slate-100 transition-all'
                    }
                }).then((result) => {
                    if (result.isConfirmed) window.location.href = href;
                });
            } else if (confirm('Hapus data?')) {
                window.location.href = href;
            }
        });
    });
});