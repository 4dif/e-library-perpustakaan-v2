/* =====================================================================
   E-LIBRARY KOMPLEKS TNI - Script Tambahan (FITUR TAMBAHAN)
   Tidak mengubah script asli, hanya menambah perilaku.
   ===================================================================== */
(function () {
    // ---------- Konfirmasi hapus / reset password dengan SweetAlert2 ----------
    // Dipasang pada fase "capture" sehingga dialog confirm() bawaan diganti dengan
    // dialog SweetAlert yang lebih menarik. Jika SweetAlert tidak termuat, script asli tetap berjalan.
    document.addEventListener('click', function (e) {
        if (typeof Swal === 'undefined') return;
        var btn = e.target.closest('.hapus-data, .reset-password');
        if (!btn) return;

        e.preventDefault();
        e.stopImmediatePropagation();

        var isReset = btn.classList.contains('reset-password');
        var $btn = window.jQuery ? jQuery(btn) : null;
        var nama = $btn ? $btn.closest('tr').find('.nama-user').text().trim() : '';

        // Form tujuan (khusus modal kategori memakai form hapus terpisah)
        var form = btn.closest('#categoryModal') ? document.getElementById('hapusKategoriForm') : btn.closest('form');
        if (!form) return;

        Swal.fire({
            title: isReset ? 'Reset password?' : 'Hapus data?',
            html: isReset
                ? 'Password user <b>' + nama + '</b> akan direset menjadi <code>password</code>.'
                : (nama ? 'Data user <b>' + nama + '</b> akan dihapus permanen.' : 'Data yang dihapus tidak dapat dikembalikan.'),
            icon: isReset ? 'question' : 'warning',
            showCancelButton: true,
            confirmButtonText: isReset ? 'Ya, reset' : 'Ya, hapus',
            cancelButtonText: 'Batal',
            confirmButtonColor: isReset ? '#0ea5e9' : '#ef4444',
            cancelButtonColor: '#6b7280',
            reverseButtons: true
        }).then(function (r) {
            if (r.isConfirmed) form.submit();
        });
    }, true);

    // ---------- Tombol kembali ke atas ----------
    document.addEventListener('DOMContentLoaded', function () {
        var top = document.createElement('button');
        top.id = 'btnTop';
        top.title = 'Kembali ke atas';
        top.innerHTML = '<i class="fas fa-arrow-up"></i>';
        top.onclick = function () { window.scrollTo({ top: 0, behavior: 'smooth' }); };
        document.body.appendChild(top);
        window.addEventListener('scroll', function () {
            top.style.display = window.scrollY > 300 ? 'block' : 'none';
        });

        // ---------- Lihat/sembunyikan password ----------
        document.querySelectorAll('input[type="password"]').forEach(function (input) {
            if (input.dataset.noToggle !== undefined) return;
            var group = input.closest('.input-group');
            var toggle = document.createElement('span');
            toggle.className = 'toggle-password';
            toggle.innerHTML = '<i class="far fa-eye"></i>';
            toggle.title = 'Lihat password';
            toggle.onclick = function () {
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                toggle.innerHTML = show ? '<i class="far fa-eye-slash"></i>' : '<i class="far fa-eye"></i>';
            };
            if (group) {
                var text = group.querySelector('.input-group-text');
                if (text) { text.innerHTML = ''; text.appendChild(toggle); }
            } else {
                // Ikon diletakkan di label agar struktur input (dan pesan validasinya) tidak berubah
                var label = input.id ? document.querySelector('label[for="' + input.id + '"]') : null;
                if (!label) label = input.parentNode.querySelector('label');
                if (label) {
                    toggle.style.cssText = 'float:right;color:#6b7280;font-weight:400;margin-left:8px;';
                    label.style.display = 'block';
                    label.appendChild(toggle);
                }
            }
        });
    });

    // ---------- Mode gelap (admin) ----------
    window.elToggleDarkMode = function () {
        var dark = !document.body.classList.contains('dark-mode');
        try { localStorage.setItem('el-dark', dark ? '1' : '0'); } catch (e) {}
        elApplyDarkMode(dark);
    };
    window.elApplyDarkMode = function (dark) {
        document.body.classList.toggle('dark-mode', dark);
        var nav = document.querySelector('.main-header');
        if (nav) {
            nav.classList.toggle('navbar-dark', dark);
            nav.classList.toggle('navbar-white', !dark);
            nav.classList.toggle('navbar-light', !dark);
        }
        var icon = document.getElementById('darkModeIcon');
        if (icon) icon.className = dark ? 'fas fa-sun' : 'fas fa-moon';
    };
    // PERBAIKAN: pindahkan semua modal ke <body> agar tidak terkurung di dalam wrapper konten
    // (elemen beranimasi / ber-transform membuat modal position:fixed terpotong).
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.modal').forEach(function (m) {
            if (m.parentNode !== document.body) document.body.appendChild(m);
        });
    });

    document.addEventListener('DOMContentLoaded', function () {
        var dark = false;
        try { dark = localStorage.getItem('el-dark') === '1'; } catch (e) {}
        if (document.querySelector('.main-header')) elApplyDarkMode(dark);
    });
})();
