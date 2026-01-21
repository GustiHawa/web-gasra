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
                            <i class="fas fa-warehouse mr-2"></i>Dashboard Monitoring Stock Kereta
                        </h1>
                        <p class="subtitle mb-0">Real-time Inventory & Alokasi Kereta CNG</p>
                    </div>
                    <div>
                        <span class="badge badge-light" style="font-size: 0.9rem; padding: 0.5rem 1rem;">
                            <i class="far fa-calendar-alt mr-2"></i><?= date('d F Y') ?>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Stock Statistics Cards -->
            <div class="row">
                <!-- Total Kereta -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card premium-stat-card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Total Kereta
                                    </div>
                                    <div class="h2 mb-0 font-weight-bold text-gray-800">
                                        <?= $stock_stats['total_kereta'] ?? 0 ?>
                                    </div>
                                    <small class="text-muted">Unit kereta terdaftar</small>
                                </div>
                                <div class="premium-stat-icon bg-primary">
                                    <i class="fas fa-train"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kereta Available -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card premium-stat-card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        Available
                                    </div>
                                    <div class="h2 mb-0 font-weight-bold text-gray-800">
                                        <?= $stock_stats['kereta_available'] ?? 0 ?>
                                    </div>
                                    <small class="text-muted">Siap digunakan</small>
                                </div>
                                <div class="premium-stat-icon bg-success">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kereta In Use -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card premium-stat-card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                        In Use
                                    </div>
                                    <div class="h2 mb-0 font-weight-bold text-gray-800">
                                        <?= $stock_stats['kereta_in_use'] ?? 0 ?>
                                    </div>
                                    <small class="text-muted">Sedang digunakan</small>
                                </div>
                                <div class="premium-stat-icon bg-warning">
                                    <i class="fas fa-truck-loading"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kereta Maintenance -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card premium-stat-card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                        Maintenance
                                    </div>
                                    <div class="h2 mb-0 font-weight-bold text-gray-800">
                                        <?= $stock_stats['kereta_maintenance'] ?? 0 ?>
                                    </div>
                                    <small class="text-muted">Dalam perbaikan</small>
                                </div>
                                <div class="premium-stat-icon bg-danger">
                                    <i class="fas fa-tools"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Row -->
            <div class="row">
                <!-- Stock Movement Chart -->
                <div class="col-xl-8 col-lg-7 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-header py-3 d-flex justify-content-between align-items-center">
                            <h6 class="m-0 font-weight-bold text-primary">
                                <i class="fas fa-chart-line mr-2"></i>Pergerakan Stock Kereta
                            </h6>
                            <span class="badge badge-primary">7 Hari Terakhir</span>
                        </div>
                        <div class="card-body">
                            <div style="position: relative; height: 300px;">
                                <canvas id="stockMovementChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stock by Customer Chart -->
                <div class="col-xl-4 col-lg-5 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-info">
                                <i class="fas fa-chart-bar mr-2"></i>Stock per Customer
                            </h6>
                        </div>
                        <div class="card-body">
                            <div style="position: relative; height: 300px;">
                                <canvas id="stockByCustomerChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Insufficient Stock Alert -->
            <?php if(!empty($insufficient_stock)): ?>
            <div class="row">
                <div class="col-12 mb-4">
                    <div class="card shadow-sm border-left-danger">
                        <div class="card-header py-3 bg-danger text-white">
                            <h6 class="m-0 font-weight-bold">
                                <i class="fas fa-exclamation-triangle mr-2"></i>Alert: Customer dengan Stock Tidak Mencukupi
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Customer</th>
                                            <th>Zona</th>
                                            <th class="text-center">Stock Tersedia</th>
                                            <th class="text-center">Kebutuhan</th>
                                            <th class="text-center">Selisih</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($insufficient_stock as $stock): ?>
                                        <tr>
                                            <td class="font-weight-bold"><?= htmlspecialchars($stock['nama_customer'] ?? '-') ?></td>
                                            <td><?= htmlspecialchars($stock['kota'] ?? '-') ?></td>
                                            <td class="text-center">
                                                <span class="badge badge-warning"><?= $stock['stock_tersedia'] ?? 0 ?></span>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge badge-info"><?= $stock['kebutuhan'] ?? 0 ?></span>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge badge-danger">-<?= abs($stock['selisih'] ?? 0) ?></span>
                                            </td>
                                            <td>
                                                <span class="badge badge-danger">
                                                    <i class="fas fa-exclamation-circle"></i> Kurang Stock
                                                </span>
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

            <!-- Stock vs Need Table -->
            <div class="row">
                <div class="col-xl-6 col-lg-6 mb-4">
                    <div class="card shadow-sm">
                        <div class="card-header py-3 bg-primary text-white">
                            <h6 class="m-0 font-weight-bold">
                                <i class="fas fa-balance-scale mr-2"></i>Stock vs Kebutuhan per Customer
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover table-sm">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Customer</th>
                                            <th class="text-center">Stock</th>
                                            <th class="text-center">Kebutuhan</th>
                                            <th class="text-center">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(!empty($stock_vs_need)): ?>
                                            <?php foreach($stock_vs_need as $item): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($item['nama_customer'] ?? '-') ?></td>
                                                <td class="text-center">
                                                    <span class="badge badge-info"><?= $item['stock_tersedia'] ?? 0 ?></span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge badge-secondary"><?= $item['kebutuhan'] ?? 0 ?></span>
                                                </td>
                                                <td class="text-center">
                                                    <?php 
                                                    $selisih = ($item['stock_tersedia'] ?? 0) - ($item['kebutuhan'] ?? 0);
                                                    if($selisih >= 0): 
                                                    ?>
                                                        <span class="badge badge-success">
                                                            <i class="fas fa-check"></i> Cukup
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="badge badge-danger">
                                                            <i class="fas fa-times"></i> Kurang
                                                        </span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="4" class="text-center text-muted">Belum ada data</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Alokasi Kereta Table -->
                <div class="col-xl-6 col-lg-6 mb-4">
                    <div class="card shadow-sm">
                        <div class="card-header py-3 bg-success text-white">
                            <h6 class="m-0 font-weight-bold">
                                <i class="fas fa-sitemap mr-2"></i>Alokasi Kereta per Customer
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover table-sm">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Customer</th>
                                            <th class="text-center">Available</th>
                                            <th class="text-center">In Use</th>
                                            <th class="text-center">Maintenance</th>
                                            <th class="text-center">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(!empty($alokasi_kereta)): ?>
                                            <?php foreach($alokasi_kereta as $alokasi): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($alokasi['nama_customer'] ?? '-') ?></td>
                                                <td class="text-center">
                                                    <span class="badge badge-success"><?= $alokasi['available'] ?? 0 ?></span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge badge-warning"><?= $alokasi['in_use'] ?? 0 ?></span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge badge-danger"><?= $alokasi['maintenance'] ?? 0 ?></span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge badge-primary font-weight-bold"><?= $alokasi['total'] ?? 0 ?></span>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="5" class="text-center text-muted">Belum ada data alokasi</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <!-- /.container-fluid -->

    </div>
    <!-- End of Main Content -->

</div>
<!-- End of Content Wrapper -->

<!-- Chart.js Script -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
// Stock Movement Chart (Line Chart - 7 Days)
<?php if(!empty($stock_movement)): ?>
const stockMovementData = <?= json_encode($stock_movement) ?>;
const movementLabels = stockMovementData.map(item => {
    const date = new Date(item.tanggal);
    return date.toLocaleDateString('id-ID', { month: 'short', day: 'numeric' });
});
const availableValues = stockMovementData.map(item => parseInt(item.available));
const inUseValues = stockMovementData.map(item => parseInt(item.in_use));
const maintenanceValues = stockMovementData.map(item => parseInt(item.maintenance));

const movementCtx = document.getElementById('stockMovementChart').getContext('2d');
new Chart(movementCtx, {
    type: 'line',
    data: {
        labels: movementLabels,
        datasets: [{
            label: 'Available',
            data: availableValues,
            backgroundColor: 'rgba(40, 167, 69, 0.2)',
            borderColor: 'rgba(40, 167, 69, 1)',
            borderWidth: 3,
            fill: true,
            tension: 0.4,
            pointRadius: 5,
            pointHoverRadius: 7
        }, {
            label: 'In Use',
            data: inUseValues,
            backgroundColor: 'rgba(255, 193, 7, 0.2)',
            borderColor: 'rgba(255, 193, 7, 1)',
            borderWidth: 3,
            fill: true,
            tension: 0.4,
            pointRadius: 5,
            pointHoverRadius: 7
        }, {
            label: 'Maintenance',
            data: maintenanceValues,
            backgroundColor: 'rgba(220, 53, 69, 0.2)',
            borderColor: 'rgba(220, 53, 69, 1)',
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
                    text: 'Jumlah Kereta'
                }
            }
        }
    }
});
<?php endif; ?>

// Stock by Customer Chart (Horizontal Bar Chart)
<?php if(!empty($stock_by_customer)): ?>
const stockCustomerData = <?= json_encode($stock_by_customer) ?>;
const customerLabels = stockCustomerData.map(item => item.nama_customer);
const customerStockValues = stockCustomerData.map(item => parseInt(item.total_kereta));

const customerCtx = document.getElementById('stockByCustomerChart').getContext('2d');
new Chart(customerCtx, {
    type: 'bar',
    data: {
        labels: customerLabels,
        datasets: [{
            label: 'Total Kereta',
            data: customerStockValues,
            backgroundColor: [
                'rgba(54, 162, 235, 0.7)',
                'rgba(75, 192, 192, 0.7)',
                'rgba(255, 206, 86, 0.7)',
                'rgba(153, 102, 255, 0.7)',
                'rgba(255, 159, 64, 0.7)',
                'rgba(255, 99, 132, 0.7)'
            ],
            borderColor: [
                'rgba(54, 162, 235, 1)',
                'rgba(75, 192, 192, 1)',
                'rgba(255, 206, 86, 1)',
                'rgba(153, 102, 255, 1)',
                'rgba(255, 159, 64, 1)',
                'rgba(255, 99, 132, 1)'
            ],
            borderWidth: 2
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            x: {
                beginAtZero: true,
                title: {
                    display: true,
                    text: 'Jumlah Kereta'
                }
            }
        }
    }
});
<?php endif; ?>
</script>
