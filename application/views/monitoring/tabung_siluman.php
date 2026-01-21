<style>
.premium-page-header {
    background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%);
    min-height: 160px;
    margin: -1.5rem -1.5rem 0 -1.5rem;
    padding: 2rem 3rem 5rem 3rem;
    position: relative;
}

.page-title {
    color: white;
    font-weight: 700;
    font-size: 1.8rem;
    margin-bottom: 0;
}

.subtitle {
    color: rgba(255,255,255,0.9);
    font-size: 0.95rem;
}

.stats-card-siluman {
    background: white;
    border-radius: 15px;
    padding: 1.5rem;
    box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
    height: 100%;
}

.stats-number {
    font-size: 2.5rem;
    font-weight: 800;
    margin: 0;
}

.stats-label {
    font-size: 0.9rem;
    color: #6c757d;
    font-weight: 600;
}

.premium-card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
    margin-bottom: 1.5rem;
}

.premium-card-header {
    background: white;
    border-bottom: 2px solid #f0f0f0;
    padding: 1.25rem 1.5rem;
    font-weight: 700;
    font-size: 1.1rem;
    color: #2c3e50;
    border-radius: 15px 15px 0 0;
}

.premium-table thead th {
    background: #f8f9fc;
    color: #2c3e50;
    font-weight: 700;
    text-transform: uppercase;
    font-size: 0.75rem;
    padding: 1rem;
    border: none;
}

.premium-table tbody tr {
    transition: all 0.2s ease;
    border-bottom: 1px solid #f0f0f0;
}

.premium-table tbody tr:hover {
    background: #f8f9fc;
    transform: translateX(3px);
}

.premium-table tbody td {
    padding: 1rem;
    vertical-align: middle;
}

.alert-level-badge {
    padding: 0.4rem 0.8rem;
    border-radius: 6px;
    font-weight: 600;
    font-size: 0.75rem;
    text-transform: uppercase;
}

.alert-level-badge.critical {
    background: #e74a3b;
    color: white;
}

.alert-level-badge.high {
    background: #f6c23e;
    color: white;
}

.alert-level-badge.medium {
    background: #36b9cc;
    color: white;
}

.days-badge {
    background: linear-gradient(135deg, #e74a3b, #c0392b);
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 8px;
    font-weight: 700;
    font-size: 1.1rem;
}

.filter-box {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
}

.revenue-loss {
    color: #e74a3b;
    font-weight: 700;
}
</style>

<!-- Content Wrapper -->
<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        
        <!-- Header -->
        <div class="container-fluid premium-page-header">
            <div class="d-sm-flex align-items-center justify-content-between">
                <div>
                    <h1 class="page-title">
                        <i class="fas fa-box-open"></i> Tabung Siluman - Rack Missing Report
                    </h1>
                    <p class="subtitle mb-0 mt-2">
                        <i class="fas fa-exclamation-triangle"></i> Monitoring rack yang tidak kembali lebih dari 30 hari
                    </p>
                </div>
                <button class="btn btn-light btn-sm" onclick="refreshData()">
                    <i class="fas fa-sync-alt"></i> Refresh Data
                </button>
            </div>
        </div>

        <div class="container-fluid px-4" style="margin-top: -4.5rem; position: relative; z-index: 10;">
            
            <!-- Summary Cards -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="stats-card-siluman">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="stats-number text-danger" id="total_siluman"><?= $summary['total_siluman'] ?? 0 ?></p>
                                <p class="stats-label">Total Rack Hilang</p>
                            </div>
                            <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #e74a3b, #c0392b); 
                                        border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-box-open fa-2x text-white"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="stats-card-siluman">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="stats-number text-warning" id="critical_count"><?= $summary['critical'] ?? 0 ?></p>
                                <p class="stats-label">Critical (>60 hari)</p>
                            </div>
                            <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #f6c23e, #dda20a); 
                                        border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-exclamation-circle fa-2x text-white"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="stats-card-siluman">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="stats-number text-info" id="high_count"><?= $summary['high'] ?? 0 ?></p>
                                <p class="stats-label">High (45-60 hari)</p>
                            </div>
                            <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #36b9cc, #258391); 
                                        border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-exclamation-triangle fa-2x text-white"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="stats-card-siluman">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="stats-number text-success revenue-loss" id="revenue_loss">
                                    Rp <?= number_format(($summary['revenue_loss'] ?? 0) / 1000000, 1) ?>jt
                                </p>
                                <p class="stats-label">Potential Loss</p>
                            </div>
                            <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #e74a3b, #c0392b); 
                                        border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-dollar-sign fa-2x text-white"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter Box -->
            <div class="filter-box">
                <div class="row align-items-end">
                    <div class="col-md-3">
                        <label>Threshold (Hari)</label>
                        <select class="form-control" id="threshold_days" onchange="filterData()">
                            <option value="30" selected>30+ Hari (Semua)</option>
                            <option value="45">45+ Hari (High & Critical)</option>
                            <option value="60">60+ Hari (Critical Only)</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>Filter Zona</label>
                        <select class="form-control" id="filter_zona" onchange="filterData()">
                            <option value="">Semua Zona</option>
                            <?php foreach($zona_list as $z): ?>
                            <option value="<?= $z['zona'] ?>"><?= $z['zona'] ?> (<?= $z['count'] ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>Filter Customer</label>
                        <input type="text" class="form-control" id="filter_customer" placeholder="Cari nama customer..." onkeyup="filterData()">
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-warning btn-block" onclick="exportToExcel()">
                            <i class="fas fa-file-excel"></i> Export Excel
                        </button>
                    </div>
                </div>
            </div>

            <!-- Main Table -->
            <div class="premium-card">
                <div class="premium-card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-list"></i> Detail Tabung Siluman</span>
                        <span class="badge badge-danger" id="filtered_count"><?= count($data) ?> Records</span>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="premium-table table table-hover" id="table-siluman">
                            <thead>
                                <tr>
                                    <th>NO</th>
                                    <th>NO. TRANSAKSI</th>
                                    <th>CUSTOMER</th>
                                    <th>ZONA</th>
                                    <th>RACK</th>
                                    <th>TANGGAL KIRIM</th>
                                    <th>HARI HILANG</th>
                                    <th>VOLUME (Sm³)</th>
                                    <th>POTENTIAL LOSS</th>
                                    <th>LEVEL</th>
                                    <th>AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($data)): ?>
                                <tr>
                                    <td colspan="11" class="text-center py-5">
                                        <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                                        <h5>Tidak Ada Tabung Siluman</h5>
                                        <p class="text-muted">Semua rack telah kembali atau masih dalam batas normal</p>
                                    </td>
                                </tr>
                                <?php else: ?>
                                    <?php $no = 1; foreach($data as $d): ?>
                                    <tr data-zona="<?= $d['zona'] ?>" data-customer="<?= strtolower($d['nama_customer']) ?>" data-days="<?= $d['days_missing'] ?>">
                                        <td><?= $no++ ?></td>
                                        <td>
                                            <strong><?= $d['nomor_transaksi'] ?></strong><br>
                                            <small class="text-muted"><?= date('d M Y', strtotime($d['tanggal_kirim'])) ?></small>
                                        </td>
                                        <td>
                                            <strong><?= $d['nama_customer'] ?></strong><br>
                                            <small class="text-muted"><?= $d['alamat'] ?></small>
                                        </td>
                                        <td><span class="badge badge-info"><?= $d['zona'] ?></span></td>
                                        <td>
                                            <strong><?= $d['no_rack'] ?></strong><br>
                                            <small class="text-muted"><?= $d['jenis_rack'] ?></small>
                                        </td>
                                        <td>
                                            <?= date('d M Y', strtotime($d['tanggal_kirim'])) ?><br>
                                            <small class="text-muted"><?= substr($d['jam_kirim'], 0, 5) ?></small>
                                        </td>
                                        <td>
                                            <span class="days-badge"><?= $d['days_missing'] ?> hari</span>
                                        </td>
                                        <td>
                                            <strong><?= number_format($d['volume_sm3_flowmeter'], 2) ?></strong> Sm³
                                        </td>
                                        <td class="revenue-loss">
                                            Rp <?= number_format($d['potential_revenue_loss'], 0) ?>
                                        </td>
                                        <td>
                                            <?php
                                            $level = $d['alert_level'];
                                            $levelClass = strtolower($level);
                                            ?>
                                            <span class="alert-level-badge <?= $levelClass ?>">
                                                <?= $level ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-warning" onclick="createFollowUp(<?= $d['id_transaksi'] ?>)" 
                                                    title="Buat Follow Up">
                                                <i class="fas fa-phone"></i>
                                            </button>
                                            <button class="btn btn-sm btn-info" onclick="viewDetail(<?= $d['id_transaksi'] ?>)" 
                                                    title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Chart Section -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="premium-card">
                        <div class="premium-card-header">
                            <i class="fas fa-chart-pie"></i> Distribusi Level Alert
                        </div>
                        <div class="card-body">
                            <canvas id="levelDistributionChart"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="premium-card">
                        <div class="premium-card-header">
                            <i class="fas fa-chart-bar"></i> Top 5 Customer dengan Rack Hilang Terbanyak
                        </div>
                        <div class="card-body">
                            <canvas id="topCustomerChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>

<script>
// Filter data
function filterData() {
    const threshold = parseInt($('#threshold_days').val());
    const zona = $('#filter_zona').val();
    const customer = $('#filter_customer').val().toLowerCase();

    let visibleCount = 0;

    $('#table-siluman tbody tr').each(function() {
        const row = $(this);
        const days = parseInt(row.data('days')) || 0;
        const rowZona = row.data('zona');
        const rowCustomer = row.data('customer');

        let show = true;

        // Filter by threshold
        if (days < threshold) show = false;

        // Filter by zona
        if (zona && rowZona !== zona) show = false;

        // Filter by customer
        if (customer && rowCustomer.indexOf(customer) === -1) show = false;

        if (show) {
            row.show();
            visibleCount++;
        } else {
            row.hide();
        }
    });

    $('#filtered_count').text(visibleCount + ' Records');
}

// Refresh data
function refreshData() {
    location.reload();
}

// Export to Excel
function exportToExcel() {
    window.location.href = '<?= base_url("monitoring/export_tabung_siluman") ?>';
}

// Create follow up
function createFollowUp(idTransaksi) {
    Swal.fire({
        title: 'Buat Follow Up',
        html: `
            <textarea id="followup_notes" class="swal2-textarea" placeholder="Catatan follow up..."></textarea>
        `,
        showCancelButton: true,
        confirmButtonText: 'Simpan Follow Up',
        confirmButtonColor: '#f6c23e',
        preConfirm: () => {
            return $('#followup_notes').val();
        }
    }).then((result) => {
        if (result.isConfirmed && result.value) {
            // Save follow up via AJAX
            $.ajax({
                url: '<?= base_url("monitoring/save_followup") ?>',
                type: 'POST',
                data: {
                    id_transaksi: idTransaksi,
                    notes: result.value
                },
                success: function(response) {
                    Swal.fire('Tersimpan!', 'Follow up berhasil dicatat.', 'success');
                }
            });
        }
    });
}

// View detail
function viewDetail(idTransaksi) {
    window.location.href = '<?= base_url("transaction/detail/") ?>' + idTransaksi;
}

// Initialize charts
$(document).ready(function() {
    // Level Distribution Chart
    const levelCtx = document.getElementById('levelDistributionChart').getContext('2d');
    new Chart(levelCtx, {
        type: 'doughnut',
        data: {
            labels: ['CRITICAL (>60)', 'HIGH (45-60)', 'MEDIUM (30-45)'],
            datasets: [{
                data: [
                    <?= $summary['critical'] ?? 0 ?>,
                    <?= $summary['high'] ?? 0 ?>,
                    <?= $summary['medium'] ?? 0 ?>
                ],
                backgroundColor: ['#e74a3b', '#f6c23e', '#36b9cc']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Top Customer Chart
    const customerCtx = document.getElementById('topCustomerChart').getContext('2d');
    new Chart(customerCtx, {
        type: 'bar',
        data: {
            labels: <?= json_encode(array_column($top_customers ?? [], 'nama_customer')) ?>,
            datasets: [{
                label: 'Jumlah Rack',
                data: <?= json_encode(array_column($top_customers ?? [], 'count')) ?>,
                backgroundColor: '#f6c23e'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
});
</script>
