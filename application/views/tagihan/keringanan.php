<?php
$e  = $edit; // baris yang sedang diedit, atau null
$rp = function ($n) { return 'Rp ' . number_format((float) $n, 0, ',', '.'); };
?>
<div class="content-wrapper bg-white pt-4">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 align-items-center">
                <div class="col-12 col-lg-8 mb-2 mb-lg-0">
                    <h1 class="mb-0"><i class="fas fa-hand-holding-heart text-primary mr-1"></i> Keringanan Siswa</h1>
                    <small class="text-muted">Potongan tagihan per siswa atau per kelas</small>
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
                            <h3 class="card-title"><?= $e ? 'Edit Keringanan' : 'Tambah Keringanan'; ?></h3>
                        </div>
                        <?= form_open('tagihan/keringanan_simpan'); ?>
                        <div class="card-body">
                            <input type="hidden" name="id" value="<?= $e ? (int) $e->id : 0; ?>">

                            <div class="form-group">
                                <label>Siswa</label>
                                <select name="siswa_id" id="siswa_id" class="form-control" required>
                                    <option value="">-- Pilih siswa --</option>
                                    <?php foreach ($siswa as $s): ?>
                                        <option value="<?= (int) $s->id_siswa; ?>"
                                            <?= ($e && $e->siswa_id == $s->id_siswa) ? 'selected' : ''; ?>>
                                            <?= html_escape($s->nama . ' (' . $s->nis . ')'); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Berlaku untuk</label>
                                <select name="jenis_id" class="form-control">
                                    <option value="0">Semua jenis tagihan</option>
                                    <?php foreach ($jenis as $j): ?>
                                        <option value="<?= (int) $j->id; ?>"
                                            <?= ($e && $e->jenis_id == $j->id) ? 'selected' : ''; ?>>
                                            <?= html_escape($j->nama); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>Jenis potongan</label>
                                    <select name="tipe" class="form-control">
                                        <option value="persen"  <?= (!$e || $e->tipe == 'persen') ? 'selected' : ''; ?>>Persen (%)</option>
                                        <option value="nominal" <?= ($e && $e->tipe == 'nominal') ? 'selected' : ''; ?>>Nominal (Rp)</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Nilai</label>
                                    <input type="number" name="nilai" min="1" class="form-control" required
                                           value="<?= $e ? (int) $e->nilai : ''; ?>">
                                </div>
                            </div>
                            <small class="text-muted d-block mb-3">Persen 100 = <b>gratis</b>.</small>

                            <div class="form-group">
                                <label>Alasan / keterangan</label>
                                <input type="text" name="keterangan" maxlength="255" class="form-control"
                                       placeholder="mis. Tidak mampu (SKTM), yatim"
                                       value="<?= $e ? html_escape($e->keterangan) : ''; ?>">
                            </div>

                            <div class="form-check">
                                <input type="checkbox" name="aktif" value="1" class="form-check-input" id="aktif"
                                       <?= (!$e || $e->aktif) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="aktif">Aktif</label>
                            </div>
                        </div>
                        <div class="card-footer bar-simpan form-aksi">
                            <a href="<?= site_url('tagihan/keringanan'); ?>" class="btn btn-sekunder">Batal</a>
                            <button type="submit" class="btn btn-utama"><i class="fas fa-save"></i> Simpan</button>
                        </div>
                        <?= form_close(); ?>
                    </div>

                    <div class="callout callout-info">
                        <small>
                            Keringanan diterapkan otomatis saat <b>Buat Tagihan</b>. Jika siswa punya
                            beberapa keringanan, yang paling besar yang dipakai.
                            Tagihan yang <b>sudah dibuat</b> tidak berubah; ubah lewat tombol
                            <i>Diskon</i> di Daftar Tagihan.
                        </small>
                    </div>
                </div>

                <!-- Tabel -->
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body table-responsive">
                            <table class="table table-bordered table-striped tabel-kartu-hp">
                                <thead>
                                    <tr>
                                        <th>Siswa</th>
                                        <th>Berlaku untuk</th>
                                        <th>Potongan</th>
                                        <th>Alasan</th>
                                        <th>Diberikan oleh</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($daftar as $k): ?>
                                        <tr>
                                            <td><?= html_escape($k->nama); ?><br><small class="text-muted"><?= html_escape($k->nis); ?></small></td>
                                            <td><?= $k->jenis_id ? html_escape($k->jenis_nama) : '<i>Semua jenis</i>'; ?></td>
                                            <td>
                                                <?php if ($k->tipe == 'persen'): ?>
                                                    <?= (int) $k->nilai; ?>%
                                                    <?= ((int) $k->nilai >= 100) ? '<span class="badge badge-primary">Gratis</span>' : ''; ?>
                                                <?php else: ?>
                                                    <?= $rp($k->nilai); ?>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= html_escape($k->keterangan); ?></td>
                                            <td>
                                                <?= badge_penginput(
                                                    isset($k->dibuat_oleh) ? $k->dibuat_oleh : null,
                                                    isset($k->dibuat_oleh_nama) ? $k->dibuat_oleh_nama : null,
                                                    'Diberikan oleh'
                                                ); ?>
                                                <?php
                                                $pengubah = nama_penginput(
                                                    isset($k->diubah_oleh) ? $k->diubah_oleh : null,
                                                    isset($k->diubah_oleh_nama) ? $k->diubah_oleh_nama : null
                                                );
                                                $pemberi = nama_penginput(
                                                    isset($k->dibuat_oleh) ? $k->dibuat_oleh : null,
                                                    isset($k->dibuat_oleh_nama) ? $k->dibuat_oleh_nama : null
                                                );
                                                if ($pengubah !== '-' && $pengubah !== $pemberi): ?>
                                                    <small class="text-muted d-block" title="Terakhir diubah oleh <?= html_escape($pengubah); ?>">
                                                        Diubah: <?= html_escape($pengubah); ?>
                                                    </small>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= $k->aktif ? '<span class="badge badge-success">Aktif</span>' : '<span class="badge badge-light">Nonaktif</span>'; ?></td>
                                            <td class="aksi">
                                                <div class="aksi-baris">
                                                <a href="<?= site_url('tagihan/keringanan?edit=' . (int) $k->id); ?>"
                                                   class="btn btn-xs btn-sekunder"
                                                   title="Edit keringanan" aria-label="Edit keringanan">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                <?php
                                                $judul_hapus = 'Hapus keringanan ' . $k->nama . '?';
                                                $teks_hapus = 'Keringanan ' . $k->nama . ' untuk '
                                                    . ($k->jenis_id ? $k->jenis_nama : 'semua jenis tagihan')
                                                    . ' akan dihapus.';
                                                ?>
                                                <?= form_open('tagihan/keringanan_hapus/' . (int) $k->id, array(
                                                    'class' => 'd-inline',
                                                    'data-konfirmasi' => html_escape($judul_hapus),
                                                    'data-konfirmasi-teks' => html_escape($teks_hapus),
                                                    'data-konfirmasi-label' => 'Hapus',
                                                    'data-konfirmasi-batal' => 'Batal'
                                                )); ?>
                                                    <button type="submit" class="btn btn-xs btn-bahaya" title="Hapus keringanan <?= html_escape($k->nama); ?>" aria-label="Hapus keringanan <?= html_escape($k->nama); ?>">
                                                        <i class="fas fa-trash"></i> Hapus
                                                    </button>
                                                <?= form_close(); ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <?php if (empty($daftar)): ?>
                                        <tr><td colspan="7" class="text-center text-muted">Belum ada keringanan.</td></tr>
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
    // Kotak pencarian pada pilihan siswa (jika plugin select2 tersedia)
    $(function () {
        if ($.fn.select2) {
            $('#siswa_id').select2({theme: 'bootstrap4'});
        }

        // Kalau datang dari tombol Edit, gulir ke form agar langsung terlihat.
        if (/[?&]edit=\d+/.test(window.location.search)) {
            $('html, body').animate({scrollTop: $('.card-primary').offset().top - 80}, 300);
            $('.card-primary').addClass('border-warning');
        }
    });
</script>
