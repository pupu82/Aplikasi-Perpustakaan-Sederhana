document.addEventListener('DOMContentLoaded', function() {
    
    // ==========================================
    // 1. AUTO-DATE & KALKULASI DENDA REAL-TIME
    // ==========================================
    const tglPinjam = document.getElementById('tanggal_pinjam');
    const tglKembali = document.getElementById('tanggal_kembali');
    const previewDenda = document.getElementById('preview_denda');

    if (tglPinjam && tglKembali) {
        // Set tanggal pinjam ke hari ini
        const today = new Date().toISOString().split('T')[0];
        tglPinjam.value = today;

        // Set tanggal kembali otomatis +7 hari
        const dueDate = new Date();
        dueDate.setDate(dueDate.getDate() + 7);
        tglKembali.value = dueDate.toISOString().split('T')[0];

        // Fungsi hitung denda
        function hitungDenda() {
            const tglP = new Date(tglPinjam.value);
            const tglK = new Date(tglKembali.value);
            const sekarang = new Date();

            // Percabangan validasi tanggal
            if (tglK < tglP) {
                tglKembali.setCustomValidity('Tanggal kembali harus setelah tanggal pinjam');
            } else {
                tglKembali.setCustomValidity('');
            }

            let denda = 0;
            // Percabangan hitung keterlambatan
            if (sekarang > tglK) {
                const selisihMs = Math.abs(sekarang - tglK);
                const selisihHari = Math.ceil(selisihMs / (1000 * 60 * 60 * 24));
                const dendaPerHari = 1000;

                // Perulangan untuk simulasi akumulasi denda
                for (let i = 0; i < selisihHari; i++) {
                    denda += dendaPerHari;
                }
            }

            if (previewDenda) {
                previewDenda.textContent = `Estimasi Denda: Rp ${denda.toLocaleString('id-ID')}`;
                previewDenda.className = denda > 0 ? 'text-danger fw-bold' : 'text-success fw-bold';
            }
        }

        tglPinjam.addEventListener('change', hitungDenda);
        tglKembali.addEventListener('change', hitungDenda);
        hitungDenda(); // Jalankan saat halaman dimuat
    }

    // ==========================================
    // 2. VALIDASI FORM CLIENT-SIDE
    // ==========================================
    const semuaForm = document.querySelectorAll('form');
    semuaForm.forEach(form => {
        form.addEventListener('submit', function(e) {
            let valid = true;
            const requiredInputs = form.querySelectorAll('input[required], select[required], textarea[required]');

            requiredInputs.forEach(input => {
                if (!input.value.trim()) {
                    valid = false;
                    input.classList.add('is-invalid');
                } else {
                    input.classList.remove('is-invalid');
                }
            });

            // Validasi format email khusus
            const emailInput = form.querySelector('input[type="email"]');
            if (emailInput && emailInput.value) {
                const regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!regexEmail.test(emailInput.value)) {
                    valid = false;
                    emailInput.classList.add('is-invalid');
                }
            }

            // Validasi format NIM (contoh: harus angka, min 5 digit)
            const nimInput = form.querySelector('input[name="nim"]');
            if (nimInput && nimInput.value) {
                const regexNIM = /^\d{5,}$/;
                if (!regexNIM.test(nimInput.value)) {
                    valid = false;
                    nimInput.classList.add('is-invalid');
                }
            }

            if (!valid) {
                e.preventDefault();
                tampilkanToast('Mohon lengkapi dan perbaiki data yang salah!', 'danger');
            }
        });
    });

    // ==========================================
    // 3. SISTEM TOAST NOTIFICATION (Vanilla JS)
    // ==========================================
    function tampilkanToast(pesan, tipe = 'success') {
        let container = document.getElementById('toast-wrapper');
        if (!container) {
            container = document.createElement('div');
            container.id = 'toast-wrapper';
            container.className = 'position-fixed top-0 end-0 p-3';
            container.style.zIndex = '9999';
            document.body.appendChild(container);
        }

        const toast = document.createElement('div');
        toast.className = `toast align-items-center text-white bg-${tipe} border-0 mb-2`;
        toast.setAttribute('role', 'alert');
        toast.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">${pesan}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" onclick="this.parentElement.parentElement.remove()"></button>
            </div>
        `;
        container.appendChild(toast);

        // Hapus otomatis setelah 4 detik
        setTimeout(() => toast.remove(), 4000);
    }

    // ==========================================
    // 4. DARK MODE TOGGLE (LocalStorage)
    // ==========================================
    const btnTheme = document.getElementById('btn-theme');
    if (btnTheme) {
        const temaTersimpan = localStorage.getItem('tema') || 'light';
        document.body.classList.toggle('dark-mode', temaTersimpan === 'dark');
        document.documentElement.classList.toggle('dark-mode', temaTersimpan === 'dark');
        updateTombolTheme();

        btnTheme.addEventListener('click', () => {
            document.body.classList.toggle('dark-mode');
            document.documentElement.classList.toggle('dark-mode');
            const isDark = document.body.classList.contains('dark-mode');
            localStorage.setItem('tema', isDark ? 'dark' : 'light');
            updateTombolTheme();
        });

        function updateTombolTheme() {
            const isDark = document.body.classList.contains('dark-mode');
            btnTheme.innerHTML = isDark ? '<i class="fas fa-sun me-1"></i>Light' : '<i class="fas fa-moon me-1"></i>Dark';
        }
    }

    // ==========================================
    // 5. LIVE SEARCH TABLE (Tanpa Reload)
    // ==========================================
    const inputCari = document.querySelector('input[name="cari"]');
    if (inputCari) {
        inputCari.addEventListener('input', function() {
            const keyword = this.value.toLowerCase();
            const tabel = this.closest('.card-body').querySelector('table');
            if (!tabel) return;

            const baris = tabel.querySelectorAll('tbody tr');
            let ketemu = 0;

            // Perulangan filter baris tabel
            baris.forEach(baris => {
                const teks = baris.textContent.toLowerCase();
                const cocok = teks.includes(keyword);
                baris.style.display = cocok ? '' : 'none';
                if (cocok) ketemu++;
            });

            // Percabangan notifikasi jika kosong
            if (ketemu === 0 && keyword !== '') {
                tampilkanToast('Data tidak ditemukan', 'warning');
            }
        });
    }
});