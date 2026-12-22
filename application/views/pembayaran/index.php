<div class="content-wrapper bg-white pt-4">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 align-items-center">
                <div class="col-12 col-lg-6 mb-2 mb-lg-0">
                    <h1 class="mb-0"><i class="fa fa-money text-primary mr-1"></i> Manajemen Pembayaran SPP</h1>
                    <small class="text-muted">Verifikasi pembayaran transfer dan pantau penerimaan SPP</small>
                </div>
                <div class="col-12 col-lg-6">
                    <style>
                        #aksi-pembayaran .info-box { min-height: 100px; }
                    </style>
                </div>
            </div>
        </div>
    </section>

    <?php $this->load->view('pembayaran/_nav_tabs'); ?>

    <section class="content">
        <div class="container-fluid">
            <?php if($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <?= $this->session->flashdata('error'); ?>
                </div>
            <?php endif; ?>

            <?php if($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <?= $this->session->flashdata('success'); ?>
                </div>
            <?php endif; ?>

            <!-- Ringkasan pembayaran -->
            <div class="row">
                <div class="col-12 col-md-4">
                    <div class="info-box bg-success">
                        <span class="info-box-icon"><i class="fas fa-coins"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Uang masuk bulan ini</span>
                            <span class="info-box-number">Rp <?= number_format($penerimaan_bulan_ini, 0, ',', '.'); ?></span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="info-box bg-warning">
                        <span class="info-box-icon"><i class="fas fa-hourglass-half"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Bukti transfer menunggu dicek</span>
                            <span class="info-box-number"><?= (int) $total_pending; ?></span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="info-box bg-info">
                        <span class="info-box-icon"><i class="fas fa-file-invoice-dollar"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total tagihan belum lunas</span>
                            <span class="info-box-number">Rp <?= number_format($total_belum_lunas, 0, ',', '.'); ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <?php if ($tab_pembayaran === 'ringkasan'): ?>
                <?php if ((int) $total_pending > 0): ?>
                    <div class="alert alert-warning d-flex flex-wrap justify-content-between align-items-center">
                        <span><i class="fas fa-bell mr-1"></i> Ada <?= (int) $total_pending; ?> bukti transfer yang perlu diperiksa.</span>
                        <a href="<?= site_url('pembayaran?tab=pending'); ?>" class="btn btn-sm btn-warning mt-2 mt-md-0">
                            Periksa Sekarang
                        </a>
                    </div>
                <?php endif; ?>
                <div class="row mb-3" id="aksi-pembayaran">
                    <div class="col-12 col-md-4 mb-2">
                        <a href="<?= site_url('pembayaran/tunai'); ?>" class="btn btn-success btn-lg btn-block">
                            <i class="fas fa-money-bill-wave mr-1"></i> Catat Bayar Tunai
                        </a>
                    </div>
                    <div class="col-12 col-md-4 mb-2">
                        <a href="<?= site_url('pembayaran?tab=pending'); ?>" class="btn btn-warning btn-lg btn-block">
                            <i class="fas fa-search mr-1"></i> Cek Bukti Transfer
                            <?php if ((int) $total_pending > 0): ?>
                                <span class="badge badge-light ml-1"><?= (int) $total_pending; ?></span>
                            <?php endif; ?>
                        </a>
                    </div>
                    <div class="col-12 col-md-4 mb-2">
                        <a href="<?= site_url('tagihan/buat'); ?>" class="btn btn-primary btn-lg btn-block">
                            <i class="fas fa-plus mr-1"></i> Buat Tagihan Baru
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($tab_pembayaran === 'riwayat'): ?>
                <div class="card card-outline card-primary">
                    <div class="card-body">
                        <form method="get" action="<?= site_url('pembayaran'); ?>" class="form-row align-items-end">
                            <input type="hidden" name="tab" value="riwayat">
                            <div class="form-group col-6 col-md-3 mb-2">
                                <label for="filter-bulan">Bulan</label>
                                <select id="filter-bulan" name="bulan" class="form-control">
                                    <option value="">Semua bulan</option>
                                    <?php foreach ($this->Pembayaran_model->daftar_bulan as $bulan): ?>
                                        <option value="<?= html_escape($bulan); ?>" <?= $filter_riwayat['bulan'] === $bulan ? 'selected' : ''; ?>>
                                            <?= html_escape($bulan); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group col-6 col-md-2 mb-2">
                                <label for="filter-tahun">Tahun</label>
                                <input id="filter-tahun" type="number" name="tahun" min="2000" max="2100"
                                       class="form-control" value="<?= html_escape($filter_riwayat['tahun']); ?>">
                            </div>
                            <div class="form-group col-12 col-md-4 mb-2">
                                <label for="filter-unit">Unit</label>
                                <select id="filter-unit" name="unit_id" class="form-control">
                                    <option value="0">Semua unit</option>
                                    <?php foreach ($unit_riwayat as $id_unit => $nama_unit): ?>
                                        <option value="<?= (int) $id_unit; ?>" <?= (int) $filter_riwayat['unit_id'] === (int) $id_unit ? 'selected' : ''; ?>>
                                            <?= html_escape($nama_unit); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group col-12 col-md-3 mb-2">
                                <button type="submit" class="btn btn-primary">Tampilkan riwayat</button>
                                <a href="<?= site_url('pembayaran?tab=riwayat'); ?>" class="btn btn-default">Reset</a>
                            </div>
                        </form>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Tabel -->
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title mb-0">
                        <?php if ($tab_pembayaran === 'pending'): ?>
                            Bukti Transfer Menunggu Dicek
                        <?php elseif ($tab_pembayaran === 'riwayat'): ?>
                            Riwayat Pembayaran
                        <?php else: ?>
                            Daftar Transaksi Pembayaran
                        <?php endif; ?>
                    </h3>
                </div>
                <div class="card-body table-responsive">
                    <table id="tableSPP" class="table table-sm table-bordered table-striped w-100">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NIS</th>
                                <th>Nama Siswa</th>
                                <th>Kelas</th>
                                <th>Untuk</th>
                                <th>Jumlah</th>
                                <th>Metode</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach($pembayaran as $row): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $row->nis; ?></td>
                                <td><?= $row->nama; ?></td>
                                <td><?= $this->Pembayaran_model->get_nama_kelas_siswa($row->siswa_id); ?></td>
                                <td><?= html_escape($row->untuk); ?></td>
                                <td class="text-nowrap">
                                    Rp <?= number_format($row->jumlah_bayar, 0, ',', '.'); ?>
                                    <?= badge_penginput(
                                        isset($row->diverifikasi_oleh) ? $row->diverifikasi_oleh : null,
                                        isset($row->diverifikasi_oleh_nama) ? $row->diverifikasi_oleh_nama : null,
                                        'Diproses oleh'
                                    ); ?>
                                </td>
                                <td>
                                    <?php if($row->metode_pembayaran == 'transfer_manual'): ?>
                                        <span class="badge badge-secondary">Transfer Bank</span>
                                    <?php elseif($row->metode_pembayaran == 'tunai'): ?>
                                        <span class="badge badge-success">Tunai</span>
                                    <?php else: ?>
                                        <span class="badge badge-info">Midtrans</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($row->status_pembayaran == 'pending'): ?>
                                        <span class="badge badge-warning">Menunggu Dicek</span>
                                    <?php elseif($row->status_pembayaran == 'success'): ?>
                                        <span class="badge badge-success" title="<?= !empty($row->diverifikasi_oleh) ? 'Diverifikasi oleh ' . html_escape(nama_penginput($row->diverifikasi_oleh, isset($row->diverifikasi_oleh_nama) ? $row->diverifikasi_oleh_nama : null)) : ''; ?>">Lunas</span>
                                    <?php else: ?>
                                        <span class="badge badge-danger" title="<?= !empty($row->catatan_admin) ? 'Alasan: ' . html_escape($row->catatan_admin) : ''; ?>">Ditolak / Batal</span>
                                        <?php if(!empty($row->catatan_admin)): ?><br><small class="text-muted"><?= html_escape($row->catatan_admin); ?></small><?php endif; ?>
                                    <?php endif; ?>
                                </td>
                                <td class="text-nowrap"><?= date('d/m/Y H:i', strtotime($row->tanggal_bayar)); ?></td>
                                <td class="text-nowrap">
                                    <?php if($row->status_pembayaran == 'pending' && $row->metode_pembayaran == 'transfer_manual'): ?>
                                        <?= form_open('pembayaran/verifikasi/'.$row->id, array('class' => 'd-inline', 'onsubmit' => "return confirm('Yakin ingin memverifikasi pembayaran ini?')")); ?>
                                            <button type="submit" class="btn btn-sm btn-success mb-1">
                                                <i class="fa fa-check"></i> Verifikasi
                                            </button>
                                        <?= form_close(); ?>
                                        <button type="button" class="btn btn-sm btn-danger mb-1" onclick="tolakPembayaran(<?= (int) $row->id; ?>)">
                                            <i class="fa fa-times"></i> Tolak
                                        </button>
                                    <?php endif; ?>

                                    <?php if($row->status_pembayaran == 'success'): ?>
                                        <a href="<?= site_url('pembayaran/kwitansi/'.$row->id); ?>"
                                           class="btn btn-sm btn-info mb-1"
                                           title="Cetak kwitansi" aria-label="Cetak kwitansi">
                                            <i class="fa fa-print"></i>
                                        </a>
                                        <?php if($row->metode_pembayaran == 'tunai'): ?>
                                            <button type="button" class="btn btn-sm btn-outline-danger mb-1"
                                                    onclick="batalkanTunai(<?= (int) $row->id; ?>)"
                                                    title="Hapus pembayaran tunai yang salah input"
                                                    aria-label="Batalkan pembayaran tunai">
                                                <i class="fa fa-undo"></i>
                                            </button>
                                        <?php endif; ?>
                                    <?php endif; ?>

                                    <?php if(!empty($row->bukti_transfer)): ?>
                                        <a href="<?= base_url('uploads/bukti_transfer/'.$row->bukti_transfer); ?>" class="btn btn-sm btn-primary mb-1">
                                            <i class="fa fa-image"></i> Lihat Bukti
                                        </a>
                                    <?php endif; ?>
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

<div class="modal fade" id="modalTolakPembayaran" tabindex="-1" role="dialog" aria-labelledby="modalTolakPembayaranLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTolakPembayaranLabel">Tolak bukti transfer</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <label for="alasan-cepat">Pilih alasan</label>
                <select id="alasan-cepat" class="form-control">
                    <option value="">Pilih alasan penolakan</option>
                    <option>Foto tidak jelas</option>
                    <option>Nominal tidak sesuai</option>
                    <option>Rekening tujuan salah</option>
                    <option value="lainnya">Lainnya</option>
                </select>
                <div id="alasan-lainnya-wrap" class="form-group mt-3 d-none">
                    <label for="alasan-lainnya">Jelaskan alasan</label>
                    <textarea id="alasan-lainnya" class="form-control" rows="3" maxlength="500"></textarea>
                </div>
                <small class="form-text text-muted">Alasan akan ditampilkan kepada siswa agar mereka tahu langkah berikutnya.</small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="konfirmasi-tolak">Tolak bukti</button>
            </div>
        </div>
    </div>
</div>

<script>
    $(function () {
        $('#tableSPP').DataTable({
            'paging': true,
            'lengthChange': true,
            'searching': true,
            'ordering': true,
            'info': true,
            'autoWidth': false,
            'language': {
                'search': 'Cari:',
                'lengthMenu': 'Tampilkan _MENU_ data',
                'info': 'Menampilkan _START_–_END_ dari _TOTAL_ data',
                'paginate': {'previous': 'Sebelumnya', 'next': 'Berikutnya'},
                'emptyTable': 'Belum ada transaksi'
            }
        });
    });
</script>

<script>
    var pembayaranDitolakId = null;

    function tolakPembayaran(id) {
        pembayaranDitolakId = id;
        $('#alasan-cepat').val('');
        $('#alasan-lainnya').val('');
        $('#alasan-lainnya-wrap').addClass('d-none');
        $('#modalTolakPembayaran').modal('show');
    }

    $('#alasan-cepat').on('change', function () {
        $('#alasan-lainnya-wrap').toggleClass('d-none', $(this).val() !== 'lainnya');
    });

    $('#konfirmasi-tolak').on('click', function () {
        var pilihan = $('#alasan-cepat').val();
        if (!pilihan) {
            alert('Pilih alasan penolakan terlebih dahulu.');
            return;
        }
        var alasan = pilihan === 'lainnya' ? $('#alasan-lainnya').val().trim() : pilihan;
        if (!alasan) {
            alert('Jelaskan alasan penolakan terlebih dahulu.');
            $('#alasan-lainnya').trigger('focus');
            return;
        }

        var form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?= site_url('pembayaran/tolak/'); ?>' + pembayaranDitolakId;

        var f1 = document.createElement('input');
        f1.type = 'hidden'; f1.name = 'alasan'; f1.value = alasan.trim();
        form.appendChild(f1);

        var f2 = document.createElement('input');
        f2.type = 'hidden';
        f2.name = '<?= $this->security->get_csrf_token_name(); ?>';
        f2.value = '<?= $this->security->get_csrf_hash(); ?>';
        form.appendChild(f2);

        document.body.appendChild(form);
        form.submit();
    });

    // Batalkan (hapus) pembayaran tunai yang salah input
    function batalkanTunai(id) {
        if (!confirm('Batalkan pembayaran tunai ini? Catatan pembayaran akan dihapus dan status tagihan kembali seperti semula.')) {
            return;
        }
        $.post('<?= site_url('pembayaran/batal_tunai'); ?>', {
            id: id,
            '<?= $this->security->get_csrf_token_name(); ?>': '<?= $this->security->get_csrf_hash(); ?>'
        }, function (r) {
            if (r && r.status) {
                window.location.reload();
            } else {
                alert((r && r.msg) ? r.msg : 'Gagal membatalkan pembayaran.');
            }
        }, 'json').fail(function () {
            alert('Gagal membatalkan pembayaran.');
        });
    }
</script>
