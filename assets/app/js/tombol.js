/* ============================================================
   tombol.js — perilaku tombol bersama seluruh aplikasi.
   1. Konfirmasi aksi bahaya (data-konfirmasi) dengan SweetAlert2.
   2. Cegah form terkirim dua kali.
   3. Tutup menu Lainnya dengan Esc.
   4. Isi data-label tabel kartu di ponsel.
   ============================================================ */
(function () {
    'use strict';

    function swalSiap() {
        return typeof window.Swal !== 'undefined' || typeof window.swal !== 'undefined';
    }

    function swalApi() {
        return window.Swal || window.swal;
    }

    function tandaiSibuk(tombol, sibuk, teks) {
        if (!tombol) return;
        if (sibuk) {
            tombol.classList.add('sedang-proses');
            tombol.setAttribute('aria-busy', 'true');
            if (tombol.tagName === 'BUTTON' && tombol.dataset.teksAsli == null) {
                tombol.dataset.teksAsli = tombol.innerHTML;
                tombol.textContent = teks || tombol.getAttribute('data-proses') || 'Menyimpan…';
            }
        } else {
            tombol.classList.remove('sedang-proses');
            tombol.removeAttribute('aria-busy');
            if (tombol.tagName === 'BUTTON' && tombol.dataset.teksAsli != null) {
                tombol.innerHTML = tombol.dataset.teksAsli;
                delete tombol.dataset.teksAsli;
            }
        }
    }

    /* 1 & 2. Konfirmasi + cegah kirim ganda */
    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (!form || form.tagName !== 'FORM') return;
        if (e.defaultPrevented) return;

        // Form dengan konfirmasi khusus
        if (form.hasAttribute('data-konfirmasi') && form.dataset.dikonfirmasi !== '1') {
            e.preventDefault();

            var submitter = e.submitter || null;
            var judul = form.getAttribute('data-konfirmasi') || 'Lanjutkan aksi?';
            var teks = form.getAttribute('data-konfirmasi-teks') || '';
            var label = form.getAttribute('data-konfirmasi-label') || 'Hapus';
            var batal = form.getAttribute('data-konfirmasi-batal') || 'Batal';

            var lanjut = function () {
                form.dataset.dikonfirmasi = '1';
                if (typeof form.requestSubmit === 'function') {
                    var sah = submitter && submitter.form === form ? submitter : undefined;
                    form.requestSubmit(sah);
                } else {
                    form.submit();
                }
            };

            if (swalSiap()) {
                swalApi().fire({
                    title: judul,
                    text: teks,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#B91C1C',
                    cancelButtonColor: '#6B7280',
                    confirmButtonText: label,
                    cancelButtonText: batal
                }).then(function (r) {
                    if (r && (r.isConfirmed || r.value)) lanjut();
                });
            } else if (window.confirm(judul + (teks ? '\n' + teks : ''))) {
                lanjut();
            }
            return;
        }

        if (form.dataset.dikonfirmasi === '1') {
            delete form.dataset.dikonfirmasi;
        }

        if ((form.method || 'get').toLowerCase() === 'get') return;
        if (form.target === '_blank') return;
        if (form.hasAttribute('data-ajax') || form.hasAttribute('data-unduh')) return;
        if (form.dataset.terkirim === '1') {
            e.preventDefault();
            return;
        }

        form.dataset.terkirim = '1';
        var btn = e.submitter;
        if (!btn) {
            btn = form.querySelector('button[type="submit"], input[type="submit"]');
        }
        if (btn) {
            tandaiSibuk(btn, true);
        }
    });

    /* 3. Tutup dropdown dengan Esc */
    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape' && e.key !== 'Esc') return;
        var terbuka = document.querySelectorAll('.dropdown-menu.show');
        Array.prototype.forEach.call(terbuka, function (menu) {
            menu.classList.remove('show');
            var induk = menu.closest('.dropdown');
            if (!induk) return;
            var tombol = induk.querySelector('[data-toggle="dropdown"]');
            if (tombol) {
                tombol.setAttribute('aria-expanded', 'false');
                if (typeof window.bootstrap !== 'undefined' && window.bootstrap.Dropdown) {
                    try { window.bootstrap.Dropdown.getInstance(tombol).hide(); } catch (err) {}
                }
            }
        });
    });

    /* 4. Label kartu tabel di ponsel */
    function siapkanTabelKartu(tabel) {
        if (!tabel || !tabel.classList.contains('tabel-kartu-hp')) return;
        var header = tabel.querySelectorAll('thead th');
        if (!header.length) return;
        var label = [];
        Array.prototype.forEach.call(header, function (th) {
            label.push((th.textContent || '').replace(/\s+/g, ' ').trim());
        });
        Array.prototype.forEach.call(tabel.querySelectorAll('tbody tr'), function (tr) {
            var cells = tr.children;
            var index = 0;
            Array.prototype.forEach.call(cells, function (td) {
                if (td.tagName !== 'TD' && td.tagName !== 'TH') return;
                if (td.hasAttribute('colspan')) {
                    td.classList.add('kartu-judul');
                    td.removeAttribute('data-label');
                    return;
                }
                if (!td.classList.contains('aksi')) {
                    td.setAttribute('data-label', label[index] || '');
                }
                index++;
            });
        });
    }

    function siapkanSemuaTabel() {
        Array.prototype.forEach.call(document.querySelectorAll('table.tabel-kartu-hp'), siapkanTabelKartu);
    }

    // Dipanggil ulang oleh halaman yang menambah baris tabel lewat JavaScript.
    window.tombolSiapkanTabelKartu = siapkanSemuaTabel;

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', siapkanSemuaTabel);
    } else {
        siapkanSemuaTabel();
    }

    // DataTables menggambar ulang baris; perbarui label setelah selesai.
    if (window.jQuery) {
        window.jQuery(document).on('draw.dt init.dt', function () {
            siapkanSemuaTabel();
        });
        window.jQuery(function () {
            setTimeout(siapkanSemuaTabel, 250);
            setTimeout(siapkanSemuaTabel, 800);
        });
    } else {
        setTimeout(siapkanSemuaTabel, 500);
    }

    /* Helper global untuk konfirmasi aksi JavaScript */
    window.tombolKonfirmasi = function (opsi) {
        opsi = opsi || {};
        if (swalSiap()) {
            return swalApi().fire({
                title: opsi.title || 'Lanjutkan aksi?',
                text: opsi.text || '',
                icon: opsi.icon || 'warning',
                showCancelButton: true,
                confirmButtonColor: opsi.confirmButtonColor || '#B91C1C',
                cancelButtonColor: '#6B7280',
                confirmButtonText: opsi.confirmButtonText || 'Lanjutkan',
                cancelButtonText: opsi.cancelButtonText || 'Batal'
            }).then(function (r) {
                return !!(r && (r.isConfirmed || r.value));
            });
        }
        return Promise.resolve(window.confirm(opsi.title || 'Lanjutkan aksi?'));
    };

    window.tombolTanya = function (opsi) {
        opsi = opsi || {};
        if (swalSiap()) {
            return swalApi().fire({
                title: opsi.title || '',
                text: opsi.text || '',
                input: opsi.input || 'text',
                inputValue: opsi.inputValue == null ? '' : opsi.inputValue,
                inputPlaceholder: opsi.inputPlaceholder || '',
                inputValidator: opsi.inputValidator,
                showCancelButton: true,
                confirmButtonColor: opsi.confirmButtonColor || '#047857',
                cancelButtonColor: '#6B7280',
                confirmButtonText: opsi.confirmButtonText || 'Simpan',
                cancelButtonText: opsi.cancelButtonText || 'Batal'
            }).then(function (r) {
                if (!r || !(r.isConfirmed || r.value)) return null;
                return r.value == null ? '' : r.value;
            });
        }
        return Promise.resolve(window.prompt(opsi.title || '', opsi.inputValue == null ? '' : opsi.inputValue));
    };

    window.tombolSibuk = function (tombol, sibuk, teks) {
        tandaiSibuk(tombol, sibuk, teks);
    };
})();
