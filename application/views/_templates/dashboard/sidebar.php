<style>
    /* Sakelar kecil tampil/sembunyi fitur tersembunyi di panel pengguna. */
    .user-panel .info { min-width: 0; }
    .user-panel-baris { display: flex; align-items: center; gap: .5rem; }
    .user-panel-baris .user-panel-nama {
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .fitur-toggle-form { display: flex; flex: 0 0 auto; margin: 0; }
    .fitur-toggle {
        position: relative;
        flex: 0 0 auto;
        width: 34px;
        height: 18px;
        padding: 0;
        border: 0;
        background: transparent;
        cursor: pointer;
        line-height: 0;
    }
    .fitur-toggle-slider {
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
        background: rgba(255, 255, 255, .22);
        border: 1px solid rgba(255, 255, 255, .45);
        border-radius: 999px;
        transition: background-color .15s ease, border-color .15s ease;
    }
    .fitur-toggle-slider::before {
        content: '';
        position: absolute;
        top: 2px;
        left: 2px;
        width: 12px;
        height: 12px;
        background: #fff;
        border-radius: 50%;
        box-shadow: 0 1px 2px rgba(0, 0, 0, .25);
        transition: transform .15s ease;
    }
    .fitur-toggle:hover .fitur-toggle-slider { border-color: #f0ad4e; }
    .fitur-toggle:focus { outline: 0; }
    .fitur-toggle:focus-visible .fitur-toggle-slider { box-shadow: 0 0 0 2px rgba(240, 173, 78, .55); }
    .fitur-toggle.aktif .fitur-toggle-slider {
        background: #f0ad4e;
        border-color: #f0ad4e;
    }
    .fitur-toggle.aktif .fitur-toggle-slider::before { transform: translateX(16px); }
</style>

<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-light-teal my-shadow">
    <!-- Brand Logo -->
    <div class="brand-link bg-white db-brand-row">
        <a href="<?= base_url(); ?>" class="db-brand-home" aria-label="Beranda">
            <?php
            $logo_app = (isset($setting) && !empty($setting->logo_kiri))
                ? base_url() . $setting->logo_kiri
                : base_url() . 'assets/img/favicon.png';
            $nama_app = isset($setting) && !empty($setting->nama_aplikasi) ? $setting->nama_aplikasi : 'CBT';
            ?>
            <img src="<?= $logo_app ?>" alt="App Logo" class="brand-image" style="opacity: .8">
            <span class="brand-text font-weight-light"><?= $nama_app ?></span>
        </a>
        <button type="button" class="db-sidebar-close d-lg-none" id="db-sidebar-close" aria-label="Tutup menu" title="Tutup menu">
            <i class="fas fa-times" aria-hidden="true"></i><span class="db-sidebar-close-text">Tutup</span>
        </button>
    </div>

    <!-- Sidebar -->
    <div class="sidebar">
        <?php
        $avatar = (isset($profile) && !empty($profile->foto))
            ? base_url() . $profile->foto
            : base_url() . 'assets/adminlte/dist/img/avatar5.png';
        $nama_user = (isset($profile) && !empty($profile->nama_lengkap)) ? $profile->nama_lengkap : 'NoName';
        $jabatan   = (isset($profile) && !empty($profile->jabatan)) ? $profile->jabatan : 'Admin';
        ?>
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel border-0 d-flex mt-3 mb-3">
            <div class="image">
                <img src="<?= $avatar ?>" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <div class="user-panel-baris">
                    <a href="#" class="user-panel-nama" style="line-height: 1">
                        <?= $nama_user ?>
                    </a>
                    <?php if ($this->ion_auth->is_admin()) : ?>
                        <?php $fitur_tersembunyi_aktif = $this->session->userdata('tampilkan_fitur_tersembunyi') === '1'; ?>
                        <?= form_open('fitur/toggle', array('class' => 'fitur-toggle-form')) ?>
                        <button type="submit" class="fitur-toggle <?= $fitur_tersembunyi_aktif ? 'aktif' : ''; ?>"
                                role="switch"
                                aria-checked="<?= $fitur_tersembunyi_aktif ? 'true' : 'false'; ?>"
                                title="<?= $fitur_tersembunyi_aktif ? 'Sembunyikan fitur tersembunyi' : 'Tampilkan fitur tersembunyi'; ?>">
                            <span class="fitur-toggle-slider"></span>
                            <span class="sr-only"><?= $fitur_tersembunyi_aktif ? 'Sembunyikan fitur tersembunyi' : 'Tampilkan fitur tersembunyi'; ?></span>
                        </button>
                        <?= form_close() ?>
                    <?php endif; ?>
                </div>
                <small class="text-muted d-block">
                    <?= $jabatan ?>
                </small>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2 mb-5">
            <ul class="nav nav-pills nav-sidebar flex-column nav-child-indent"
                id="tree-menus" data-widget="treeview" role="menu" data-accordion="false">
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>

<script>
(function() {
    try {
        // base_url: pakai yang global jika ada, kalau tidak pakai dari PHP
        var base_url = (typeof window.base_url !== 'undefined' && window.base_url)
            ? window.base_url
            : '<?= base_url() ?>';

        // Fallback logout jika belum didefinisikan di header/footer
        if (typeof window.logout !== 'function') {
            window.logout = function () {
                try { localStorage.removeItem('garudaCBT.login'); } catch (e) {}
                window.location.href = base_url + 'auth/logout';
            };
        }

        var page = '<?= $this->uri->segment(1) ?>';
        var pageact = '<?= $this->uri->segment(2) ?>';

        var menus = [
            {
                'header': 'HOME', 'cbt': '1',
                'menu': [
                    {'name': 'Beranda', 'link': 'dashboard', 'icon': 'fas fa-desktop', 'cbt': '1'},
                    <?php if ($this->ion_auth->in_group('siswa')): ?>
                    {'name': 'Ekstrakurikuler', 'link': 'siswa/ekstra', 'icon': 'fas fa-chess'},
                    <?php endif; ?>
                    {
                        'name': 'Keuangan', 'icon': 'fas fa-money-bill-wave', 'cbt': '1',
                        'submenu': [
                            // Disederhanakan: 2 menu utama, fitur tagihan diakses dari dalam Pembayaran SPP
                            {'name': 'SPP & Tagihan', 'link': 'pembayaran', 'icon': 'fas fa-receipt'},
                            {'name': 'Buku Kas', 'link': 'kas', 'icon': 'fas fa-cash-register'}
                        ]
                    },
                    {
                        'name': 'Statistik sekolah', 'link': 'statistik', 'icon': 'fas fa-chart-pie', 'cbt': '1'
                    },
                    {
                        'name': 'Data umum', 'icon': 'fas fa-server', 'cbt': '1',
                        'submenu': [
                            {'name':"Tahun Pelajaran", 'link':"datatahun", 'icon': 'far fa-calendar-check'},
                            {'name':"Mata Pelajaran", 'link':"datamapel", 'icon': 'fa fa-book', 'tersembunyi': true},
                            {'name':"Siswa", 'link':"datasiswa", 'icon': 'fa fa-users'},
                            {'name':"Unit Murid", 'link':"unitsiswa", 'icon': 'fas fa-layer-group', 'tersembunyi': true},
                            {'name':"Ekstrakurikuler", 'link':"dataekstra", 'icon': 'fa fa-chess', 'tersembunyi': true},
                            {'name':"Guru", 'link':"dataguru", 'icon': 'fa fa-chalkboard-teacher'}
                        ]
                    },
                    {
                        'name': 'Data E-Learning', 'icon': 'fas fa-chalkboard', 'cbt': '0', 'tersembunyi': true,
                        'submenu': [
                            {'name': "Jadwal Pelajaran", 'link': "kelasjadwal", 'icon': 'fa fa-calendar-alt'},
                            {'name': "Materi", 'link': "kelasmateri/materi", 'icon': 'fa fa-pencil-ruler'},
                            {'name': "Tugas", 'link': "kelasmateri/tugas", 'icon': 'fa fa-drafting-compass'},
                            {'name': "Jadwal Materi/Tugas", 'link': "kelasmaterijadwal", 'icon': 'fa fa-calendar-alt'},
                        ]
                    },
                    {
                        'name': 'Pengumuman', 'link': 'pengumuman', 'icon': 'fas fa-bullhorn', 'cbt': '1', 'tersembunyi': true
                    },
                ]
            },
            {
                'header': 'UJIAN SEKOLAH', 'cbt': '1', 'tersembunyi': true,
                'menu': [
                    {'name': 'Daftar Ujian', 'link': 'ujiansekolah', 'icon': 'fas fa-clipboard-list', 'cbt': '1'},
                    {'name': 'Kumpulan Soal', 'link': 'cbtbanksoal', 'icon': 'far fa-folder-open', 'cbt': '1'},
                    {'name': 'Pengaturan Ujian', 'link': 'ujiansekolah/pengaturan', 'icon': 'fas fa-cog', 'cbt': '1'},
                    {'name': 'Hasil Ujian', 'link': 'ujiansekolah/hasil', 'icon': 'fas fa-chart-bar', 'cbt': '1'},
                ]
            },
            {
                'header': 'PELAKSANAAN', 'cbt': '1',
                'menu': [
                    {
                        'name': 'Presensi kelas', 'icon': 'fas fa-user-check', 'cbt': '1',
                        'submenu': [
                            {'name': 'Isi Presensi', 'link': 'presensi', 'icon': 'fas fa-clipboard-check'},
                            {'name': 'Rekap Presensi', 'link': 'presensi/rekap', 'icon': 'fas fa-chart-bar'}
                        ]
                    },
                    {
                        'name': 'Poin pelanggaran', 'icon': 'fas fa-exclamation-triangle', 'cbt': '1',
                        'submenu': [
                            {'name': 'Input Pelanggaran', 'link': 'pelanggaran', 'icon': 'fas fa-edit'},
                            {'name': 'Rekap Pelanggaran', 'link': 'pelanggaran/rekap', 'icon': 'fas fa-chart-bar'},
                            {'name': 'Surat Peringatan', 'link': 'pelanggaran/surat', 'icon': 'fas fa-file-alt'}
                        ]
                    },
                    {
                        'name': 'Hasil E-Learning', 'icon': 'fas fa-microscope', 'cbt': '0', 'tersembunyi': true,
                        'submenu': [
                            {'name': 'Nilai Harian', 'link':"kelasstatus", 'icon': 'far fa-clipboard'},
                            {'name': 'Kehadiran Harian', 'link':"kelasabsensiharian", 'icon': 'fa fa-user-check'},
                            {'name': 'Kehadiran Bulanan', 'link':"kelasabsensibulanan", 'icon': 'fa fa-tasks'},
                            {'name': 'Rekap Nilai', 'link':"kelasnilai", 'icon': 'fa fa-trophy'},
                        ]
                    },
                ]
            },
            {
                'header': 'RAPOR', 'cbt': '1', 'tersembunyi': true,
                'menu': [
                    {'name': 'Setting Rapor', 'link': 'rapor', 'icon': 'fas fa-book', 'cbt': '1'},
                    {'name': 'Kumpulan Nilai Rapor', 'link': 'bukurapor', 'icon': 'fas fa-book', 'cbt': '0'},
                    {'name': 'Alumni', 'link': 'dataalumni', 'icon': 'fa fa-users', 'cbt': '0'},
                ]
            },
            {
                'header': 'PENGATURAN',  'cbt': '1',
                'menu': [
                    {'name': 'Profile Sekolah', 'link': 'settings', 'icon': 'fas fa-university', 'cbt': '1'},
                    {
                        'name': 'User Management', 'icon': 'fa fa-users-cog', 'cbt': '1',
                        'submenu': [
                            {'name': 'Administrator', 'link':"useradmin", 'icon': 'fas fa-cog'},
                            {'name': 'Guru', 'link':"userguru", 'icon': 'fas fa-user-tie'},
                            {'name': 'Siswa', 'link':"usersiswa", 'icon': 'fas fa-users'},
                            {'name': 'Log', 'link':"userlog", 'icon': 'fas fa-history'}
                        ]
                    },
                    {
                        'name': 'Database', 'icon': 'fa fa-users-cog', 'cbt': '1',
                        'submenu': [
                            {'name': 'Backup', 'link':"dbmanager", 'icon': 'fas fa-database'},
                            {'name': 'Backup Otomatis', 'link':"backup", 'icon': 'fas fa-clock'},
                            {'name': 'Data Manager', 'link':"dbclear", 'icon': 'fas fa-database'},
                        ]
                    },
                ]
            },
            {'name': 'Keluar', 'link': 'auth/logout', 'icon': 'fas fa-sign-out-alt',  'cbt': '1'},
        ];

        var isLogin = null;
        try { isLogin = localStorage.getItem('garudaCBT.login'); } catch (e) {}
        var isCbtMode = isLogin ? isLogin === '1' : false;
        var tampilkanTersembunyi = <?= $this->session->userdata('tampilkan_fitur_tersembunyi') === '1' ? 'true' : 'false' ?>;
        var htmlMenu = '';

        // Menentukan submenu aktif.
        // Link tanpa "/" (mis. "pembayaran") hanya aktif jika segment 2 bukan
        // milik submenu lain yang berawalan sama (setting_spp / laporan).
        function isSubActive(sub, allSubs) {
            if (sub.link.indexOf('/') !== -1) {
                return (page + '/' + pageact) === sub.link;
            }
            if (page !== sub.link) return false;
            var others = allSubs.filter(function (s) {
                return s.link.indexOf(sub.link + '/') === 0;
            }).map(function (s) {
                return s.link.split('/')[1];
            });
            return others.indexOf(pageact) === -1;
        }

        menus.forEach(function (header) {
            if (isCbtMode && header.cbt === '0') {
                return;
            }
            if (header.tersembunyi && !tampilkanTersembunyi) {
                return;
            }
            if (header.header) {
                htmlMenu += '<li class="nav-header">' + header.header + '</li>';
                header.menu.forEach(function (menu) {
                    if (isCbtMode && menu.cbt === '0') {
                        return;
                    }
                    if (menu.tersembunyi && !tampilkanTersembunyi) {
                        return;
                    }
                    if (menu.submenu) {
                        var subs = menu.submenu.filter(function (item) {
                            return !(item.tersembunyi && !tampilkanTersembunyi);
                        }).map(function (item) {
                            if (item['link'].indexOf('/') !== -1) {
                                return item['link'].split('/')[1];
                            } else return item['link'];
                        });
                        var opened = (subs.indexOf(pageact) !== -1 || subs.indexOf(page) !== -1);
                        var isOpen = opened ? 'menu-open' : '';
                        var isActive = opened ? 'active' : '';
                        htmlMenu += '<li class="nav-item has-treeview ' + isOpen + '">';
                        htmlMenu += '<a href="#" class="nav-link ' + isActive + '">';
                        htmlMenu += '<i class="nav-icon ' + menu.icon + '" aria-hidden="true"></i>';
                        htmlMenu += '<p>' + menu.name + '<i class="fas fa-angle-left right" aria-hidden="true"></i></p>';
                        htmlMenu += '</a><ul class="nav nav-treeview">';
                        menu.submenu.forEach(function (sub) {
                            if (sub.tersembunyi && !tampilkanTersembunyi) {
                                return;
                            }
                            var subActive = isSubActive(sub, menu.submenu) ? 'active' : '';
                            htmlMenu += '<li class="nav-item">';
                            htmlMenu += '<a href="' + base_url + sub.link + '" class="nav-link ' + subActive + '">';
                            htmlMenu += '<i class="' + sub.icon + ' nav-icon" aria-hidden="true"></i>';
                            htmlMenu += '<p>' + sub.name + '</p>';
                            htmlMenu += '</a></li>';
                        });
                        htmlMenu += '</ul></li>';
                    } else {
                        var menuPath = page + '/' + pageact;
                        var menuActive = (page === menu.link || menuPath === menu.link) ? 'active' : '';
                        htmlMenu += '<li class="nav-item"><a href="' + base_url + menu.link + '" class="nav-link ' + menuActive + '">';
                        htmlMenu += '<i class="nav-icon ' + menu.icon + '" aria-hidden="true"></i>';
                        htmlMenu += '<p>' + menu.name + '</p>';
                        htmlMenu += '</a></li>';
                    }
                });
            } else {
                htmlMenu += '<hr /><li class="nav-item">';
                htmlMenu += '<a href="#" onclick="logout()" class="nav-link menu-logout">';
                htmlMenu += '<i class="' + header.icon + ' nav-icon" aria-hidden="true"></i>';
                htmlMenu += '<p>' + header.name + '</p>';
                htmlMenu += '</a></li>';
            }
        });

        var treeMenu = document.getElementById('tree-menus');
        if (treeMenu) {
            treeMenu.innerHTML = htmlMenu;
        }

        // Drawer mobile (PushMenu AdminLTE): tombol Tutup / Esc / klik overlay menutup menu.
        function closeMobileSidebar() {
            if (window.innerWidth > 991.98) return;
            var $btn = window.jQuery ? window.jQuery('[data-widget="pushmenu"]') : null;
            if ($btn && $btn.length && typeof $btn.PushMenu === 'function') {
                $btn.PushMenu('collapse');
                return;
            }
            document.body.classList.remove('sidebar-open');
            document.body.classList.add('sidebar-closed', 'sidebar-collapse');
        }
        var closeBtn = document.getElementById('db-sidebar-close');
        if (closeBtn) {
            closeBtn.addEventListener('click', function (e) {
                e.preventDefault();
                closeMobileSidebar();
            });
        }
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' || e.key === 'Esc') closeMobileSidebar();
        });
        // Klik link menu di mobile: biarkan navigasi, tapi pastikan menu tertutup saat kembali.
        if (treeMenu) {
            treeMenu.addEventListener('click', function (e) {
                var a = e.target && e.target.closest ? e.target.closest('a.nav-link') : null;
                if (!a) return;
                var href = a.getAttribute('href') || '';
                if (href && href !== '#' && window.innerWidth <= 991.98) {
                    closeMobileSidebar();
                }
            });
        }
    } catch (err) {
        console.error('Sidebar menu error:', err);
    }
})();
</script>
