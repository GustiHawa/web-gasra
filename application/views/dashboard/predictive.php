<!-- Content Wrapper -->
<div id="content-wrapper" class="d-flex flex-column">

    <!-- Main Content -->
    <div id="content">

        <!-- Begin Page Content -->
        <div class="container-fluid">

            <!-- Page Header -->
            <div class="premium-page-header mb-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-0 text-white font-weight-bold">
                            <i class="fas fa-chart-line mr-2"></i>Dashboard Predictive Jadwal Pengiriman
                        </h1>
                        <p class="subtitle mb-0">Monitoring & Prediksi Keterlambatan Pengiriman CNG</p>
                    </div>
                    <div>
                        <span class="badge badge-light" style="font-size: 0.9rem; padding: 0.5rem 1rem;">
                            <i class="far fa-calendar-alt mr-2"></i><?= date('d F Y') ?>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards Row -->
            <div class="row">
                <!-- Jadwal Hari Ini -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card premium-stat-card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Jadwal Hari Ini
                                    </div>
                                    <div class="h3 mb-0 font-weight-bold text-gray-800">
                                        <?= $stats['jadwal_hari_ini'] ?? 0 ?>
                                    </div>
                                    <small class="text-muted">Pengiriman terjadwal</small>
                                </div>
                                <div class="premium-stat-icon bg-primary">
                                    <i class="fas fa-calendar-check"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Jadwal Minggu Ini -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card premium-stat-card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        Jadwal 7 Hari
                                    </div>
                                    <div class="h3 mb-0 font-weight-bold text-gray-800">
                                        <?= $stats['jadwal_minggu_ini'] ?? 0 ?>
                                    </div>
                                    <small class="text-muted">Pengiriman mendatang</small>
                                </div>
                                <div class="premium-stat-icon bg-success">
                                    <i class="fas fa-truck-loading"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Terlambat -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card premium-stat-card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                        Terlambat
                                    </div>
                                    <div class="h3 mb-0 font-weight-bold text-gray-800">
                                        <?= $stats['total_terlambat'] ?? 0 ?>
                                    </div>
                                    <small class="text-muted">Perlu perhatian</small>
                                </div>
                                <div class="premium-stat-icon bg-danger">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- On-Time Rate -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card premium-stat-card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                        On-Time Rate
                                    </div>
                                    <div class="h3 mb-0 font-weight-bold text-gray-800">
                                        <?php 
                                        $total = ($stats['total_ontime'] ?? 0) + ($stats['total_terlambat'] ?? 0);
                                        $rate = $total > 0 ? round(($stats['total_ontime'] / $total) * 100, 1) : 0;
                                        echo $rate;
                                        ?>%
                                    </div>
                                    <small class="text-muted">Performa pengiriman</small>
                                </div>
                                <div class="premium-stat-icon bg-info">
                                    <i class="fas fa-chart-pie"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Volume vs Kapasitas Chart -->
                <div class="col-xl-8 col-lg-7 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-header py-3 d-flex justify-content-between align-items-center">
                            <h6 class="m-0 font-weight-bold text-primary">
                                <i class="fas fa-chart-bar mr-2"></i>Volume Pengiriman vs Kapasitas Kereta
                            </h6>
                            <span class="badge badge-primary">7 Hari Ke Depan</span>
                        </div>
                        <div class="card-body">
                            <div style="position: relative; height: 300px;">
                                <canvas id="volumeCapacityChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Zona Risiko Tinggi -->
                <div class="col-xl-4 col-lg-5 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-danger">
                                <i class="fas fa-map-marker-alt mr-2"></i>Zona Risiko Delay Tertinggi
                            </h6>
                        </div>
                        <div class="card-body">
                            <?php if(!empty($high_risk_zones)): ?>
                                <?php foreach($high_risk_zones as $zone): ?>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="font-weight-bold"><?= htmlspecialchars($zone['zona']) ?></span>
                                        <span class="badge badge-danger"><?= $zone['persentase_delay'] ?>%</span>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar bg-danger" role="progressbar" 
                                             style="width: <?= $zone['persentase_delay'] ?>%"></div>
                                    </div>
                                    <small class="text-muted">
                                        <?= $zone['jumlah_terlambat'] ?>/<?= $zone['total_jadwal'] ?> terlambat 
                                        · Jarak avg: <?= number_format($zone['avg_jarak'], 0) ?> km
                                    </small>
                                </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="text-center text-muted py-4">
                                    <i class="fas fa-check-circle fa-3x mb-3"></i>
                                    <p>Tidak ada zona dengan risiko tinggi</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Timeline Jadwal Pengiriman -->
                <div class="col-xl-8 mb-4">
                    <div class="card shadow-sm">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">
                                <i class="fas fa-calendar-alt mr-2"></i>Timeline Jadwal Pengiriman (7 Hari)
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Jam</th>
                                            <th>Customer</th>
                                            <th>Zona</th>
                                            <th>Jarak</th>
                                            <th>Unit</th>
                                            <th>Target SM3</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(!empty($jadwal_timeline)): ?>
                                            <?php foreach($jadwal_timeline as $jadwal): ?>
                                            <tr>
                                                <td><?= date('d M Y', strtotime($jadwal['tanggal_rencana'])) ?></td>
                                                <td><?= date('H:i', strtotime($jadwal['jam_rencana'])) ?></td>
                                                <td><?= htmlspecialchars($jadwal['nama_customer']) ?></td>
                                                <td><span class="badge badge-secondary"><?= htmlspecialchars($jadwal['zona']) ?></span></td>
                                                <td><?= number_format($jadwal['jarak_km'], 0) ?> km</td>
                                                <td><?= $jadwal['jumlah_unit_dibutuhkan'] ?> unit</td>
                                                <td><?= number_format($jadwal['target_kirim_sm3'], 2) ?></td>
                                                <td>
                                                    <span class="badge badge-<?= $jadwal['status_color'] ?>">
                                                        <?= $jadwal['status'] ?>
                                                    </span>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="8" class="text-center text-muted py-4">
                                                    <i class="fas fa-inbox fa-2x mb-2"></i>
                                                    <p>Belum ada jadwal pengiriman</p>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Target Kirim Hari Ini -->
                <div class="col-xl-4 mb-4">
                    <div class="card shadow-sm">
                        <div class="card-header py-3 bg-primary text-white">
                            <h6 class="m-0 font-weight-bold">
                                <i class="fas fa-bullseye mr-2"></i>Target Kirim Hari Ini
                            </h6>
                        </div>
                        <div class="card-body" style="max-height: 500px; overflow-y: auto;">
                            <?php if(!empty($todays_targets)): ?>
                                <?php foreach($todays_targets as $target): ?>
                                <div class="mb-3 pb-3 border-bottom">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div>
                                            <h6 class="mb-1 font-weight-bold"><?= htmlspecialchars($target['nama_customer']) ?></h6>
                                            <small class="text-muted">
                                                <i class="fas fa-map-marker-alt mr-1"></i><?= htmlspecialchars($target['zona']) ?>
                                                · <?= $target['jarak_km'] ?> km
                                            </small>
                                        </div>
                                        <span class="badge badge-<?= 
                                            $target['kategori_jarak'] == 'Jauh' ? 'danger' : 
                                            ($target['kategori_jarak'] == 'Sedang' ? 'warning' : 'success') 
                                        ?>"><?= $target['kategori_jarak'] ?></span>
                                    </div>
                                    <div class="d-flex justify-content-between text-sm">
                                        <span><i class="fas fa-clock mr-1"></i><?= date('H:i', strtotime($target['jam_rencana'])) ?></span>
                                        <span><i class="fas fa-truck mr-1"></i><?= $target['jumlah_unit_dibutuhkan'] ?> unit</span>
                                        <span><i class="fas fa-cube mr-1"></i><?= number_format($target['target_kirim_sm3'], 1) ?> SM3</span>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="text-center text-muted py-4">
                                    <i class="fas fa-check-circle fa-3x mb-3 text-success"></i>
                                    <p>Tidak ada target kirim hari ini</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Predictive Delays Alert -->
            <?php if(!empty($predictive_delays)): ?>
            <div class="row">
                <div class="col-12 mb-4">
                    <div class="card shadow-sm border-left-warning">
                        <div class="card-header bg-warning text-white py-3">
                            <h6 class="m-0 font-weight-bold">
                                <i class="fas fa-exclamation-circle mr-2"></i>Prediksi Keterlambatan (High Risk)
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Customer</th>
                                            <th>Zona</th>
                                            <th>Tanggal Rencana</th>
                                            <th>Jarak</th>
                                            <th>Risk Score</th>
                                            <th>Prediksi</th>
                                            <th>Rekomendasi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($predictive_delays as $delay): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($delay['nama_customer'] ?? '-') ?></td>
                                            <td><?= htmlspecialchars($delay['kota'] ?? '-') ?></td>
                                            <td><?= isset($delay['tanggal_rencana']) ? date('d M Y', strtotime($delay['tanggal_rencana'])) : '-' ?></td>
                                            <td><?= isset($delay['jarak_km']) ? number_format($delay['jarak_km'], 0) . ' km' : '-' ?></td>
                                            <td>
                                                <span class="badge badge-danger"><?= $delay['risk_score'] ?? 0 ?>/100</span>
                                            </td>
                                            <td><?= htmlspecialchars($delay['prediction'] ?? 'Berisiko Terlambat') ?></td>
                                            <td><small class="text-muted"><?= htmlspecialchars($delay['recommendation'] ?? 'Perlu monitoring ketat') ?></small></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

        </div>
        <!-- /.container-fluid -->

    </div>
    <!-- End of Main Content -->

</div>
<!-- End of Content Wrapper -->

<!-- Chart.js Script -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
// Volume vs Capacity Chart
<?php if(!empty($volume_vs_capacity)): ?>
const volumeData = <?= json_encode($volume_vs_capacity) ?>;
const labels = volumeData.map(item => {
    const date = new Date(item.tanggal);
    return date.toLocaleDateString('id-ID', { month: 'short', day: 'numeric' });
});
const volumeValues = volumeData.map(item => parseInt(item.volume_dibutuhkan));
const capacityValues = volumeData.map(item => parseInt(item.kapasitas_tersedia));

const ctx = document.getElementById('volumeCapacityChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: labels,
        datasets: [{
            label: 'Volume Dibutuhkan',
            data: volumeValues,
            backgroundColor: 'rgba(54, 162, 235, 0.2)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 3,
            fill: true,
            tension: 0.4,
            pointRadius: 5,
            pointHoverRadius: 7
        }, {
            label: 'Kapasitas Tersedia',
            data: capacityValues,
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            borderColor: 'rgba(75, 192, 192, 1)',
            borderWidth: 3,
            fill: true,
            tension: 0.4,
            pointRadius: 5,
            pointHoverRadius: 7
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'top',
            },
            title: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                title: {
                    display: true,
                    text: 'Jumlah Unit'
                }
            }
        }
    }
});
<?php endif; ?>
</script>
