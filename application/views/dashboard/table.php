<style>
.table-page{background:#f8f9fa;min-height:100vh;padding:2rem}
.table-controls{background:white;border-radius:16px;padding:1.5rem;margin-bottom:1.5rem;box-shadow:0 2px 8px rgba(0,0,0,0.08)}
.controls-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem}
.search-box{position:relative;flex:1;max-width:400px}
.search-box input{width:100%;padding:0.75rem 1rem 0.75rem 3rem;border:2px solid #e2e8f0;border-radius:12px;font-size:0.9rem}
.search-box i{position:absolute;left:1rem;top:50%;transform:translateY(-50%);color:#94a3b8}
.btn-add{background:linear-gradient(135deg,#2563eb,#1e40af);color:white;padding:0.75rem 1.5rem;border-radius:12px;border:none;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:0.5rem}
.btn-add:hover{transform:translateY(-2px);box-shadow:0 8px 20px rgba(37,99,235,0.3)}
.table-card{background:white;border-radius:16px;box-shadow:0 2px 8px rgba(0,0,0,0.08);overflow:hidden}
.table-responsive{overflow-x:auto}
.data-table{width:100%;border-collapse:collapse}
.data-table thead{background:linear-gradient(135deg,#f8fafc,#f1f5f9)}
.data-table th{padding:1rem;text-align:left;font-weight:700;color:#1e293b;font-size:0.85rem;text-transform:uppercase;letter-spacing:0.5px;border-bottom:2px solid #e2e8f0}
.data-table tbody tr{border-bottom:1px solid #f1f5f9;transition:all 0.2s}
.data-table tbody tr:hover{background:#f8fafc}
.data-table td{padding:1rem;color:#475569;font-size:0.9rem}
.status-badge{padding:0.4rem 0.8rem;border-radius:8px;font-size:0.75rem;font-weight:700;text-transform:uppercase}
.status-planned{background:#dbeafe;color:#1e40af}
.status-confirmed{background:#fef3c7;color:#92400e}
.status-completed{background:#d1fae5;color:#047857}
.status-cancelled{background:#fee2e2;color:#991b1b}
.priority-badge{width:32px;height:32px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;font-weight:700;font-size:0.85rem}
.priority-1{background:#fee2e2;color:#dc2626}
.priority-2{background:#fef3c7;color:#f59e0b}
.priority-3{background:#dbeafe;color:#2563eb}
.priority-4{background:#f1f5f9;color:#64748b}
.action-buttons{display:flex;gap:0.5rem}
.btn-action{padding:0.5rem;border-radius:6px;border:none;cursor:pointer;transition:all 0.2s}
.btn-action:hover{transform:translateY(-2px)}
.btn-view{background:#dbeafe;color:#2563eb}
.btn-edit{background:#fef3c7;color:#f59e0b}
.btn-delete{background:#fee2e2;color:#dc2626}
.pagination{display:flex;justify-content:space-between;align-items:center;padding:1.5rem;border-top:2px solid #f1f5f9}
.pagination-info{color:#64748b;font-size:0.9rem}
.pagination-buttons{display:flex;gap:0.5rem}
.page-btn{padding:0.5rem 1rem;border:2px solid #e2e8f0;background:white;border-radius:8px;cursor:pointer;font-weight:600;color:#475569}
.page-btn:hover{border-color:#2563eb;color:#2563eb}
.page-btn.active{background:#2563eb;color:white;border-color:#2563eb}
</style>

<div class="table-page">
    <!-- Page Header -->
    <div class="page-header">
        <h1>
            <i class="fas fa-table"></i>
            Data Management - Delivery Schedule
        </h1>
        <p>View and manage all scheduled deliveries</p>
    </div>

    <!-- Table Controls -->
    <div class="table-controls">
        <div class="controls-header">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="searchInput" placeholder="Search customer, zone, or unit...">
            </div>
            <button class="btn-add" onclick="window.location.href='<?= base_url('pengiriman/create') ?>'">
                <i class="fas fa-plus"></i>
                <span>New Delivery</span>
            </button>
        </div>
    </div>

    <!-- Data Table -->
    <div class="table-card">
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Zone</th>
                        <th>Schedule</th>
                        <th>Units</th>
                        <th>Distance</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Sample data - replace with actual database query
                    $sample_deliveries = array(
                        array(
                            'id' => 1,
                            'customer' => 'PT Sinar Jaya',
                            'zone' => 'Surabaya',
                            'schedule' => date('Y-m-d H:i:s'),
                            'units' => 2,
                            'distance' => 15.5,
                            'priority' => 2,
                            'status' => 'CONFIRMED'
                        ),
                        array(
                            'id' => 2,
                            'customer' => 'CV Maju Bersama',
                            'zone' => 'Surabaya',
                            'schedule' => date('Y-m-d H:i:s', strtotime('+1 day')),
                            'units' => 1,
                            'distance' => 8.3,
                            'priority' => 1,
                            'status' => 'PLANNED'
                        ),
                        array(
                            'id' => 3,
                            'customer' => 'PT Global Energy',
                            'zone' => 'Sidoarjo',
                            'schedule' => date('Y-m-d H:i:s', strtotime('+2 days')),
                            'units' => 3,
                            'distance' => 22.7,
                            'priority' => 3,
                            'status' => 'PLANNED'
                        )
                    );
                    
                    foreach($sample_deliveries as $delivery):
                    ?>
                    <tr>
                        <td><strong>#<?= str_pad($delivery['id'], 4, '0', STR_PAD_LEFT) ?></strong></td>
                        <td>
                            <div style="font-weight:600;color:#1e293b"><?= $delivery['customer'] ?></div>
                            <div style="font-size:0.8rem;color:#94a3b8">CUST-00<?= $delivery['id'] ?></div>
                        </td>
                        <td><?= $delivery['zone'] ?></td>
                        <td>
                            <div><?= date('d M Y', strtotime($delivery['schedule'])) ?></div>
                            <div style="font-size:0.8rem;color:#94a3b8"><?= date('H:i', strtotime($delivery['schedule'])) ?></div>
                        </td>
                        <td><?= $delivery['units'] ?> units</td>
                        <td><?= number_format($delivery['distance'], 1) ?> km</td>
                        <td>
                            <span class="priority-badge priority-<?= $delivery['priority'] ?>">
                                <?= $delivery['priority'] ?>
                            </span>
                        </td>
                        <td>
                            <span class="status-badge status-<?= strtolower($delivery['status']) ?>">
                                <?= $delivery['status'] ?>
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn-action btn-view" title="View">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn-action btn-edit" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn-action btn-delete" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="pagination">
            <div class="pagination-info">
                Showing 1 to 3 of 3 entries
            </div>
            <div class="pagination-buttons">
                <button class="page-btn">Previous</button>
                <button class="page-btn active">1</button>
                <button class="page-btn">2</button>
                <button class="page-btn">3</button>
                <button class="page-btn">Next</button>
            </div>
        </div>
    </div>
</div>

<script>
// Search functionality
document.getElementById('searchInput').addEventListener('keyup', function() {
    var searchValue = this.value.toLowerCase();
    var tableRows = document.querySelectorAll('.data-table tbody tr');
    
    tableRows.forEach(function(row) {
        var text = row.textContent.toLowerCase();
        if(text.indexOf(searchValue) > -1) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});
</script>
