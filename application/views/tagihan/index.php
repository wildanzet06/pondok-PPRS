<?php
$rp = function ($n) { return 'Rp ' . number_format((float) $n, 0, ',', '.'); };

$tot_nominal = 0; $tot_terbayar = 0; $tot_sisa = 0;
foreach ($tagihan as $t) {
    $tot_nominal  += $t->nominal_bersih;
    $tot_terbayar += $t->terbayar;
    $tot_sisa     += $t->sisa;
}
$qs_filter = http_build_query(array_filter($filter));
?>
<div class="content-wrapper bg-white pt-4">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 align-items-center">
                <div class="col-12 col-lg-5 mb-2 mb-lg-0">
                    <h1 class="mb-0"><i class="fas fa-file-invoice-dollar text-primary mr-1"></i> Daftar Tagihan</h1>
                    <small class="text-muted">Tagihan siswa per jenis, bulan, dan status</small>
                </div>
                <div class="col-12 col-lg-7">
                    <div class="page-aksi">
                        <a href="<?= site_url('tagihan/buat'); ?>" class="btn btn-utama">
                            <i class="fas fa-plus"></i> Buat Tagihan
                        </a>
                        <div class="dropdown">
                            <button type="button" class="btn btn-sekunder dropdown-toggle"
                                    id="aksi-tagihan-lainnya" data-toggle="dropdown"
                                    aria-haspopup="true" aria-expanded="false">
                                Lainnya
                            </button>
                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="aksi-tagihan-lainnya">
                                <a href="<?= site_url('pembayaran/export_tagihan?' . $qs_filter); ?>" class="dropdown-item">
                                    <i class="fas fa-file-excel"></i>Ekspor daftar tagihan ke Excel
                                </a>
                                <a href="<?= site_url('pembayaran/tunai'); ?>" class="dropdown-item">
                                    <i class="fas fa-money-bill-wave"></i>Catat pembayaran tunai
                                </a>
                                <a href="<?= site_url('tagihan/jenis'); ?>" class="dropdown-item">
                                    <i class="fas fa-tags"></i>Kelola jenis tagihan
                                </a>
                                <a href="<?= site_url('tagihan/keringanan'); ?>" class="dropdown-item">
                                    <i class="fas fa-hand-holding-heart"></i>Atur keringanan siswa
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">&times;</button>
                    <?= $this->session->flashdata('success'); ?>
                </div>
            <?php endif; ?>
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">&times;</button>
                    <?= $this->session->flashdata('error'); ?>
                </div>
            <?php endif; ?>

            <!-- Tab Unit -->
            <?php
            $tab_qs = array();
            foreach (array('jenis_id', 'bulan', 'tahun', 'status') as $k) {
                if (!empty($filter[$k])) {
                    $tab_qs[$k] = $filter[$k];
                }
            }
            ?>
            <ul class="nav nav-tabs unit-tabs mb-3" id="tagihanUnitTabs">
                <?php
                $kode_unit_tab = array(
                    (int) unit_id_mts()   => 'mts',
                    (int) unit_id_madin() => 'madin',
                    (int) unit_id_tpq()   => 'tpq'
                );
                ?>
                <?php foreach ($unit_tab as $id_unit => $nama_unit): ?>
                    <?php
                    $kode_tab = isset($kode_unit_tab[(int) $id_unit]) ? $kode_unit_tab[(int) $id_unit] : '';
                    $aktif_tab = ((int) $unit_aktif === (int) $id_unit);
                    $qs_tab = http_build_query($tab_qs + array('unit_id' => $id_unit));
                    ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $kode_tab !== '' ? 'unit-tab-' . $kode_tab : ''; ?> <?= $aktif_tab ? 'active' : ''; ?>"
                           href="<?= site_url('tagihan?' . $qs_tab); ?>"
                           <?= $aktif_tab ? 'aria-current="page"' : ''; ?>>
                            <i class="fas <?= html_escape(unit_ikon($kode_tab)); ?>"></i>
                            <?= html_escape($nama_unit); ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <!-- Filter -->
            <div class="card card-outline card-primary">
                <div class="card-body">
                    <form method="get" action="<?= site_url('tagihan'); ?>" class="filter-keuangan" data-auto-filter>
                        <div class="form-row">
                            <div class="col-6 col-md-3">
                                <div class="form-group mb-2">
                                    <label>Jenis</label>
                                    <select name="jenis_id" class="form-control form-control-sm">
                                        <option value="">Semua jenis</option>
                                        <?php foreach ($jenis as $j): ?>
                                            <option value="<?= (int) $j->id; ?>" <?= ($filter['jenis_id'] == $j->id) ? 'selected' : ''; ?>>
                                                <?= html_escape($j->nama); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <input type="hidden" name="unit_id" value="<?= (int) $filter['unit_id']; ?>">

                            <div class="col-6 col-md-3">
                                <div class="form-group mb-2">
                                    <label>Bulan</label>
                                    <select name="bulan" class="form-control form-control-sm">
                                        <option value="">Semua bulan</option>
                                        <?php foreach ($daftar_bulan as $b): ?>
                                            <option value="<?= $b; ?>" <?= ($filter['bulan'] == $b) ? 'selected' : ''; ?>><?= $b; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-6 col-md-2">
                                <div class="form-group mb-2">
                                    <label>Tahun</label>
                                    <input type="number" name="tahun" placeholder="Tahun" min="2000" max="2100"
                                           value="<?= html_escape($filter['tahun']); ?>"
                                           class="form-control form-control-sm">
                                </div>
                            </div>

                            <div class="col-6 col-md-2">
                                <div class="form-group mb-2">
                                    <label>Status</label>
                                    <select name="status" class="form-control form-control-sm">
                                        <option value="">Semua status</option>
                                        <option value="tunggakan" <?= ($filter['status'] == 'tunggakan') ? 'selected' : ''; ?>>Belum lunas (tunggakan)</option>
                                        <option value="belum"     <?= ($filter['status'] == 'belum') ? 'selected' : ''; ?>>Belum dibayar</option>
                                        <option value="cicilan"   <?= ($filter['status'] == 'cicilan') ? 'selected' : ''; ?>>Cicilan</option>
                                        <option value="lunas"     <?= ($filter['status'] == 'lunas') ? 'selected' : ''; ?>>Lunas</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-md-2">
                                <div class="form-group mb-2">
                                    <label class="d-none d-md-block">&nbsp;</label>
                                    <div class="form-aksi">
                                        <a href="<?= site_url('tagihan'); ?>" class="btn btn-tautan btn-sm">Reset</a>
                                        <button type="submit" class="btn btn-sekunder btn-sm">
                                            <i class="fas fa-filter"></i> Tampilkan
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Ringkasan -->
            <div class="row">
                <div class="col-12 col-sm-6 col-xl-4">
                    <div class="small-box bg-info">
                        <div class="inner"><h3><?= $rp($tot_nominal); ?></h3><p>Total tagihan setelah diskon (<?= count($tagihan); ?> data)</p></div>
                        <div class="icon"><i class="fas fa-file-invoice"></i></div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-4">
                    <div class="small-box bg-success">
                        <div class="inner"><h3><?= $rp($tot_terbayar); ?></h3><p>Sudah dibayar</p></div>
                        <div class="icon"><i class="fas fa-check-circle"></i></div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-4">
                    <div class="small-box bg-danger">
                        <div class="inner"><h3><?= $rp($tot_sisa); ?></h3><p>Sisa belum dibayar</p></div>
                        <div class="icon"><i class="fas fa-exclamation-circle"></i></div>
                    </div>
                </div>
            </div>

            <!-- Tabel -->
            <div class="card card-outline card-primary">
                <div class="card-body table-responsive">
                    <table id="tableTagihan" class="table table-sm table-bordered table-striped w-100 tabel-kartu-hp">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NIS</th>
                                <th>Nama Siswa</th>
                                <th>Jenis</th>
                                <th>Unit</th>
                                <th>Periode</th>
                                <th>Tagihan</th>
                                <th>Terbayar</th>
                                <th>Sisa</th>
                                <th>Status</th>
                                <th>Jatuh Tempo</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($tagihan as $t): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= html_escape($t->nis); ?></td>
                                    <td><?= html_escape($t->nama); ?></td>
                                    <td>
                                        <?= html_escape($t->jenis_nama); ?>
                                        <?php if ($t->boleh_cicil): ?><span class="badge badge-light">cicilan</span><?php endif; ?>
                                    </td>
                                    <td><?= html_escape($t->unit_nama); ?></td>
                                    <td>
                                        <?php
                                        if ($t->periode_bulan) {
                                            echo html_escape($t->periode_bulan . ' ' . $t->periode_tahun);
                                        } elseif ($t->keterangan) {
                                            echo html_escape($t->keterangan);
                                        } else {
                                            echo '-';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($t->seikhlasnya)): ?>
                                            <span class="text-primary font-weight-bold">Seikhlasnya</span>
                                        <?php else: ?>
                                            <?= $rp($t->nominal_bersih); ?>
                                        <?php endif; ?>
                                        <?php if ((int) $t->diskon > 0): ?>
                                            <br><small class="text-muted">
                                                <s><?= $rp($t->nominal); ?></s> &minus; diskon <?= $rp($t->diskon); ?>
                                            </small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $rp($t->terbayar); ?></td>
                                    <td><?= $rp($t->sisa); ?></td>
                                    <td>
                                        <?php if ($t->gratis): ?>
                                            <span class="badge badge-primary">Gratis</span>
                                        <?php elseif ($t->status == 'lunas'): ?>
                                            <span class="badge badge-success">Lunas</span>
                                        <?php elseif ($t->status == 'cicilan'): ?>
                                            <span class="badge badge-info">Cicilan</span>
                                        <?php else: ?>
                                            <span class="badge badge-danger">Belum</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $t->jatuh_tempo ? date('d/m/Y', strtotime($t->jatuh_tempo)) : '-'; ?></td>
                                    <td class="aksi">
                                        <div class="aksi-baris">
                                        <?php if ($t->status != 'lunas' && !$t->gratis): ?>
                                            <a href="<?= site_url('pembayaran/tunai?tagihan=' . (int) $t->id); ?>"
                                               class="btn btn-xs btn-sekunder"
                                               title="Catat pembayaran tunai" aria-label="Catat pembayaran tunai">
                                                <i class="fas fa-money-bill-wave"></i> Catat tunai
                                            </a>
                                        <?php endif; ?>
                                            <?php
                                            // Tombol pengingat WhatsApp (wa.me) untuk tagihan yang belum lunas.
                                            $wa_aktif = ($t->status != 'lunas' && !$t->gratis);
                                            $wa_pesan = wa_pesan_tagihan(
                                                $t,
                                                isset($setting->nama_aplikasi) ? $setting->nama_aplikasi : '',
                                                isset($rekening) ? $rekening : array(),
                                                isset($instruksi_wa) ? $instruksi_wa : ''
                                            );
                                            $wa_link = wa_link(isset($t->hp) ? $t->hp : '', $wa_pesan);
                                            $wa_tanpa_nomor = 'https://wa.me/?text=' . rawurlencode($wa_pesan);
                                            ?>
                                            <?php if ($wa_aktif): ?>
                                                <a href="<?= $wa_link !== '' ? $wa_link : $wa_tanpa_nomor; ?>" target="_blank" rel="noopener"
                                                   class="btn btn-xs btn-sekunder"
                                                   title="<?= $wa_link !== '' ? 'Kirim pengingat WhatsApp' : 'Pilih kontak wali di WhatsApp (no. HP belum diisi)'; ?>"
                                                   aria-label="Kirim WhatsApp">
                                                    <i class="fab fa-whatsapp"></i> Kirim WhatsApp
                                                </a>
                                                <?php if ($wa_link === ''): ?>
                                                    <button type="button" class="btn btn-xs btn-sekunder"
                                                            onclick="isiHpWa(<?= (int) $t->siswa_id; ?>, '<?= html_escape(addslashes($t->nama)); ?>')"
                                                            title="Isi no. HP wali agar WA terkirim langsung"
                                                            aria-label="Isi no. HP wali">
                                                        <i class="fas fa-phone"></i> Isi no. HP
                                                    </button>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        <?php if (($t->status == 'belum' || $t->gratis) && (int) $t->terbayar === 0 && (int) $t->pending_manual === 0 && empty($t->seikhlasnya)): ?>
                                            <button type="button" class="btn btn-xs btn-sekunder"
                                                    onclick="ubahDiskon(<?= (int) $t->id; ?>, <?= (int) $t->nominal; ?>, <?= (int) $t->diskon; ?>, '<?= html_escape(addslashes($t->nama)); ?>')"
                                                    title="Atur diskon tagihan" aria-label="Atur diskon tagihan">
                                                <i class="fas fa-percent"></i> Atur diskon
                                            </button>
                                        <?php endif; ?>
                                        <?php if ((int) $t->jml_pembayaran === 0): ?>
                                            <?php
                                            $periode_hapus = $t->periode_bulan
                                                ? ($t->periode_bulan . ' ' . $t->periode_tahun)
                                                : ($t->keterangan ? $t->keterangan : '');
                                            $judul_hapus = 'Hapus tagihan ' . $t->nama . '?';
                                            $teks_hapus = 'Tagihan ' . $t->jenis_nama
                                                . ($periode_hapus !== '' ? ' ' . $periode_hapus : '')
                                                . ' akan dihapus.';
                                            ?>
                                            <?= form_open('tagihan/hapus/' . (int) $t->id, array(
                                                'class' => 'd-inline',
                                                'data-konfirmasi' => html_escape($judul_hapus),
                                                'data-konfirmasi-teks' => html_escape($teks_hapus),
                                                'data-konfirmasi-label' => 'Hapus',
                                                'data-konfirmasi-batal' => 'Batal'
                                            )); ?>
                                                <button type="submit" class="btn btn-xs btn-bahaya"
                                                        title="Hapus tagihan <?= html_escape($t->nama); ?>"
                                                        aria-label="Hapus tagihan <?= html_escape($t->nama); ?>">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </button>
                                            <?= form_close(); ?>
                                        <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </section>
</div>

<script>
    $(function () {
        $('#tableTagihan').DataTable({
            'paging': true, 'lengthChange': true, 'searching': true,
            'ordering': true, 'info': true, 'autoWidth': false,
            'language': {'emptyTable': 'Belum ada tagihan. Klik "Buat Tagihan" untuk membuatnya.'}
        });
    });

    // Ubah diskon satu tagihan: isi sama dengan nominal tagihan = gratis
    function ubahDiskon(id, nominal, diskon, nama) {
        var teks = 'Nominal tagihan: Rp ' + nominal.toLocaleString('id-ID') +
                   '. Isi ' + nominal + ' untuk GRATIS, atau 0 untuk menghapus diskon.';
        var janji = (typeof window.tombolTanya === 'function')
            ? window.tombolTanya({
                title: 'Atur diskon ' + nama,
                text: teks,
                input: 'text',
                inputValue: diskon,
                inputPlaceholder: 'Contoh: ' + nominal,
                inputValidator: function (v) {
                    if (!v || String(v).replace(/\D/g, '') === '') return 'Isi angka diskon.';
                },
                confirmButtonText: 'Simpan',
                cancelButtonText: 'Batal'
            })
            : Promise.resolve(prompt('Diskon untuk ' + nama + ' (Rp)\n' + teks, diskon));

        janji.then(function (nilai) {
            if (nilai === null || nilai === undefined) return;
            nilai = String(nilai).replace(/\D/g, '');
            if (nilai === '') { alert('Isi angka diskon.'); return; }

            var form = document.createElement('form');
            form.method = 'POST';
            form.action = '<?= site_url('tagihan/ubah_diskon/'); ?>' + id;

            function tambah(namaInput, isi) {
                var el = document.createElement('input');
                el.type = 'hidden'; el.name = namaInput; el.value = isi;
                form.appendChild(el);
            }
            tambah('diskon', nilai);
            tambah('qs', '<?= $qs_filter; ?>');
            tambah('<?= $this->security->get_csrf_token_name(); ?>', '<?= $this->security->get_csrf_hash(); ?>');

            document.body.appendChild(form);
            form.submit();
        });
    }

    // Isi no. HP wali supaya tombol WA mengirim langsung ke kontak yang benar.
    function isiHpWa(id, nama) {
        var janji = (typeof window.tombolTanya === 'function')
            ? window.tombolTanya({
                title: 'Isi no. HP wali ' + nama,
                text: 'Nomor WhatsApp wali agar pengingat tagihan terkirim langsung.',
                input: 'tel',
                inputPlaceholder: '081234567890',
                inputValidator: function (v) {
                    var angka = String(v || '').replace(/\D/g, '');
                    if (angka.length < 8 || angka.length > 15) return 'No. HP harus 8-15 digit angka.';
                },
                confirmButtonText: 'Simpan',
                cancelButtonText: 'Batal'
            })
            : Promise.resolve(prompt('No. HP/WhatsApp wali ' + nama + ':\n(contoh: 081234567890)', ''));

        janji.then(function (nilai) {
            if (nilai === null || nilai === undefined) return;
            nilai = String(nilai).replace(/\D/g, '');
            if (nilai.length < 8 || nilai.length > 15) {
                alert('No. HP harus 8-15 digit angka.');
                return;
            }

            var form = document.createElement('form');
            form.method = 'POST';
            form.action = '<?= site_url('tagihan/simpan_hp/'); ?>' + id;

            function tambah(namaInput, isi) {
                var el = document.createElement('input');
                el.type = 'hidden'; el.name = namaInput; el.value = isi;
                form.appendChild(el);
            }
            tambah('hp', nilai);
            tambah('qs', '<?= $qs_filter; ?>');
            tambah('<?= $this->security->get_csrf_token_name(); ?>', '<?= $this->security->get_csrf_hash(); ?>');

            document.body.appendChild(form);
            form.submit();
        });
    }
</script>
