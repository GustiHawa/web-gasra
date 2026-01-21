<!-- Content Wrapper -->
<div id="content-wrapper" class="d-flex flex-column">

    <!-- Main Content -->
    <div id="content">

        <!-- Topbar -->
        <?php $this->load->view('templates/topbar'); ?>
        <!-- End of Topbar -->

        <!-- Begin Page Content -->
        <div class="container-fluid" style="padding-top: 1.5rem;">

            <!-- Premium Page Header -->
            <div class="premium-page-header">
                <div class="d-flex align-items-center justify-content-between">
                    <h1>
                        <i class="fas fa-boxes"></i>
                        <span>Stock Kereta Management</span>
                    </h1>
                    <button class="btn btn-add" onclick="location.reload()">
                        <i class="fas fa-sync-alt"></i> Refresh
                    </button>
                </div>
            </div>

            <!-- Stats Cards Row -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Kereta</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php 
                                        $total = 0;
                                        foreach($stock_data as $item) {
                                            $total += $item['stock_total'];
                                        }
                                        echo $total;
                                    ?></div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-boxes fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-success shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Di Customer</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php 
                                        $di_customer = 0;
                                        foreach($stock_data as $item) {
                                            $di_customer += $item['stock_di_customer'];
                                        }
                                        echo $di_customer;
                                    ?></div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-user-check fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-info shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Di Warehouse</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php 
                                        $di_warehouse = 0;
                                        foreach($stock_data as $item) {
                                            $di_warehouse += $item['stock_di_warehouse'];
                                        }
                                        echo $di_warehouse;
                                    ?></div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-warehouse fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-warning shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Dalam Perjalanan</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php 
                                        $dalam_perjalanan = 0;
                                        foreach($stock_data as $item) {
                                            $dalam_perjalanan += $item['stock_dalam_perjalanan'];
                                        }
                                        echo $dalam_perjalanan;
                                    ?></div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-truck-moving fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Data Table Card -->
            <div class="premium-card mb-4">
                <div class="premium-card-header">
                    <h6>
                        <i class="fas fa-chart-bar"></i>
                        Stock Kereta per Customer
                    </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Customer</th>
                                    <th class="text-center">Total</th>
                                    <th class="text-center">Di Customer</th>
                                    <th class="text-center">Di Warehouse</th>
                                    <th class="text-center">Dalam Perjalanan</th>
                                    <th>Last Update</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($stock_data)): ?>
                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <i class="fas fa-box-open fa-3x text-muted mb-3 d-block"></i>
                                            <p class="text-muted mb-0">Tidak ada data stock kereta</p>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php $no = 1; foreach ($stock_data as $item): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><strong><?= $item['nama_customer'] ?></strong></td>
                                        <td class="text-center"><h5 class="mb-0"><span class="badge badge-primary"><?= $item['stock_total'] ?></span></h5></td>
                                        <td class="text-center"><span class="badge badge-success"><?= $item['stock_di_customer'] ?></span></td>
                                        <td class="text-center"><span class="badge badge-info"><?= $item['stock_di_warehouse'] ?></span></td>
                                        <td class="text-center"><span class="badge badge-warning"><?= $item['stock_dalam_perjalanan'] ?></span></td>
                                        <td><small class="text-muted"><?= $item['updated_date'] ? date('d M Y, H:i', strtotime($item['updated_date'])) : '-' ?></small></td>
                                        <td class="text-center">
                                            <a href="<?= base_url('master/stock-kereta-detail/'.$item['id_customer']) ?>" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i> Detail
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
        <!-- /.container-fluid -->

    </div>
    <!-- End of Main Content -->

</div>
<!-- End of Content Wrapper -->

<script>
$(document).ready(function() {
    $('#dataTable').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.13.4/i18n/id.json"
        },
        "pageLength": 25,
        "responsive": true
    });
});
</script>
