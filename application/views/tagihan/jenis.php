<?php
$e = $edit; // baris yang sedang diedit, atau null jika menambah baru
$rp = function ($n) { return 'Rp ' . number_format((float) $n, 0, ',', '.'); };
?>
<div class="content-wrapper bg-white pt-4">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 align-items-center">
                <div class="col-12 col-lg-8 mb-2 mb-lg-0">
                    <h1 class="mb-0"><i class="fas fa-tags text-primary mr-1"></i> Jenis Tagihan</h1>
                    <small class="text-muted">Atur nama, unit, nominal, dan cara pembayaran untuk tagihan siswa</small>
                </div>
                <div class="col-12 col-lg-4">
                    <div class="page-aksi">
                        <a href="<?= site_url('tagihan'); ?>" class="btn btn-sekunder">
                            <i class="fas fa-arrow-left"></i> Daftar Tagihan
                        </a>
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

            <div class="row">
                <!-- Form -->
                <div class="col-md-4">
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title"><?= $e ? 'Edit Jenis Tagihan' : 'Tambah Jenis Tagihan'; ?></h3>
                        </div>
                        <?= form_open('tagihan/jenis_simpan'); ?>
                        <div class="card-body">
                            <input type="hidden" name="id" value="<?= $e ? (int) $e->id : 0; ?>">

                            <div class="form-group">
                                <label>Kode internal</label>
                                <input type="text" name="kode" maxlength="20" class="form-control"
                                       placeholder="mis. SERAGAM" required
                                       value="<?= $e ? html_escape($e->kode) : ''; ?>">
                                <small class="text-muted">Penanda untuk membedakan jenis tagihan di sistem. Gunakan huruf/angka tanpa spasi; otomatis menjadi huruf besar.</small>
                            </div>

                            <div class="form-group">
                                <label>Nama</label>
                                <input type="text" name="nama" maxlength="100" class="form-control"
                                       placeholder="mis. Seragam Sekolah" required
                                       value="<?= $e ? html_escape($e->nama) : ''; ?>">
                            </div>

                            <div class="form-group">
                                <label>Tipe</label>
                                <select name="tipe" class="form-control">
                                    <option value="bulanan" <?= ($e && $e->tipe == 'bulanan') ? 'selected' : ''; ?>>Bulanan (tiap bulan, mis. SPP)</option>
                                    <option value="sekali"  <?= (!$e || $e->tipe == 'sekali') ? 'selected' : ''; ?>>Sekali bayar (mis. uang gedung, seragam)</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Unit</label>
                                <select name="unit_id" class="form-control">
                                    <?php
                                    $unitSimpan = $e ? (int) $e->unit_id : 0;
                                    foreach ($unit as $id_unit => $nama_unit):
                                        ?>
                                        <option value="<?= (int) $id_unit; ?>" <?= $unitSimpan === (int) $id_unit ? 'selected' : ''; ?>>
                                            <?= html_escape($nama_unit); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="text-muted">Pilih "Semua unit" jika jenis ini berlaku untuk MTs, Madin, dan TPQ.</small>
                            </div>

                            <div class="form-group">
                                <label>Nominal bawaan (Rp)</label>
                                <input type="number" name="nominal_default" min="0" class="form-control"
                                       value="<?= $e ? (int) $e->nominal_default : 0; ?>">
                                <small class="text-muted">Bisa diubah lagi saat membuat tagihan.</small>
                            </div>

                            <div class="form-group">
                                <label>Keterangan</label>
                                <input type="text" name="keterangan" maxlength="255" class="form-control"
                                       value="<?= $e ? html_escape($e->keterangan) : ''; ?>">
                            </div>

                            <div class="form-group mb-2">
                                <div class="form-check">
                                    <input type="checkbox" name="boleh_cicil" value="1" class="form-check-input" id="boleh_cicil"
                                           <?= ($e && !empty($e->boleh_cicil)) ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="boleh_cicil">
                                        Boleh dicicil <small class="text-muted">(hanya untuk tipe "sekali bayar")</small>
                                    </label>
                                </div>
                                <div id="wrap_maks_cicilan" class="mt-2" style="display:none;">
                                    <label for="maks_cicilan" class="mb-1">Jumlah cicilan maksimal</label>
                                    <div class="d-flex align-items-center">
                                        <select name="maks_cicilan" id="maks_cicilan" class="form-control mr-2" style="max-width:170px;">
                                            <?php
                                            $maksSimpan = $e ? (int) $e->maks_cicilan : 0;
                                            $pilihan = array(
                                                0  => 'Tidak dibatasi',
                                                2  => '2 kali',
                                                3  => '3 kali',
                                                4  => '4 kali',
                                                5  => '5 kali',
                                                6  => '6 kali',
                                                10 => '10 kali',
                                                12 => '12 kali'
                                            );
                                            foreach ($pilihan as $nilai => $label):
                                                ?>
                                                <option value="<?= (int) $nilai; ?>" <?= $maksSimpan === (int) $nilai ? 'selected' : ''; ?>>
                                                    <?= $label; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <small class="text-muted">maks. transaksi pembayaran</small>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mb-2">
                                <div class="form-check">
                                    <input type="checkbox" name="seikhlasnya" value="1" class="form-check-input" id="seikhlasnya"
                                           <?= ($e && !empty($e->seikhlasnya)) ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="seikhlasnya">
                                        Nominal seikhlasnya
                                        <small class="text-muted">(wali santri mengisi sendiri, mis. SPP TPQ)</small>
                                    </label>
                                </div>
                            </div>

                            <div class="form-check">
                                <input type="checkbox" name="aktif" value="1" class="form-check-input" id="aktif"
                                       <?= (!$e || $e->aktif) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="aktif">Aktif (muncul saat membuat tagihan)</label>
                            </div>
                        </div>
                        <div class="card-footer bar-simpan form-aksi">
                            <a href="<?= site_url('tagihan/jenis'); ?>" class="btn btn-sekunder">Batal</a>
                            <button type="submit" class="btn btn-utama"><i class="fas fa-save"></i> Simpan</button>
                        </div>
                        <?= form_close(); ?>
                    </div>
                </div>

                <!-- Tabel -->
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body table-responsive">
                            <table class="table table-bordered table-striped tabel-kartu-hp">
                                <thead>
                                    <tr>
                                        <th>Kode</th>
                                        <th>Nama</th>
                                        <th>Unit</th>
                                        <th>Tipe</th>
                                        <th>Nominal Bawaan</th>
                                        <th>Cicilan</th>
                                        <th>Status</th>
                                        <th>Dibuat oleh</th>
                                        <th>Dipakai</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($daftar_jenis as $j): ?>
                                        <tr>
                                            <td><b><?= html_escape($j->kode); ?></b></td>
                                            <td><?= html_escape($j->nama); ?></td>
                                            <td><?= html_escape(unit_nama($j->unit_id)); ?></td>
                                            <td>
                                                <?php if ($j->tipe == 'bulanan'): ?>
                                                    <span class="badge badge-primary">Bulanan</span>
                                                <?php else: ?>
                                                    <span class="badge badge-secondary">Sekali bayar</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if (!empty($j->seikhlasnya)): ?>
                                                    <span class="badge badge-primary">Seikhlasnya</span>
                                                <?php else: ?>
                                                    <?= $rp($j->nominal_default); ?>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if (!empty($j->boleh_cicil)): ?>
                                                    <span class="badge badge-info">Boleh</span>
                                                    <?php if ((int) $j->maks_cicilan > 0): ?>
                                                        <br><small class="text-muted">maks. <?= (int) $j->maks_cicilan; ?> kali</small>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    -
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?= $j->aktif ? '<span class="badge badge-success">Aktif</span>' : '<span class="badge badge-light">Nonaktif</span>'; ?>
                                            </td>
                                            <td>
                                                <?= badge_penginput(
                                                    isset($j->dibuat_oleh) ? $j->dibuat_oleh : null,
                                                    isset($j->dibuat_oleh_nama) ? $j->dibuat_oleh_nama : null,
                                                    'Dibuat oleh'
                                                ); ?>
                                                <?php
                                                $pengubah = nama_penginput(
                                                    isset($j->diubah_oleh) ? $j->diubah_oleh : null,
                                                    isset($j->diubah_oleh_nama) ? $j->diubah_oleh_nama : null
                                                );
                                                $pembuat = nama_penginput(
                                                    isset($j->dibuat_oleh) ? $j->dibuat_oleh : null,
                                                    isset($j->dibuat_oleh_nama) ? $j->dibuat_oleh_nama : null
                                                );
                                                if ($pengubah !== '-' && $pengubah !== $pembuat): ?>
                                                    <small class="text-muted d-block" title="Terakhir diubah oleh <?= html_escape($pengubah); ?>">
                                                        Diubah: <?= html_escape($pengubah); ?>
                                                    </small>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= (int) $j->jml_tagihan; ?> tagihan</td>
                                            <td class="aksi text-nowrap">
                                                <div class="aksi-baris">
                                                <a href="<?= site_url('tagihan/jenis?edit=' . (int) $j->id); ?>"
                                                   class="btn btn-xs btn-sekunder"
                                                   title="Edit jenis tagihan" aria-label="Edit jenis tagihan">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                <?php
                                                $dipakai = (int) $j->jml_tagihan > 0;
                                                $judul_aksi = $dipakai ? 'Nonaktifkan jenis tagihan' : 'Hapus jenis tagihan';
                                                $judul_konfirmasi = $judul_aksi . ' ' . $j->nama . '?';
                                                $teks_konfirmasi = $dipakai
                                                    ? ('Jenis ini sudah dipakai ' . (int) $j->jml_tagihan . ' tagihan. Data lama tetap tersimpan dan jenis tidak muncul saat membuat tagihan baru.')
                                                    : ('Jenis tagihan ' . $j->nama . ' akan dihapus.');
                                                $label_konfirmasi = $dipakai ? 'Nonaktifkan' : 'Hapus';
                                                ?>
                                                <?= form_open('tagihan/jenis_hapus/' . (int) $j->id, array(
                                                    'class' => 'd-inline',
                                                    'data-konfirmasi' => html_escape($judul_konfirmasi),
                                                    'data-konfirmasi-teks' => html_escape($teks_konfirmasi),
                                                    'data-konfirmasi-label' => $label_konfirmasi,
                                                    'data-konfirmasi-batal' => 'Batal'
                                                )); ?>
                                                    <button type="submit" class="btn btn-<?= $dipakai ? 'sekunder' : 'bahaya'; ?> btn-xs"
                                                            title="<?= $judul_aksi; ?>" aria-label="<?= $judul_aksi; ?>">
                                                        <i class="fas fa-<?= $dipakai ? 'ban' : 'trash'; ?>"></i> <?= $label_konfirmasi; ?>
                                                    </button>
                                                <?= form_close(); ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <?php if (empty($daftar_jenis)): ?>
                                        <tr><td colspan="10" class="text-center text-muted">Belum ada jenis tagihan.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>
<script>
    $(function () {
        var $cicil = $('#boleh_cicil');
        var $tipe = $('select[name="tipe"]');
        var $wrap = $('#wrap_maks_cicilan');
        var $seikhlas = $('#seikhlasnya');
        var $nominal = $('input[name="nominal_default"]');

        // Kalau datang dari tombol Edit, gulir ke form agar langsung terlihat.
        if (/[?&]edit=\d+/.test(window.location.search)) {
            $('html, body').animate({scrollTop: $('.card-primary').offset().top - 80}, 300);
            $('.card-primary').addClass('border-warning');
        }

        function perbarui() {
            var seikhlas = $seikhlas.prop('checked');
            var bulanan = $tipe.val() === 'bulanan';

            $nominal.prop('disabled', seikhlas);
            if (seikhlas) {
                $nominal.val(0);
            }

            if (seikhlas || bulanan) {
                $cicil.prop('checked', false).prop('disabled', true);
            } else {
                $cicil.prop('disabled', false);
            }
            $wrap.toggle(!seikhlas && !bulanan && $cicil.prop('checked'));
        }

        $cicil.on('change', perbarui);
        $tipe.on('change', perbarui);
        $seikhlas.on('change', perbarui);
        perbarui();
    });
</script>
