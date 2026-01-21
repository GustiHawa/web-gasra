<style>
/* Dashboard Premium Styles - Consistent with other dashboards */
.premium-page-header {
    background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
    min-height: 160px;
    margin: -1.5rem -1.5rem 0 -1.5rem;
    padding: 2rem 3rem 5rem 3rem;
    position: relative;
    border-radius: 0;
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

.premium-stats-card {
    background: white;
    border-radius: 15px;
    padding: 1.5rem;
    box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
    border: none;
    height: 100%;
}

.premium-stats-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

.stats-number-large {
    font-size: 2.2rem;
    font-weight: 800;
    color: #2c3e50;
    line-height: 1;
    margin-bottom: 0.5rem;
}

.stats-label-small {
    font-size: 0.85rem;
    color: #6c757d;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.premium-icon-circle {
    width: 60px;
    height: 60px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.8rem;
}

.premium-card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
    border: none;
    margin-bottom: 1.5rem;
    overflow: hidden;
}

.premium-card-header {
    background: white;
    border-bottom: 2px solid #f0f0f0;
    padding: 1.25rem 1.5rem;
    font-weight: 700;
    font-size: 1.1rem;
    color: #2c3e50;
}

.premium-card-header i {
    color: #2563eb;
    margin-right: 0.5rem;
}

.premium-card-body {
    padding: 1.5rem;
}

.premium-table {
    margin-bottom: 0;
}

.premium-table thead th {
    background: #f8f9fc;
    color: #2c3e50;
    font-weight: 700;
    text-transform: uppercase;
    font-size: 0.75rem;
    letter-spacing: 0.5px;
    border: none;
    padding: 1rem;
}

.premium-table tbody tr {
    transition: all 0.2s ease;
}

.premium-table tbody tr:hover {
    background: #f8f9fc;
}

.premium-table tbody td {
    padding: 1rem;
    vertical-align: middle;
    border-bottom: 1px solid #f0f0f0;
}

.badge-premium {
    padding: 0.4rem 0.8rem;
    font-weight: 600;
    border-radius: 6px;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

.badge-primary-premium { background: #2563eb; color: white; }
.badge-success-premium { background: #1cc88a; color: white; }
.badge-warning-premium { background: #f6c23e; color: white; }
.badge-danger-premium { background: #e74a3b; color: white; }
.badge-info-premium { background: #36b9cc; color: white; }

.btn-premium {
    background: #2563eb;
    border: none;
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.85rem;
    transition: all 0.3s ease;
}

.btn-premium:hover {
    background: #1e3a8a;
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
    color: white;
}

.zona-info-card {
    background: linear-gradient(135deg, #f8f9fc, #e9ecef);
    border-radius: 12px;
    padding: 1.25rem;
    margin-bottom: 1rem;
    border-left: 4px solid #2563eb;
    transition: all 0.2s ease;
}

.zona-info-card:hover {
    transform: translateX(5px);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.customer-rank-card {
    background: white;
    border: 2px solid #f0f0f0;
    border-radius: 12px;
    padding: 1.25rem;
    margin-bottom: 1rem;
    position: relative;
    transition: all 0.2s ease;
}

.customer-rank-card:hover {
    border-color: #2563eb;
    box-shadow: 0 4px 15px rgba(37, 99, 235, 0.1);
}

.rank-badge {
    position: absolute;
    top: 1rem;
    left: 1rem;
    width: 35px;
    height: 35px;
    background: linear-gradient(135deg, #1e3a8a, #2563eb);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 800;
    font-size: 1rem;
}

.progress-bar-custom {
    background: #e9ecef;
    height: 8px;
    border-radius: 4px;
    overflow: hidden;
    margin-top: 0.5rem;
}

.progress-bar-custom .progress-fill {
    background: linear-gradient(90deg, #1cc88a, #13855c);
    height: 100%;
    transition: width 0.3s ease;
}

.tunggakan-card {
    background: linear-gradient(135deg, rgba(231, 74, 59, 0.05), rgba(231, 74, 59, 0.1));
    border-radius: 12px;
    padding: 1.25rem;
    margin-bottom: 1rem;
    border-left: 4px solid #e74a3b;
}

.no-data-container {
    text-align: center;
    padding: 3rem 1rem;
    color: #6c757d;
}

.no-data-container i {
    font-size: 3rem;
    margin-bottom: 1rem;
    opacity: 0.3;
}

.card-danger-premium .premium-card-header {
    background: linear-gradient(135deg, #e74a3b, #c0392b);
    color: white;
    border-bottom: none;
}

.card-danger-premium .premium-card-header i {
    color: white;
}
</style>

<!-- Content Wrapper -->
<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        <!-- Header dengan background biru -->
        <div class="container-fluid premium-page-header">
            <div class="d-sm-flex align-items-center justify-content-between">
                <div>
                    <h1 class="page-title">
                        <i class="fas fa-tachometer-alt mr-2"></i>Dashboard Rack Cradle System
                    </h1>
                    <p class="subtitle mb-0 mt-2">
                        <i class="far fa-calendar-alt mr-2"></i><?php echo date('l, d F Y'); ?>
                        <span class="ml-3"><i class="far fa-clock mr-2"></i><span id="live-time"><?php echo date('H:i:s'); ?></span></span>
                    </p>
                </div>
            </div>
        </div>

        <div class="container-fluid px-4" style="margin-top: -4.5rem; position: relative; z-index: 10;">
            <!-- Statistics Cards Row 1 -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="premium-stats-card">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="stats-number-large"><?php echo isset($stats['total_pengiriman_hari_ini']) ? $stats['total_pengiriman_hari_ini'] : 0; ?></div>
                                <div class="stats-label-small">Pengiriman Hari Ini</div>
                            </div>
                            <div class="premium-icon-circle" style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);">
                                <i class="fas fa-truck-moving"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="premium-stats-card">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="stats-number-large"><?php echo isset($stats['total_sm3_hari_ini']) ? number_format($stats['total_sm3_hari_ini'], 1) : '0'; ?></div>
                                <div class="stats-label-small">Total Sm³ Hari Ini</div>
                            </div>
                            <div class="premium-icon-circle" style="background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);">
                                <i class="fas fa-fire"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="premium-stats-card">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="stats-number-large"><?php echo isset($stats['zona_aktif']) ? $stats['zona_aktif'] : 0; ?></div>
                                <div class="stats-label-small">Zona Aktif</div>
                            </div>
                            <div class="premium-icon-circle" style="background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%);">
                                <i class="fas fa-map-marked-alt"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="premium-stats-card">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="stats-number-large"><?php echo isset($stats['on_time_rate']) ? number_format($stats['on_time_rate'], 1) : '100'; ?>%</div>
                                <div class="stats-label-small">On-Time Rate</div>
                            </div>
                            <div class="premium-icon-circle" style="background: linear-gradient(135deg, #36b9cc 0%, #258391 100%);">
                                <i class="fas fa-clock"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards Row 2: Rack Status -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="premium-stats-card">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="stats-number-large"><?php echo isset($rack_status['TERSEDIA']) ? $rack_status['TERSEDIA'] : 0; ?></div>
                                <div class="stats-label-small">Rack Tersedia</div>
                            </div>
                            <div class="premium-icon-circle" style="background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);">
                                <i class="fas fa-check-circle"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="premium-stats-card">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="stats-number-large"><?php echo isset($rack_status['FILLING']) ? $rack_status['FILLING'] : 0; ?></div>
                                <div class="stats-label-small">Rack Filling</div>
                            </div>
                            <div class="premium-icon-circle" style="background: linear-gradient(135deg, #36b9cc 0%, #258391 100%);">
                                <i class="fas fa-sync-alt"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="premium-stats-card">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="stats-number-large"><?php echo isset($rack_status['ON_DELIVERY']) ? $rack_status['ON_DELIVERY'] : 0; ?></div>
                                <div class="stats-label-small">Rack On Delivery</div>
                            </div>
                            <div class="premium-icon-circle" style="background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%);">
                                <i class="fas fa-shipping-fast"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="premium-stats-card">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="stats-number-large"><?php echo isset($rack_status['DI_CUSTOMER']) ? $rack_status['DI_CUSTOMER'] : 0; ?></div>
                                <div class="stats-label-small">Rack Di Customer</div>
                            </div>
                            <div class="premium-icon-circle" style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);">
                                <i class="fas fa-building"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content Row -->
            <div class="row mb-4">
                <!-- Pengiriman Hari Ini -->
                <div class="col-lg-8 mb-4">
                    <div class="premium-card">
                        <div class="premium-card-header">
                            <i class="fas fa-truck-loading"></i> Pengiriman Hari Ini
                        </div>
                        <div class="premium-card-body">
                            <?php if (empty($pengiriman_hari_ini)): ?>
                                <div class="no-data-container">
                                    <i class="fas fa-truck-moving"></i>
                                    <h5>Belum Ada Pengiriman</h5>
                                    <p>Tidak ada pengiriman yang dijadwalkan untuk hari ini</p>
                                </div>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="premium-table table">
                                        <thead>
                                            <tr>
                                                <th>NO. TRANSAKSI</th>
                                                <th>CUSTOMER</th>
                                                <th>ZONA</th>
                                                <th>JAM</th>
                                                <th>VOLUME</th>
                                                <th>STATUS</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($pengiriman_hari_ini as $p): ?>
                                            <tr>
                                                <td><strong><?php echo isset($p['no_transaksi']) ? $p['no_transaksi'] : '-'; ?></strong></td>
                                                <td><?php echo isset($p['nama_customer']) ? $p['nama_customer'] : '-'; ?></td>
                                                <td><span class="badge-premium badge-info-premium"><?php echo isset($p['zona']) ? $p['zona'] : 'N/A'; ?></span></td>
                                                <td><strong><?php echo isset($p['jam_kirim']) ? substr($p['jam_kirim'], 0, 5) : '-'; ?></strong></td>
                                                <td><strong><?php echo number_format($p['volume_sm3_final'] ?? $p['sm3'] ?? 0, 2); ?> Sm³</strong></td>
                                                <td>
                                                    <?php 
                                                    $status = isset($p['status_pengiriman']) ? $p['status_pengiriman'] : 'UNKNOWN';
                                                    $badge_class = 'info';
                                                    if ($status == 'DELIVERED') $badge_class = 'success';
                                                    elseif ($status == 'ON_DELIVERY') $badge_class = 'warning';
                                                    elseif ($status == 'SCHEDULED') $badge_class = 'info';
                                                    ?>
                                                    <span class="badge-premium badge-<?php echo $badge_class; ?>-premium"><?php echo $status; ?></span>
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

                <!-- Zona Aktif -->
                <div class="col-lg-4 mb-4">
                    <div class="premium-card">
                        <div class="premium-card-header">
                            <i class="fas fa-globe-asia"></i> Zona Aktif Hari Ini
                        </div>
                        <div class="premium-card-body">
                            <?php if (empty($zona_aktif)): ?>
                                <div class="no-data-container">
                                    <i class="fas fa-map-marked-alt"></i>
                                    <h6>Tidak Ada Zona Aktif</h6>
                                </div>
                            <?php else: ?>
                                <div style="max-height: 500px; overflow-y: auto;">
                                    <?php foreach ($zona_aktif as $z): ?>
                                    <div class="zona-info-card">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h5 style="margin: 0 0 5px 0; color: #2c3e50; font-weight: 700;"><?php echo $z['zona']; ?></h5>
                                                <small style="color: #6c757d;">
                                                    <i class="fas fa-users"></i> <?php echo $z['jumlah_customer']; ?> Customer
                                                </small>
                                            </div>
                                            <div class="text-right">
                                                <h4 style="margin: 0; color: #2563eb; font-weight: 800;"><?php echo number_format($z['total_sm3'], 1); ?></h4>
                                                <small style="color: #6c757d;">Sm³</small>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Second Row -->
            <div class="row mb-4">
                <!-- Top Customers -->
                <div class="col-lg-6 mb-4">
                    <div class="premium-card">
                        <div class="premium-card-header">
                            <i class="fas fa-trophy"></i> Top 5 Customer (Bulan Ini)
                        </div>
                        <div class="premium-card-body">
                            <?php if (empty($top_customers)): ?>
                                <div class="no-data-container">
                                    <i class="fas fa-award"></i>
                                    <h6>Belum Ada Data</h6>
                                    <p>Data customer bulan ini belum tersedia</p>
                                </div>
                            <?php else: ?>
                                <?php $rank = 1; foreach ($top_customers as $c): ?>
                                <div class="customer-rank-card">
                                    <div class="rank-badge"><?php echo $rank++; ?></div>
                                    <div style="margin-left: 50px;">
                                        <h5 style="margin: 0 0 8px 0; color: #2c3e50; font-weight: 700;"><?php echo $c['nama_customer']; ?></h5>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div>
                                                <span class="badge-premium badge-info-premium"><?php echo $c['zona']; ?></span>
                                            </div>
                                            <div class="text-right">
                                                <h4 style="margin: 0; color: #2563eb; font-weight: 800;"><?php echo number_format($c['total_sm3'], 1); ?> Sm³</h4>
                                                <small style="color: #6c757d;">Target: <?php echo number_format($c['target_contract_vol'], 0); ?> Sm³</small>
                                            </div>
                                        </div>
                                        <?php 
                                        $percentage = $c['target_contract_vol'] > 0 ? ($c['total_sm3'] / $c['target_contract_vol'] * 100) : 0;
                                        $percentage = min($percentage, 100);
                                        ?>
                                        <div class="progress-bar-custom">
                                            <div class="progress-fill" style="width: <?php echo $percentage; ?>%;"></div>
                                        </div>
                                        <small style="color: #6c757d;"><?php echo number_format($percentage, 1); ?>% dari target</small>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Customer Tunggakan -->
                <div class="col-lg-6 mb-4">
                    <div class="premium-card card-danger-premium">
                        <div class="premium-card-header">
                            <i class="fas fa-exclamation-triangle"></i> Customer Tunggakan
                        </div>
                        <div class="premium-card-body">
                            <?php if (empty($customer_tunggakan)): ?>
                                <div class="no-data-container">
                                    <i class="fas fa-check-circle" style="color: #1cc88a;"></i>
                                    <h6 style="color: #1cc88a;">Semua Lancar!</h6>
                                    <p>Tidak ada customer dengan tunggakan</p>
                                </div>
                            <?php else: ?>
                                <?php foreach ($customer_tunggakan as $ct): ?>
                                <div class="tunggakan-card">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div style="flex: 1;">
                                            <h5 style="margin: 0 0 8px 0; color: #2c3e50; font-weight: 700;"><?php echo $ct['nama_customer']; ?></h5>
                                            <?php 
                                            $aging = $ct['token_aging'];
                                            $badge_text = $aging == 'TUNGGAK2' ? 'CRITICAL' : 'WARNING';
                                            $badge_class = $aging == 'TUNGGAK2' ? 'danger' : 'warning';
                                            ?>
                                            <span class="badge-premium badge-<?php echo $badge_class; ?>-premium">
                                                <i class="fas fa-exclamation-circle"></i> <?php echo $badge_text; ?>
                                            </span>
                                            <small style="color: #6c757d; margin-left: 10px;">
                                                <?php echo $ct['jumlah_invoice_unpaid']; ?> Invoice
                                            </small>
                                        </div>
                                        <div class="text-right">
                                            <h4 style="margin: 0; color: #e74a3b; font-weight: 800;">Rp <?php echo number_format($ct['total_outstanding'] / 1000000, 1); ?>jt</h4>
                                            <small style="color: #6c757d;">Outstanding</small>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Jadwal Pengiriman Hari Ini -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="premium-card">
                        <div class="premium-card-header">
                            <i class="far fa-calendar-check"></i> Jadwal Pengiriman Hari Ini
                        </div>
                        <div class="premium-card-body">
                            <?php if (empty($jadwal_hari_ini)): ?>
                                <div class="no-data-container">
                                    <i class="far fa-calendar-alt"></i>
                                    <h5>Tidak Ada Jadwal</h5>
                                    <p>Tidak ada jadwal pengiriman untuk hari ini</p>
                                </div>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="premium-table table">
                                        <thead>
                                            <tr>
                                                <th>NO. JADWAL</th>
                                                <th>CUSTOMER</th>
                                                <th>ZONA / KOTA</th>
                                                <th>JAM RENCANA</th>
                                                <th>JARAK</th>
                                                <th>STATUS</th>
                                                <th>AKSI</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($jadwal_hari_ini as $j): ?>
                                            <tr>
                                                <td><strong><?php echo isset($j['no_jadwal']) ? $j['no_jadwal'] : '-'; ?></strong></td>
                                                <td><?php echo isset($j['nama_customer']) ? $j['nama_customer'] : '-'; ?></td>
                                                <td>
                                                    <span class="badge-premium badge-info-premium"><?php echo isset($j['zona']) ? $j['zona'] : ''; ?></span>
                                                    <?php echo isset($j['kota']) ? ' / ' . $j['kota'] : ''; ?>
                                                </td>
                                                <td><strong><?php echo isset($j['jam_rencana']) ? substr($j['jam_rencana'], 0, 5) : '-'; ?></strong></td>
                                                <td><?php echo isset($j['jarak_km']) ? $j['jarak_km'] : 0; ?> km</td>
                                                <td>
                                                    <?php 
                                                    $status = isset($j['status_jadwal']) ? $j['status_jadwal'] : 'SCHEDULED';
                                                    $badge_class = 'info';
                                                    if ($status == 'COMPLETED') $badge_class = 'success';
                                                    elseif ($status == 'IN_PROGRESS') $badge_class = 'warning';
                                                    elseif ($status == 'SCHEDULED') $badge_class = 'info';
                                                    ?>
                                                    <span class="badge-premium badge-<?php echo $badge_class; ?>-premium"><?php echo $status; ?></span>
                                                </td>
                                                <td>
                                                    <?php if ($status == 'SCHEDULED' && isset($j['id_jadwal'])): ?>
                                                    <a href="<?php echo base_url('pengiriman_rack/create?id_jadwal=' . $j['id_jadwal']); ?>" 
                                                       class="btn-premium">
                                                        <i class="fas fa-truck"></i> Buat Pengiriman
                                                    </a>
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
    </div>
</div>

<script>
// Live clock update
setInterval(function() {
    var now = new Date();
    var hours = String(now.getHours()).padStart(2, '0');
    var minutes = String(now.getMinutes()).padStart(2, '0');
    var seconds = String(now.getSeconds()).padStart(2, '0');
    document.getElementById('live-time').textContent = hours + ':' + minutes + ':' + seconds;
}, 1000);
</script>
