<?php
$rp = function ($n) { return 'Rp ' . number_format((float) $n, 0, ',', '.'); };
$min_seikhlasnya = isset($min_seikhlasnya) ? (int) $min_seikhlasnya : 1000;
$total_belum_dibayar = 0;
foreach ($tagihan as $tagihan_ringkas) {
    $total_belum_dibayar += (float) $tagihan_ringkas->sisa;
}
$jumlah_dicek = 0;
foreach ($riwayat as $transaksi_ringkas) {
    if ($transaksi_ringkas->status_pembayaran === 'pending'
        && $transaksi_ringkas->metode_pembayaran === 'transfer_manual') {
        $jumlah_dicek++;
    }
}
?>
<style>
    @media (max-width: 575.98px) {
        .table-responsive.table-tagihan-siswa { overflow-x: visible; }
        .table-tagihan-siswa thead { display: none; }
        .table-tagihan-siswa tbody,
        .table-tagihan-siswa tbody tr,
        .table-tagihan-siswa tbody td { display: block; width: 100%; }
        .table-tagihan-siswa tbody tr:not(.table-secondary) {
            border: 1px solid #dee2e6;
            border-radius: .35rem;
            margin-bottom: .75rem;
            padding: .35rem .65rem;
        }
        .table-tagihan-siswa tbody tr:not(.table-secondary) td {
            border: 0;
            border-bottom: 1px solid #f0f1f2;
            padding: .4rem 0;
            white-space: normal !important;
        }
        .table-tagihan-siswa tbody tr:not(.table-secondary) td::before {
            content: attr(data-label);
            display: inline-block;
            width: 36%;
            color: #6c757d;
            font-size: .85rem;
            vertical-align: top;
        }
        .table-tagihan-siswa tbody tr:not(.table-secondary) td:last-child { border-bottom: 0; }
        .table-tagihan-siswa tbody tr:not(.table-secondary) td:last-child .btn { white-space: normal; }
    }
</style>
<div class="content-wrapper bg-white pt-4">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 align-items-center">
                <div class="col-12">
                    <h1 class="mb-0"><i class="fa fa-money text-primary mr-1"></i> Pembayaran Sekolah</h1>
                    <small class="text-muted">Tagihan dan riwayat pembayaran Anda</small>
                </div>
            </div>
        </div>
    </section>
    <section class="content">
        <div class="container-fluid">
            <?php if($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <?= $this->session->flashdata('success'); ?>
                </div>
            <?php elseif($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <?= $this->session->flashdata('error'); ?>
                </div>
            <?php endif; ?>

            <div class="card card-outline <?= $total_belum_dibayar > 0 ? 'card-primary' : 'card-success'; ?> mb-3">
                <div class="card-body d-flex flex-wrap justify-content-between align-items-center">
                    <div>
                        <?php if ($total_belum_dibayar > 0): ?>
                            <div class="text-muted">Total sisa tagihan</div>
                            <h2 class="mb-0"><?= $rp($total_belum_dibayar); ?></h2>
                            <small class="text-muted">Jumlah ini belum mengurangi transfer yang masih diperiksa admin.</small>
                        <?php else: ?>
                            <h3 class="text-success mb-0"><i class="fas fa-check-circle mr-1"></i>Semua tagihan sudah lunas. Terima kasih!</h3>
                        <?php endif; ?>
                    </div>
                    <?php if ($jumlah_dicek > 0): ?>
                        <div class="alert alert-warning mb-0 mt-2 mt-md-0" role="status">
                            <i class="fas fa-hourglass-half mr-1"></i>
                            Ada <?= (int) $jumlah_dicek; ?> pembayaran sedang dicek oleh admin.
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="row">
                <div class="col-12 col-lg-7">
                    <div class="card card-outline card-info">
                        <div class="card-header">
                            <h3 class="card-title mb-0">Tagihan Saya</h3>
                        </div>
                        <div class="card-body">
                            <dl class="row mb-2 small">
                                <dt class="col-4 col-sm-3 mb-1">Nama</dt>
                                <dd class="col-8 col-sm-9 mb-1"><?= html_escape($siswa->nama); ?></dd>
                                <dt class="col-4 col-sm-3 mb-0">NIS</dt>
                                <dd class="col-8 col-sm-9 mb-0"><?= html_escape($siswa->nis); ?></dd>
                            </dl>
                            <hr>

                            <?php if (empty($tagihan)): ?>
                                <p class="text-center text-muted mb-0">Belum ada tagihan untuk Anda.</p>
                            <?php else: ?>
                                <div class="table-responsive table-tagihan-siswa">
                                    <table class="table table-sm table-bordered mb-0">
                                        <thead>
                                            <tr>
                                                <th>Tagihan</th>
                                                <th>Jumlah</th>
                                                <th>Sisa</th>
                                                <th>Status</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php foreach ($tagihan_grup as $grup): ?>
                                            <tr class="table-secondary">
                                                <td colspan="5">
                                                    <i class="fas fa-layer-group mr-1"></i>
                                                    <b><?= html_escape($grup['nama']); ?></b>
                                                    <span class="text-muted small">(<?= count($grup['items']); ?> tagihan)</span>
                                                </td>
                                            </tr>
                                            <?php foreach ($grup['items'] as $t): ?>
                                            <?php
                                            $seikhlas = !empty($t->seikhlasnya);
                                            $label = $t->jenis_nama;
                                            if (!empty($t->unit_id)) {
                                                $label .= ' · ' . $t->unit_nama;
                                            }
                                            if (!empty($t->periode_bulan)) {
                                                $label .= ' ' . $t->periode_bulan . ' ' . $t->periode_tahun;
                                            } elseif (!empty($t->keterangan)) {
                                                $label .= ' - ' . $t->keterangan;
                                            }
                                            $maks = $t->sisa - $t->pending_manual;
                                            $min  = min($min_cicilan, max($maks, 0));
                                            ?>
                                            <tr>
                                                <td data-label="Tagihan">
                                                    <?= html_escape($label); ?>
                                                    <?php if ($seikhlas): ?>
                                                        <span class="badge badge-primary ml-1">Seikhlasnya</span>
                                                    <?php endif; ?>
                                                    <?php if ($t->jatuh_tempo): ?>
                                                        <br><small class="text-muted">Jatuh tempo <?= date('d/m/Y', strtotime($t->jatuh_tempo)); ?></small>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-nowrap" data-label="Jumlah">
                                                    <?php if ($seikhlas): ?>
                                                        <span class="text-primary font-weight-bold">Seikhlasnya</span>
                                                        <br><small class="text-muted">min. <?= $rp($min_seikhlasnya); ?></small>
                                                    <?php else: ?>
                                                        <?= $rp($t->nominal_bersih); ?>
                                                        <?php if ((int) $t->diskon > 0): ?>
                                                            <br><small class="text-muted">keringanan <?= $rp($t->diskon); ?></small>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-nowrap" data-label="Sisa"><?= $seikhlas ? '&mdash;' : $rp($t->sisa); ?></td>
                                                <td data-label="Status">
                                                    <?php if ($t->gratis): ?>
                                                        <span class="badge badge-primary">Gratis</span>
                                                    <?php elseif ($t->status == 'lunas'): ?>
                                                        <span class="badge badge-success">Lunas</span>
                                                    <?php elseif ($t->status == 'cicilan'): ?>
                                                        <span class="badge badge-info">Baru Dicicil</span>
                                                    <?php else: ?>
                                                        <span class="badge badge-danger">Belum Bayar</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-nowrap" data-label="Aksi">
                                                    <?php if ($t->status == 'lunas'): ?>
                                                        &nbsp;
                                                    <?php elseif ($seikhlas && $t->pending_manual > 0): ?>
                                                        <span class="badge badge-warning">Sedang Dicek Admin</span>
                                                    <?php elseif (!$seikhlas && ($maks <= 0 || (!$t->boleh_cicil && $t->pending_manual > 0))): ?>
                                                        <span class="badge badge-warning">Sedang Dicek Admin</span>
                                                    <?php elseif (!$seikhlas && $t->boleh_cicil && (int) $t->maks_cicilan > 0 && (int) $t->jml_cicilan >= (int) $t->maks_cicilan): ?>
                                                        <small class="text-muted">Batas <?= (int) $t->maks_cicilan; ?> kali cicilan sudah tercapai.</small>
                                                    <?php else: ?>
                                                        <button type="button" class="btn btn-success btn-sm btn-bayar"
                                                                data-id="<?= (int) $t->id; ?>"
                                                                data-label="<?= html_escape($label); ?>"
                                                                data-sisa="<?= (int) $t->sisa; ?>"
                                                                data-maks="<?= (int) $maks; ?>"
                                                                data-min="<?= (int) $min; ?>"
                                                                data-seikhlas="<?= $seikhlas ? 1 : 0; ?>"
                                                                data-min-seikhlas="<?= (int) $min_seikhlasnya; ?>"
                                                                data-cicil="<?= $t->boleh_cicil ? 1 : 0; ?>"
                                                                data-maks-cicilan="<?= (int) $t->maks_cicilan; ?>"
                                                                data-jml-cicilan="<?= (int) $t->jml_cicilan; ?>">
                                                            <i class="fa fa-credit-card"></i> Bayar Sekarang
                                                        </button>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-5">
                    <div class="card card-outline card-primary">
                        <div class="card-header">
                            <h3 class="card-title mb-0">Riwayat Pembayaran</h3>
                        </div>
                        <div class="card-body">
                            <?php if(empty($riwayat)): ?>
                                <p class="text-center text-muted mb-0">Belum ada riwayat.</p>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered mb-0">
                                        <thead>
                                            <tr><th>Untuk</th><th>Jumlah</th><th>Status</th></tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($riwayat as $r): ?>
                                            <tr>
                                                <td><?= html_escape($r->untuk); ?></td>
                                                <td class="text-nowrap"><?= $rp($r->jumlah_bayar); ?></td>
                                                <td>
                                                    <?php if($r->status_pembayaran == 'success'): ?>
                                                        <span class="badge badge-success">Lunas</span>
                                                    <?php elseif($r->status_pembayaran == 'pending'): ?>
                                                        <span class="badge badge-warning">Sedang Dicek</span>
                                                    <?php else: ?>
                                                        <span class="badge badge-danger">Perlu Kirim Ulang</span>
                                                        <?php if (!empty($r->catatan_admin)): ?>
                                                            <br><small class="text-muted"><?= html_escape($r->catatan_admin); ?></small>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Jendela pembayaran -->
<div class="modal fade" id="modalBayar" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <?php echo form_open_multipart('pembayaran/submit_pembayaran_manual', array('id' => 'formBayar')); ?>
            <div class="modal-header">
                <h5 class="modal-title">Bayar: <span id="f_label"></span></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">&times;</button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="tagihan_id" id="f_tagihan">

                <div class="form-group">
                    <label>Jumlah yang dibayar (Rp)</label>
                    <input type="number" name="jumlah_bayar" id="f_jumlah" class="form-control" min="1">
                    <small class="form-text text-muted" id="f_info"></small>
                </div>

                <div class="form-group">
                    <label class="d-block">Metode pembayaran</label>
                    <div class="custom-control custom-radio">
                        <input type="radio" id="metode_manual" name="metode" value="manual" class="custom-control-input" checked>
                        <label class="custom-control-label" for="metode_manual">Transfer Bank (unggah bukti)</label>
                    </div>
                    <?php if (!isset($midtrans_aktif) || $midtrans_aktif): ?>
                    <div class="custom-control custom-radio">
                        <input type="radio" id="metode_midtrans" name="metode" value="midtrans" class="custom-control-input">
                        <label class="custom-control-label" for="metode_midtrans">Pembayaran online (Midtrans)</label>
                    </div>
                    <?php endif; ?>
                </div>

                <div id="blok_manual">
                    <?php if (!empty($rekening)): ?>
                        <div class="small text-muted mb-1">
                            Transfer ke salah satu rekening berikut, lalu unggah foto atau tangkapan layar bukti transfer.
                            Pihak sekolah akan memeriksa bukti tersebut.
                        </div>
                        <ul class="list-unstyled mb-2">
                            <?php foreach ($rekening as $rk): ?>
                                <li class="border rounded px-2 py-1 mb-1">
                                    <b><?= html_escape($rk->bank); ?></b>
                                    <span class="text-monospace"><?= html_escape($rk->nomor); ?></span>
                                    <span class="text-muted d-block small">a.n. <?= html_escape($rk->atas_nama); ?></span>
                                    <button type="button" class="btn btn-sm btn-outline-primary mt-1 btn-salin-rekening"
                                            data-nomor="<?= html_escape($rk->nomor); ?>">
                                        <i class="far fa-copy mr-1"></i>Salin nomor rekening
                                    </button>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <div id="status-salin-rekening" class="small text-success mb-2" role="status" aria-live="polite"></div>
                        <?php if (!empty($setting_spp) && !empty($setting_spp->instruksi_transfer)): ?>
                            <div class="alert alert-light border py-2 small mb-2">
                                <?= nl2br(html_escape($setting_spp->instruksi_transfer)); ?>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="alert alert-warning py-2 small mb-2">
                            Nomor rekening tujuan transfer belum diatur. Hubungi bagian keuangan sekolah.
                        </div>
                    <?php endif; ?>
                    <div class="form-group mb-0">
                        <label>Upload bukti (JPG/PNG/PDF, maks 2MB)</label>
                        <input type="file" name="bukti_transfer" id="f_bukti" class="form-control" accept="image/*,.pdf">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success"><i class="fa fa-check"></i> Lanjutkan</button>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>

<script>
$(function () {
    var urlManual   = '<?= site_url('pembayaran/submit_pembayaran_manual'); ?>';
    var urlMidtrans = '<?= site_url('pembayaran/bayar_midtrans'); ?>';

    function rupiah(n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); }

    function salinRekening(nomor) {
        var $status = $('#status-salin-rekening');
        function berhasil() {
            $status.text('Nomor rekening berhasil disalin.');
        }
        function gagal() {
            $status.text('Nomor rekening tidak dapat disalin otomatis. Silakan salin nomor yang tertera.');
        }
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(nomor).then(berhasil).catch(gagal);
            return;
        }
        var input = document.createElement('textarea');
        input.value = nomor;
        input.setAttribute('readonly', '');
        input.style.position = 'absolute';
        input.style.left = '-9999px';
        document.body.appendChild(input);
        input.select();
        try {
            if (document.execCommand('copy')) berhasil();
            else gagal();
        } catch (e) {
            gagal();
        }
        document.body.removeChild(input);
    }

    $('.btn-salin-rekening').on('click', function () {
        salinRekening(String($(this).data('nomor') || ''));
    });

    $('.btn-bayar').on('click', function () {
        var b = $(this);
        var maks = parseInt(b.data('maks'), 10);
        var min  = parseInt(b.data('min'), 10);
        var seikhlas = parseInt(b.data('seikhlas'), 10) === 1;
        var minSeikhlas = parseInt(b.data('min-seikhlas'), 10) || 1000;
        var cicil = parseInt(b.data('cicil'), 10) === 1;
        var batasCicil = parseInt(b.data('maks-cicilan'), 10) || 0;
        var jmlCicil = parseInt(b.data('jml-cicilan'), 10) || 0;

        $('#f_tagihan').val(b.data('id'));
        $('#f_label').text(b.data('label'));
        $('#f_jumlah').removeAttr('max');

        if (seikhlas) {
            $('#f_jumlah').val('').prop('readonly', false).attr('min', minSeikhlas);
            $('#f_info').text('Isi seikhlasnya, minimal ' + rupiah(minSeikhlas)
                + '. Setelah pembayaran diverifikasi, tagihan dianggap lunas.');
        } else {
            $('#f_jumlah').val(maks);
            if (cicil) {
                $('#f_jumlah').prop('readonly', false).attr({min: min, max: maks});
                var info = 'Tagihan ini boleh dicicil: isi antara ' + rupiah(min) + ' dan ' + rupiah(maks) + '.';
                if (batasCicil > 0) {
                    info += ' Maksimal ' + batasCicil + ' kali (' + jmlCicil + ' kali sudah dibayar).';
                }
                $('#f_info').text(info);
            } else {
                $('#f_jumlah').prop('readonly', true).attr('min', 1);
                $('#f_info').text('Tagihan ini dibayar penuh sebesar ' + rupiah(maks) + '.');
            }
        }

        $('input[name=metode][value=manual]').prop('checked', true).trigger('change');
        $('#modalBayar').modal('show');
    });

    // Ganti metode: ubah tujuan form & tampilan unggah bukti
    $('input[name=metode]').on('change', function () {
        var manual = $('input[name=metode]:checked').val() === 'manual';
        $('#formBayar').attr('action', manual ? urlManual : urlMidtrans);
        $('#blok_manual').toggle(manual);
        $('#f_bukti').prop('required', manual);
    }).trigger('change');
});
</script>
