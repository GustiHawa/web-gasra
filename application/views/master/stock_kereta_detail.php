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
                        <span>Stock Kereta Detail - <?= $customer['nama_customer'] ?></span>
                    </h1>
                    <a href="<?= base_url('master/stock-kereta') ?>" class="btn btn-add" style="background: #6c757d;">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>

            <!-- Customer Info Card -->
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="premium-card">
                        <div class="premium-card-header">
                            <h6><i class="fas fa-user"></i> Informasi Customer</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <strong>Kode Customer:</strong><br>
                                    <span class="badge badge-primary"><?= $customer['kode_customer'] ?></span>
                                </div>
                                <div class="col-md-3">
                                    <strong>Kota:</strong><br>
                                    <?= $customer['kota'] ?>
                                </div>
                                <div class="col-md-3">
                                    <strong>Jarak:</strong><br>
                                    <?= number_format($customer['jarak_km'], 2) ?> KM
                                </div>
                                <div class="col-md-3">
                                    <strong>Harga per SM3:</strong><br>
                                    Rp <?= number_format($customer['harga_per_sm3'], 0, ',', '.') ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Kereta</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?= count($stock_detail) ?></div>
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
                                        foreach($stock_detail as $item) {
                                            if($item['status'] == 'DI_CUSTOMER') $di_customer++;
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
                                        foreach($stock_detail as $item) {
                                            if($item['status'] == 'DI_WAREHOUSE') $di_warehouse++;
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
                                        foreach($stock_detail as $item) {
                                            if($item['status'] == 'DALAM_PERJALANAN') $dalam_perjalanan++;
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

            <!-- Detail Table -->
            <div class="premium-card mb-4">
                <div class="premium-card-header">
                    <h6>
                        <i class="fas fa-list"></i>
                        Daftar Kereta di Customer: <?= $customer['nama_customer'] ?>
                    </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>No. Unit</th>
                                    <th>Status</th>
                                    <th>Tanggal Penempatan</th>
                                    <th>Tekanan Terakhir</th>
                                    <th>Tanggal Cek</th>
                                    <th>Estimasi Habis</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($stock_detail)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            <i class="fas fa-box-open fa-3x text-muted mb-3 d-block"></i>
                                            <p class="text-muted mb-0">Tidak ada kereta di customer ini</p>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php $no = 1; foreach ($stock_detail as $item): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><strong><?= $item['no_unit'] ?></strong></td>
                                        <td>
                                            <?php
                                            $badge_class = 'secondary';
                                            switch($item['status']) {
                                                case 'DI_CUSTOMER': $badge_class = 'success'; break;
                                                case 'DI_WAREHOUSE': $badge_class = 'info'; break;
                                                case 'DALAM_PERJALANAN': $badge_class = 'warning'; break;
                                            }
                                            ?>
                                            <span class="badge badge-<?= $badge_class ?>">
                                                <?= str_replace('_', ' ', $item['status']) ?>
                                            </span>
                                        </td>
                                        <td><?= $item['tanggal_penempatan'] ? date('d M Y', strtotime($item['tanggal_penempatan'])) : '-' ?></td>
                                        <td>
                                            <?php if($item['tekanan_terakhir']): ?>
                                                <span class="badge badge-primary"><?= number_format($item['tekanan_terakhir'], 2) ?> bar</span>
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                        <td><?= $item['tanggal_cek_terakhir'] ? date('d M Y, H:i', strtotime($item['tanggal_cek_terakhir'])) : '-' ?></td>
                                        <td><?= $item['estimasi_habis'] ? date('d M Y', strtotime($item['estimasi_habis'])) : '-' ?></td>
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
        "responsive": true,
        "order": [[0, "asc"]]
    });
});
</script>
