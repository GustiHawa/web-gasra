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
                            <i class="fas fa-exclamation-triangle mr-2"></i>Dashboard Early Warning System
                        </h1>
                        <p class="subtitle mb-0">Real-time Monitoring Transaksi, Revenue & Biaya Pengiriman</p>
                    </div>
                    <div>
                        <span class="badge badge-light" style="font-size: 0.9rem; padding: 0.5rem 1rem;">
                            <i class="far fa-calendar-alt mr-2"></i><?= date('d F Y') ?>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Alert Statistics Cards -->
            <div class="row">
                <!-- Late Deliveries Alert -->
                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="card premium-stat-card border-left-danger shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                        Keterlambatan
                                    </div>
                                    <div class="h2 mb-0 font-weight-bold text-gray-800">
                                        <?= $alerts['late_deliveries'] ?? 0 ?>
                                    </div>
                                    <small class="text-muted">Pengiriman terlambat</small>
                                </div>
                                <div class="premium-stat-icon bg-danger">
                                    <i class="fas fa-clock"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Low Revenue Customers -->
                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="card premium-stat-card border-left-warning shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                        Revenue Rendah
                                    </div>
                                    <div class="h2 mb-0 font-weight-bold text-gray-800">
                                        <?= $alerts['low_revenue_customers'] ?? 0 ?>
                                    </div>
                                    <small class="text-muted">Customer perlu perhatian</small>
                                </div>
                                <div class="premium-stat-icon bg-warning">
                                    <i class="fas fa-dollar-sign"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- High Cost Routes -->
                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="card premium-stat-card border-left-info shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                        Rute Mahal
                                    </div>
                                    <div class="h2 mb-0 font-weight-bold text-gray-800">
                                        <?= $alerts['high_cost_routes'] ?? 0 ?>
                                    </div>
                                    <small class="text-muted">Rute > Rp 600K</small>
                                </div>
                                <div class="premium-stat-icon bg-info">
                                    <i class="fas fa-route"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Transaction Statistics Row -->
            <div class="row">
                <!-- Transaksi Hari Ini -->
                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="card premium-stat-card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Transaksi Hari Ini
                                    </div>
                                    <div class="h3 mb-0 font-weight-bold text-gray-800">
                                        <?= $transaksi_stats['today'] ?? 0 ?>
                                    </div>
                                    <small class="text-muted">Pengiriman tercatat</small>
                                </div>
                                <div class="premium-stat-icon bg-primary">
                                    <i class="fas fa-file-invoice"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Transaksi Minggu Ini -->
                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="card premium-stat-card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        Transaksi Minggu Ini
                                    </div>
                                    <div class="h3 mb-0 font-weight-bold text-gray-800">
                                        <?= $transaksi_stats['this_week'] ?? 0 ?>
                                    </div>
                                    <small class="text-muted">Akumulasi 7 hari</small>
                                </div>
                                <div class="premium-stat-icon bg-success">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Transaksi Bulan Ini -->
                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="card premium-stat-card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                        Transaksi Bulan Ini
                                    </div>
                                    <div class="h3 mb-0 font-weight-bold text-gray-800">
                                        <?= $transaksi_stats['this_month'] ?? 0 ?>
                                    </div>
                                    <small class="text-muted">Total bulanan</small>
                                </div>
                                <div class="premium-stat-icon bg-info">
                                    <i class="fas fa-calendar-alt"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Row -->
            <div class="row">
                <!-- Revenue Trend Chart -->
                <div class="col-xl-6 col-lg-6 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-header py-3 d-flex justify-content-between align-items-center">
                            <h6 class="m-0 font-weight-bold text-success">
                                <i class="fas fa-chart-area mr-2"></i>Trend Revenue Mingguan
                            </h6>
                            <span class="badge badge-success">4 Minggu Terakhir</span>
                        </div>
                        <div class="card-body">
                            <div style="position: relative; height: 300px;">
                                <canvas id="revenueTrendChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Biaya Trend Chart -->
                <div class="col-xl-6 col-lg-6 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-header py-3 d-flex justify-content-between align-items-center">
                            <h6 class="m-0 font-weight-bold text-warning">
                                <i class="fas fa-chart-area mr-2"></i>Trend Biaya Pengiriman Mingguan
                            </h6>
                            <span class="badge badge-warning">4 Minggu Terakhir</span>
                        </div>
                        <div class="card-body">
                            <div style="position: relative; height: 300px;">
                                <canvas id="biayaTrendChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Revenue & Biaya Analysis Row -->
            <div class="row">
                <!-- Top 10 Revenue per Customer -->
                <div class="col-xl-6 col-lg-6 mb-4">
                    <div class="card shadow-sm">
                        <div class="card-header py-3 bg-success text-white">
                            <h6 class="m-0 font-weight-bold">
                                <i class="fas fa-trophy mr-2"></i>Top 10 Revenue per Customer
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover table-sm">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Rank</th>
                                            <th>Customer</th>
                                            <th>Total Transaksi</th>
                                            <th class="text-right">Total Revenue</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(!empty($revenue_per_customer)): ?>
                                            <?php $rank = 1; foreach($revenue_per_customer as $customer): ?>
                                            <tr>
                                                <td>
                                                    <?php if($rank <= 3): ?>
                                                        <span class="badge badge-warning">
                                                            <i class="fas fa-medal"></i> <?= $rank ?>
                                                        </span>
                                                    <?php else: ?>
                                                        <?= $rank ?>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?= htmlspecialchars($customer['customer_name'] ?? '-') ?></td>
                                                <td><?= number_format($customer['total_transaksi'] ?? 0) ?></td>
                                                <td class="text-right font-weight-bold text-success">
                                                    Rp <?= number_format($customer['total_revenue'] ?? 0, 0, ',', '.') ?>
                                                </td>
                                            </tr>
                                            <?php $rank++; endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="4" class="text-center text-muted">Belum ada data revenue</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Biaya Pengiriman Analysis -->
                <div class="col-xl-6 col-lg-6 mb-4">
                    <div class="card shadow-sm">
                        <div class="card-header py-3 bg-warning text-white">
                            <h6 class="m-0 font-weight-bold">
                                <i class="fas fa-calculator mr-2"></i>Analisis Biaya Pengiriman (Top 10)
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover table-sm">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Customer</th>
                                            <th>Zona</th>
                                            <th>Jarak</th>
                                            <th class="text-right">Est. Biaya</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(!empty($biaya_pengiriman)): ?>
                                            <?php foreach($biaya_pengiriman as $biaya): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($biaya['customer_name'] ?? '-') ?></td>
                                                <td><?= htmlspecialchars($biaya['zona'] ?? '-') ?></td>
                                                <td><?= number_format($biaya['jarak_km'] ?? 0, 0) ?> km</td>
                                                <td class="text-right">
                                                    <span class="font-weight-bold <?= ($biaya['estimated_biaya'] ?? 0) > 600000 ? 'text-danger' : 'text-warning' ?>">
                                                        Rp <?= number_format($biaya['estimated_biaya'] ?? 0, 0, ',', '.') ?>
                                                    </span>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="4" class="text-center text-muted">Belum ada data biaya pengiriman</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Real-time Transactions Table -->
            <?php if(!empty($transaksi_realtime)): ?>
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-header py-3 bg-primary text-white">
                            <h6 class="m-0 font-weight-bold">
                                <i class="fas fa-sync-alt mr-2"></i>Transaksi Real-time Hari Ini
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="thead-dark">
                                        <tr>
                                            <th>ID Transaksi</th>
                                            <th>Customer</th>
                                            <th>Tanggal</th>
                                            <th>Zona</th>
                                            <th>Jarak</th>
                                            <th>No Unit</th>
                                            <th class="text-right">Volume (SM3)</th>
                                            <th class="text-right">Rupiah</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($transaksi_realtime as $trans): ?>
                                        <tr>
                                            <td><span class="badge badge-info"><?= htmlspecialchars($trans['id_transaksi'] ?? '-') ?></span></td>
                                            <td><?= htmlspecialchars($trans['customer_name'] ?? '-') ?></td>
                                            <td><?= isset($trans['tanggal']) ? date('d M Y H:i', strtotime($trans['tanggal'])) : '-' ?></td>
                                            <td><?= htmlspecialchars($trans['zona'] ?? '-') ?></td>
                                            <td><?= number_format($trans['jarak_km'] ?? 0, 0) ?> km</td>
                                            <td><?= htmlspecialchars($trans['no_unit'] ?? '-') ?></td>
                                            <td class="text-right"><?= number_format($trans['volume_sm3'] ?? 0, 2) ?></td>
                                            <td class="text-right font-weight-bold text-success">
                                                Rp <?= number_format($trans['total_rupiah'] ?? 0, 0, ',', '.') ?>
                                            </td>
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
// Revenue Trend Chart
<?php if(!empty($revenue_trend)): ?>
const revenueData = <?= json_encode($revenue_trend) ?>;
const revenueLabels = revenueData.map(item => 'Week ' + item.minggu);
const revenueValues = revenueData.map(item => parseFloat(item.total_revenue));

const revenueCtx = document.getElementById('revenueTrendChart').getContext('2d');
new Chart(revenueCtx, {
    type: 'line',
    data: {
        labels: revenueLabels,
        datasets: [{
            label: 'Total Revenue (Rp)',
            data: revenueValues,
            backgroundColor: 'rgba(40, 167, 69, 0.2)',
            borderColor: 'rgba(40, 167, 69, 1)',
            borderWidth: 3,
            fill: true,
            tension: 0.4,
            pointRadius: 6,
            pointHoverRadius: 8,
            pointBackgroundColor: 'rgba(40, 167, 69, 1)',
            pointBorderColor: '#fff',
            pointBorderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: true,
                position: 'top',
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return 'Rp ' + (value / 1000000).toFixed(1) + 'M';
                    }
                }
            }
        }
    }
});
<?php endif; ?>

// Biaya Trend Chart
<?php if(!empty($biaya_trend)): ?>
const biayaData = <?= json_encode($biaya_trend) ?>;
const biayaLabels = biayaData.map(item => 'Week ' + item.minggu);
const biayaValues = biayaData.map(item => parseFloat(item.total_biaya));

const biayaCtx = document.getElementById('biayaTrendChart').getContext('2d');
new Chart(biayaCtx, {
    type: 'line',
    data: {
        labels: biayaLabels,
        datasets: [{
            label: 'Total Biaya Estimasi (Rp)',
            data: biayaValues,
            backgroundColor: 'rgba(255, 193, 7, 0.2)',
            borderColor: 'rgba(255, 193, 7, 1)',
            borderWidth: 3,
            fill: true,
            tension: 0.4,
            pointRadius: 6,
            pointHoverRadius: 8,
            pointBackgroundColor: 'rgba(255, 193, 7, 1)',
            pointBorderColor: '#fff',
            pointBorderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: true,
                position: 'top',
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return 'Rp ' + (value / 1000000).toFixed(1) + 'M';
                    }
                }
            }
        }
    }
});
<?php endif; ?>
</script>
