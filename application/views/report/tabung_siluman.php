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
                        <i class="fas fa-exclamation-triangle"></i>
                        <span>Report Tabung Siluman</span>
                    </h1>
                    <div>
                        <button class="btn btn-add" onclick="exportPDF()" style="background: #dc2626; color: white; margin-right: 0.5rem;">
                            <i class="fas fa-file-pdf"></i> Export PDF
                        </button>
                        <button class="btn btn-add" onclick="exportExcel()" style="background: #059669; color: white;">
                            <i class="fas fa-file-excel"></i> Export Excel
                        </button>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row mb-4">
                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="card border-left-danger shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Total Deteksi Siluman</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?= count($siluman_data) ?></div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-exclamation-circle fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="card border-left-warning shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Bulan Ini</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php
                                        $bulan_ini = 0;
                                        foreach($siluman_data as $item) {
                                            if(isset($item['tanggal']) && date('Y-m', strtotime($item['tanggal'])) == date('Y-m')) {
                                                $bulan_ini++;
                                            }
                                        }
                                        echo $bulan_ini;
                                    ?></div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-calendar-alt fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="card border-left-info shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Hari Ini</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php
                                        $hari_ini = 0;
                                        foreach($siluman_data as $item) {
                                            if(isset($item['tanggal']) && date('Y-m-d', strtotime($item['tanggal'])) == date('Y-m-d')) {
                                                $hari_ini++;
                                            }
                                        }
                                        echo $hari_ini;
                                    ?></div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-clock fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Data Table Card -->
            <div class="premium-card mb-4">
                <div class="premium-card-header d-flex justify-content-between align-items-center">
                    <h6>
                        <i class="fas fa-list-alt"></i>
                        Data Tabung Siluman Terdeteksi
                    </h6>
                    <button class="btn btn-sm btn-outline-danger" onclick="location.reload()">
                        <i class="fas fa-sync-alt"></i> Refresh
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Customer</th>
                                    <th>No Unit</th>
                                    <th>Tanggal</th>
                                    <th>Tekanan Kirim</th>
                                    <th>Tekanan Ambil</th>
                                    <th>Selisih Tekanan</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($siluman_data)): ?>
                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <i class="fas fa-check-circle fa-3x text-success mb-3 d-block"></i>
                                            <p class="text-muted mb-0">Tidak ada tabung siluman terdeteksi</p>
                                            <small class="text-muted">Semua transaksi berjalan normal</small>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php $no = 1; foreach ($siluman_data as $item): ?>
                                    <tr class="table-danger">
                                        <td><?= $no++ ?></td>
                                        <td><strong><?= isset($item['customer_name']) ? $item['customer_name'] : '-' ?></strong></td>
                                        <td><span class="badge badge-dark"><?= isset($item['no_unit']) ? $item['no_unit'] : '-' ?></span></td>
                                        <td>
                                            <?= isset($item['tanggal']) ? date('d M Y', strtotime($item['tanggal'])) : '-' ?><br>
                                            <small class="text-muted"><?= isset($item['tanggal']) ? date('H:i', strtotime($item['tanggal'])) : '' ?></small>
                                        </td>
                                        <td><strong><?= isset($item['tekanan_kirim']) ? number_format($item['tekanan_kirim'], 2) : '0.00' ?></strong> <small>bar</small></td>
                                        <td><strong><?= isset($item['tekanan_ambil']) ? number_format($item['tekanan_ambil'], 2) : '0.00' ?></strong> <small>bar</small></td>
                                        <td><span class="badge badge-danger"><i class="fas fa-exclamation-triangle"></i> <?= isset($item['selisih_tekanan']) ? number_format($item['selisih_tekanan'], 2) : '0.00' ?> bar</span></td>
                                        <td><span class="badge badge-danger"><i class="fas fa-times-circle"></i> SILUMAN</span></td>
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
        "order": [[3, "desc"]],
        "pageLength": 25,
        "responsive": true
    });
});

function exportPDF() {
    Swal.fire('Info', 'Export PDF feature coming soon', 'info');
}

function exportExcel() {
    Swal.fire('Info', 'Export Excel feature coming soon', 'info');
}
</script>
