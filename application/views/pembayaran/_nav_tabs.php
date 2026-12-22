<?php
$keuangan_halaman = $this->uri->segment(1);
$keuangan_aksi = $this->uri->segment(2);
$keuangan_tab = (string) $this->input->get('tab');
$is_pembayaran = $keuangan_halaman === 'pembayaran';
$is_tagihan = $keuangan_halaman === 'tagihan';
$is_pengaturan = $is_tagihan && in_array($keuangan_aksi, array('jenis', 'keringanan'), true);
$is_rekening = $is_pembayaran && $keuangan_aksi === 'setting_spp';
$is_tunai = $is_pembayaran && $keuangan_aksi === 'tunai';
$is_ringkasan = $is_pembayaran && !$is_tunai && !$is_rekening
    && !in_array($keuangan_aksi, array('laporan', 'tunggakan'), true)
    && $keuangan_tab !== 'pending' && $keuangan_tab !== 'riwayat';
?>
<div class="container-fluid mb-3">
    <nav class="nav nav-pills flex-wrap align-items-center" aria-label="Navigasi keuangan">
        <a class="nav-link <?= $is_ringkasan ? 'active' : ''; ?>" href="<?= site_url('pembayaran'); ?>">
            Ringkasan
        </a>
        <a class="nav-link <?= $is_pembayaran && $keuangan_tab === 'pending' ? 'active' : ''; ?>"
           href="<?= site_url('pembayaran?tab=pending'); ?>">
            Bukti Transfer
            <?php if (!empty($total_pending)): ?>
                <span class="badge badge-warning ml-1"><?= (int) $total_pending; ?></span>
            <?php endif; ?>
        </a>
        <a class="nav-link <?= $is_tagihan && !$is_pengaturan ? 'active' : ''; ?>"
           href="<?= site_url('tagihan?status=tunggakan'); ?>">Belum Lunas</a>
        <a class="nav-link <?= $is_pembayaran && $keuangan_tab === 'riwayat' ? 'active' : ''; ?>"
           href="<?= site_url('pembayaran?tab=riwayat'); ?>">Riwayat Bayar</a>
        <a class="nav-link <?= $is_tunai ? 'active' : ''; ?>" href="<?= site_url('pembayaran/tunai'); ?>">
            Catat Tunai
        </a>
        <div class="dropdown">
            <button type="button" class="nav-link dropdown-toggle <?= $is_pengaturan ? 'active' : ''; ?>"
                    id="nav-pengaturan-keuangan" data-toggle="dropdown"
                    aria-haspopup="true" aria-expanded="false">
                Pengaturan
            </button>
            <div class="dropdown-menu" aria-labelledby="nav-pengaturan-keuangan">
                <a class="dropdown-item" href="<?= site_url('tagihan/jenis'); ?>">Jenis Pembayaran</a>
                <a class="dropdown-item" href="<?= site_url('tagihan/keringanan'); ?>">Diskon / Keringanan Siswa</a>
            </div>
        </div>
        <a href="<?= site_url('pembayaran/setting_spp'); ?>"
           class="nav-link ml-auto <?= $is_rekening ? 'active' : ''; ?>"
           title="Rekening Bank &amp; Info Transfer" aria-label="Rekening Bank dan Info Transfer">
            <i class="fas fa-cog" aria-hidden="true"></i>
        </a>
    </nav>
</div>
