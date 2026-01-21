
<div class="container mt-4">
    <h1>Monitoring Dashboard</h1>
    <p>Selamat datang di modul Monitoring. Silakan pilih fitur monitoring di sidebar atau gunakan tabung siluman detection.</p>
    <a href="<?= base_url('monitoring/tabung_siluman') ?>" class="btn btn-warning mb-3">Lihat Tabung Siluman</a>

    <?php if (!empty($summary)) { ?>
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">Ringkasan Monitoring</div>
        <div class="card-body">
            <ul>
                <li>Total Pengiriman Aktif: <b><?= $summary['total_active_deliveries'] ?? 0 ?></b></li>
                <li>Tabung Siluman (>30 hari): <b><?= $summary['tabung_siluman_count'] ?? 0 ?></b></li>
                <li>Pelanggan Berisiko: <b><?= $summary['customers_at_risk'] ?? 0 ?></b></li>
                <li>Critical Alerts: <b><?= $summary['critical_alerts'] ?? 0 ?></b></li>
                <li>Warning Alerts: <b><?= $summary['warning_alerts'] ?? 0 ?></b></li>
            </ul>
        </div>
    </div>
    <?php } ?>

    <?php if (!empty($active_deliveries)) { ?>
    <div class="card mb-4">
        <div class="card-header bg-info text-white">Pengiriman Aktif</div>
        <div class="card-body p-0">
            <div class="table-responsive">
            <table class="table table-sm table-bordered mb-0">
                <thead><tr>
                    <th>Customer</th><th>No. Transaksi</th><th>Tanggal</th><th>Rack</th><th>Hari di Customer</th><th>Risk</th>
                </tr></thead>
                <tbody>
                <?php foreach($active_deliveries as $row): ?>
                <tr>
                    <td><?= $row['nama_customer'] ?></td>
                    <td><?= $row['nomor_transaksi'] ?? '-' ?></td>
                    <td><?= $row['tanggal'] ?></td>
                    <td><?= $row['no_rack'] ?></td>
                    <td><?= $row['days_at_customer'] ?></td>
                    <td><?= $row['risk_level'] ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        </div>
    </div>
    <?php } ?>

    <?php if (!empty($early_warning)) { ?>
    <div class="card mb-4">
        <div class="card-header bg-warning">Early Warning Kontrak</div>
        <div class="card-body">
            <ul>
            <?php foreach($early_warning as $ew): ?>
                <li><?= $ew['nama_customer'] ?>: <?= $ew['fulfillment_percentage'] ?>% (<?= $ew['warning_level'] ?>)</li>
            <?php endforeach; ?>
            </ul>
        </div>
    </div>
    <?php } ?>

    <?php if (empty($summary) && empty($active_deliveries) && empty($early_warning)) { ?>
        <div class="alert alert-info">Belum ada data monitoring yang bisa ditampilkan.</div>
    <?php } ?>
</div>
