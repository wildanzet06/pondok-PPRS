<div class="content-wrapper bg-white pt-4">
    <section class="content-header">
        <div class="container-fluid">
            <div class="d-sm-flex justify-content-between mb-2">
                <h1><?= $subjudul ?></h1>
                <div class="d-flex align-items-center">
                    <label for="limit-log" class="mr-2 mb-0 small text-muted">Tampilkan</label>
                    <select id="limit-log" class="form-control form-control-sm mr-2" style="width:auto; min-width:96px;">
                        <option value="50">50</option>
                        <option value="100" selected>100</option>
                        <option value="200">200</option>
                        <option value="500">500</option>
                    </select>
                    <button type="button" id="btn-refresh-log" class="btn btn-sm btn-sekunder mr-2">
                        <i class="fa fa-sync"></i> Muat ulang
                    </button>
                    <button type="button" id="btn-hapus-log" class="btn btn-sm btn-bahaya">
                        <i class="fa fa-trash"></i> Hapus semua log
                    </button>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card my-shadow">
                <div class="card-header">
                    <h6 class="card-title mb-0"><i class="fas fa-history mr-2 text-primary"></i>Aktivitas pengguna</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0">
                            <thead>
                            <tr>
                                <th style="width:56px" class="text-center">No</th>
                                <th style="width:180px">Waktu</th>
                                <th>Nama</th>
                                <th style="width:120px">Peran</th>
                                <th>Aktivitas</th>
                                <th style="width:160px">IP / Agen</th>
                            </tr>
                            </thead>
                            <tbody id="tabel-log-body">
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Memuat log aktivitas...</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
    $(function () {
        function esc(s) {
            return $('<div>').text(s == null ? '' : String(s)).html();
        }

        function labelGroup(g) {
            if (g === '1') return '<span class="badge badge-danger">Admin</span>';
            if (g === '2') return '<span class="badge badge-info">Guru</span>';
            if (g === '3') return '<span class="badge badge-success">Siswa</span>';
            return '<span class="badge badge-secondary">-</span>';
        }

        function tipeLabel(t) {
            var map = {
                '1': ['Login', 'success'],
                '2': ['Logout', 'secondary'],
                '3': ['Tambah', 'primary'],
                '4': ['Ubah', 'warning'],
                '5': ['Hapus', 'danger']
            };
            var item = map[String(t)] || ['Aktivitas', 'light'];
            return '<span class="badge badge-' + item[1] + ' mr-1">' + item[0] + '</span>';
        }

        function formatWaktu(w) {
            if (!w) return '-';
            try {
                var d = new Date(w.replace(' ', 'T'));
                if (!isNaN(d.getTime())) {
                    return d.toLocaleString('id-ID', {day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit'});
                }
            } catch (e) {}
            return esc(w);
        }

        function muatLog() {
            var limit = $('#limit-log').val() || 100;
            $('#tabel-log-body').html('<tr><td colspan="6" class="text-center text-muted py-4">Memuat log aktivitas...</td></tr>');
            $.getJSON(base_url + 'userlog/getlog?limit=' + encodeURIComponent(limit), function (data) {
                if (!data || !data.length) {
                    $('#tabel-log-body').html('<tr><td colspan="6" class="text-center text-muted py-4">Belum ada log aktivitas.</td></tr>');
                    return;
                }
                var html = '';
                $.each(data, function (i, row) {
                    var nama = row.id_group === '1' ? (row.first_name || 'Admin') : ((row.first_name || '') + ' ' + (row.last_name || '')).trim();
                    if (!nama) nama = '-';
                    var aktivitas = tipeLabel(row.log_type) + ' ' + esc(row.log_desc || '-');
                    var agen = esc(row.agent || '-');
                    var ip = esc(row.address || '');
                    var meta = ip ? '<div class="small text-muted">' + ip + '</div><div class="small text-muted text-truncate" style="max-width:220px" title="' + agen + '">' + agen + '</div>' : '<div class="small text-muted text-truncate" style="max-width:220px" title="' + agen + '">' + agen + '</div>';
                    html += '<tr>' +
                        '<td class="text-center">' + (i + 1) + '</td>' +
                        '<td class="text-nowrap">' + formatWaktu(row.log_time) + '</td>' +
                        '<td>' + esc(nama) + '</td>' +
                        '<td>' + labelGroup(row.id_group) + '</td>' +
                        '<td>' + aktivitas + '</td>' +
                        '<td>' + meta + '</td>' +
                        '</tr>';
                });
                $('#tabel-log-body').html(html);
            }).fail(function () {
                $('#tabel-log-body').html('<tr><td colspan="6" class="text-center text-danger py-4">Gagal memuat log aktivitas.</td></tr>');
            });
        }

        $('#btn-refresh-log').on('click', muatLog);
        $('#limit-log').on('change', muatLog);

        $('#btn-hapus-log').on('click', function () {
            swal.fire({
                title: 'Hapus semua log?',
                text: 'Semua riwayat aktivitas pengguna akan dihapus permanen.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#B91C1C',
                cancelButtonColor: '#6B7280',
                confirmButtonText: 'Ya, hapus semua',
                cancelButtonText: 'Batal'
            }).then(function (result) {
                if (!result.value) return;
                $.ajax({
                    url: base_url + 'userlog/hapus',
                    type: 'GET',
                    success: function (res) {
                        if (res && res.status) {
                            swal.fire({title: 'Berhasil', text: res.message || 'Log aktivitas dihapus.', icon: 'success', timer: 1800, showConfirmButton: false});
                            muatLog();
                        } else {
                            swal.fire({title: 'Gagal', text: (res && res.message) || 'Gagal menghapus log aktivitas.', icon: 'error'});
                        }
                    },
                    error: function (xhr) {
                        var msg = 'Gagal menghapus log aktivitas.';
                        if (xhr && xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                        swal.fire({title: 'Gagal', text: msg, icon: 'error'});
                    }
                });
            });
        });

        muatLog();
    });
</script>
