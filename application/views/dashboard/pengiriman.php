<style>
.cng-dashboard{background:#f8f9fa;padding:2rem}
.dashboard-header{margin-bottom:2rem}
.dashboard-title{display:flex;align-items:center;gap:1rem;margin:0}
.dashboard-title i{font-size:2.5rem;color:#2563eb}
.dashboard-title h1{font-size:2rem;font-weight:700;color:#1e293b;margin:0}
.dashboard-subtitle{color:#64748b;margin-top:0.5rem}
.stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:1.5rem;margin-bottom:2rem}
.stat-card{background:white;border-radius:16px;padding:1.5rem;box-shadow:0 2px 8px rgba(0,0,0,0.08);transition:all 0.3s ease}
.stat-card:hover{transform:translateY(-4px);box-shadow:0 8px 20px rgba(0,0,0,0.12)}
.stat-card-content{display:flex;justify-content:space-between;align-items:center}
.stat-value{font-size:2.5rem;font-weight:800;color:#1e293b;line-height:1}
.stat-label{color:#64748b;font-size:0.9rem;margin-top:0.5rem;font-weight:500}
.stat-icon{width:60px;height:60px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:1.8rem}
.stat-icon.blue{background:linear-gradient(135deg,#dbeafe,#bfdbfe);color:#2563eb}
.stat-icon.green{background:linear-gradient(135deg,#d1fae5,#a7f3d0);color:#059669}
.stat-icon.yellow{background:linear-gradient(135deg,#fef3c7,#fde68a);color:#d97706}
.stat-icon.teal{background:linear-gradient(135deg,#ccfbf1,#99f6e4);color:#0d9488}
.filters-section{background:white;border-radius:16px;padding:1.5rem;box-shadow:0 2px 8px rgba(0,0,0,0.08);margin-bottom:2rem}
.filters-header{display:flex;align-items:center;gap:0.5rem;margin-bottom:1rem;font-weight:700;color:#1e293b}
.filters-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1rem;align-items:end}
.filter-group label{display:flex;align-items:center;gap:0.5rem;font-size:0.85rem;font-weight:600;color:#475569;margin-bottom:0.5rem}
.filter-group select{width:100%;padding:0.6rem 1rem;border:2px solid #e2e8f0;border-radius:10px;font-size:0.9rem;transition:all 0.2s}
.filter-group select:focus{border-color:#2563eb;outline:none;box-shadow:0 0 0 3px rgba(37,99,235,0.1)}
.btn-reset{background:white;border:2px solid #e2e8f0;color:#64748b;padding:0.6rem 1.5rem;border-radius:10px;font-weight:600;cursor:pointer;transition:all 0.2s}
.btn-reset:hover{border-color:#2563eb;color:#2563eb;background:#f1f5f9}
.deliveries-section{background:white;border-radius:16px;padding:1.5rem;box-shadow:0 2px 8px rgba(0,0,0,0.08)}
.section-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem;padding-bottom:1rem;border-bottom:2px solid #f1f5f9}
.section-title{font-size:1.3rem;font-weight:700;color:#1e293b;margin:0}
.section-meta{display:flex;align-items:center;gap:1.5rem;font-size:0.9rem}
.section-meta span{display:flex;align-items:center;gap:0.4rem;color:#64748b}
.delivery-card{background:#f8fafc;border-radius:12px;padding:1.25rem;margin-bottom:1rem;transition:all 0.2s;cursor:pointer;border:2px solid transparent}
.delivery-card:hover{background:white;border-color:#2563eb;transform:translateX(4px)}
.delivery-header{display:flex;justify-content:space-between;align-items:start;margin-bottom:1rem}
.delivery-customer{font-size:1.1rem;font-weight:700;color:#1e293b;margin:0 0 0.3rem 0}
.delivery-address{color:#64748b;font-size:0.85rem}
.delivery-badge{padding:0.35rem 0.9rem;border-radius:8px;font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:0.5px}
.badge-morning{background:#fef3c7;color:#92400e}
.badge-afternoon{background:#dbeafe;color:#1e40af}
.badge-evening{background:#e0e7ff;color:#4338ca}
.delivery-details{display:grid;grid-template-columns:repeat(auto-fit,minmax(120px,1fr));gap:1rem}
.detail-item{display:flex;align-items:center;gap:0.5rem;font-size:0.85rem;color:#64748b}
.detail-item i{color:#2563eb}
.detail-value{font-weight:600;color:#1e293b}
.empty-state{text-align:center;padding:3rem;color:#94a3b8}
.empty-state i{font-size:3rem;margin-bottom:1rem;opacity:0.5}
@media(max-width:768px){
.stats-grid{grid-template-columns:1fr}
.filters-grid{grid-template-columns:1fr}
.delivery-details{grid-template-columns:1fr}
}
</style>

<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        <div class="container-fluid cng-dashboard">
    <!-- Dashboard Header -->
    <div class="dashboard-header">
        <div class="dashboard-title">
            <i class="fas fa-truck-loading"></i>
            <div>
                <h1>CNG Distribution Dashboard</h1>
                <p class="dashboard-subtitle">Monitor and manage delivery schedules in real-time</p>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-card-content">
                <div>
                    <div class="stat-value"><?= number_format($stats['transaksi_hari_ini']) ?></div>
                    <div class="stat-label">Total Deliveries</div>
                </div>
                <div class="stat-icon blue">
                    <i class="fas fa-truck"></i>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-card-content">
                <div>
                    <div class="stat-value"><?= $active_zones ?></div>
                    <div class="stat-label">Active Zones</div>
                </div>
                <div class="stat-icon green">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-card-content">
                <div>
                    <div class="stat-value"><?= $ontime_rate ?>%</div>
                    <div class="stat-label">On-time Rate</div>
                </div>
                <div class="stat-icon yellow">
                    <i class="fas fa-clock"></i>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-card-content">
                <div>
                    <div class="stat-value"><?= number_format($scheduled_today) ?></div>
                    <div class="stat-label">Scheduled Today</div>
                </div>
                <div class="stat-icon teal">
                    <i class="fas fa-calendar-check"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="filters-section">
        <div class="filters-header">
            <i class="fas fa-filter"></i>
            <span>Filters</span>
        </div>
        
        <form method="GET" action="<?= base_url('dashboard') ?>" id="filterForm">
            <div class="filters-grid">
                <div class="filter-group">
                    <label>
                        <i class="fas fa-map"></i>
                        <span>Zone</span>
                    </label>
                    <select name="zone" class="form-control">
                        <option value="all" <?= $current_filters['zone'] == 'all' ? 'selected' : '' ?>>All Zones</option>
                        <?php foreach($zones as $zone): ?>
                            <option value="<?= $zone ?>" <?= $current_filters['zone'] == $zone ? 'selected' : '' ?>>
                                <?= $zone ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="filter-group">
                    <label>
                        <i class="fas fa-truck"></i>
                        <span>Vehicle Type</span>
                    </label>
                    <select name="vehicle_type" class="form-control">
                        <option value="all" <?= $current_filters['vehicle_type'] == 'all' ? 'selected' : '' ?>>All Types</option>
                        <option value="Type A" <?= $current_filters['vehicle_type'] == 'Type A' ? 'selected' : '' ?>>Type A</option>
                        <option value="Type B" <?= $current_filters['vehicle_type'] == 'Type B' ? 'selected' : '' ?>>Type B</option>
                        <option value="Type C" <?= $current_filters['vehicle_type'] == 'Type C' ? 'selected' : '' ?>>Type C</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label>
                        <i class="fas fa-clock"></i>
                        <span>Time Period</span>
                    </label>
                    <select name="time_period" class="form-control">
                        <option value="all" <?= $current_filters['time_period'] == 'all' ? 'selected' : '' ?>>All Times</option>
                        <option value="MORNING" <?= $current_filters['time_period'] == 'MORNING' ? 'selected' : '' ?>>Morning</option>
                        <option value="AFTERNOON" <?= $current_filters['time_period'] == 'AFTERNOON' ? 'selected' : '' ?>>Afternoon</option>
                        <option value="EVENING" <?= $current_filters['time_period'] == 'EVENING' ? 'selected' : '' ?>>Evening</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label>
                        <i class="fas fa-list"></i>
                        <span>Rows per page</span>
                    </label>
                    <select class="form-control">
                        <option>10</option>
                        <option>25</option>
                        <option>50</option>
                        <option>100</option>
                    </select>
                </div>

                <div class="filter-group">
                    <button type="button" class="btn-reset" onclick="window.location.href='<?= base_url('dashboard') ?>'">
                        <i class="fas fa-redo"></i>
                        Reset
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Deliveries List -->
    <div class="deliveries-section">
        <div class="section-header">
            <h2 class="section-title">Today's Deliveries</h2>
            <div class="section-meta">
                <span><i class="fas fa-map-marker-alt"></i> <?= $current_filters['zone'] == 'all' ? 'All Zones' : $current_filters['zone'] ?></span>
                <span><i class="fas fa-clock"></i> <?= date('H:i') ?></span>
                <span><i class="fas fa-box"></i> <?= count($deliveries) ?> deliveries</span>
            </div>
        </div>

        <?php if(!empty($deliveries)): ?>
            <?php foreach($deliveries as $delivery): ?>
                <div class="delivery-card">
                    <div class="delivery-header">
                        <div>
                            <h3 class="delivery-customer"><?= $delivery['nama_customer'] ?></h3>
                            <p class="delivery-address"><?= $delivery['kode_customer'] ?></p>
                        </div>
                        <span class="delivery-badge badge-<?= strtolower($delivery['period']) ?>">
                            <?= $delivery['period'] ?>
                        </span>
                    </div>

                    <div class="delivery-details">
                        <div class="detail-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span class="detail-value"><?= $delivery['zone'] ?></span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-clock"></i>
                            <span class="detail-value"><?= date('H:i', strtotime($delivery['jam_rencana'])) ?></span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-truck"></i>
                            <span class="detail-value"><?= $delivery['vehicle_type'] ?></span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-box"></i>
                            <span class="detail-value"><?= $delivery['jumlah_unit_dibutuhkan'] ?> deliveries</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-route"></i>
                            <span class="detail-value"><?= number_format($delivery['jarak_km'], 1) ?> km</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-tag"></i>
                            <span class="detail-value"><?= $delivery['no_unit'] ?: 'Pending' ?></span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <p>No deliveries scheduled for today with current filters</p>
            </div>
        <?php endif; ?>
    </div>
        </div>
    </div>
</div>

<script>
// Auto-submit filter form on change
document.querySelectorAll('#filterForm select').forEach(select => {
    select.addEventListener('change', function() {
        document.getElementById('filterForm').submit();
    });
});
</script>
