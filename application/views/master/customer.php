<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        <div class="container-fluid" style="padding-top: 1.5rem;">
            <!-- Premium Page Header -->
            <div class="premium-page-header">
                <div class="d-flex align-items-center justify-content-between">
                    <h1>
                        <i class="fas fa-users"></i>
                        <span><?= $title ?></span>
                    </h1>
                    <button type="button" class="btn btn-add" data-toggle="modal" data-target="#addCustomerModal">
                        <i class="fas fa-plus-circle"></i> Add New Customer
                    </button>
                </div>
            </div>

            <!-- Flash Message -->
            <?= get_message() ?>

            <!-- Customer Table Card -->
    <div class="premium-card mb-4">
        <div class="premium-card-header">
            <h6>
                <i class="fas fa-list"></i>
                Customer List
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th width="3%">No</th>
                            <th width="8%">Code</th>
                            <th>Customer Name</th>
                            <th>City</th>
                            <th width="8%">Distance</th>
                            <th width="10%">Price/SM3</th>
                            <th width="8%">Target</th>
                            <th width="8%">Status</th>
                            <th width="10%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($customers)): ?>
                            <?php $no = 1; foreach ($customers as $row): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><strong><?= isset($row['kode_customer']) ? $row['kode_customer'] : 'CUST-'.str_pad($row['id_customer'], 3, '0', STR_PAD_LEFT) ?></strong></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="user-avatar me-2" style="width: 35px; height: 35px; background: #2563eb; color: white; display: inline-flex; align-items: center; justify-content: center; border-radius: 50%; font-weight: bold; margin-right: 10px;">
                                                <?= strtoupper(substr($row['nama_customer'], 0, 2)) ?>
                                            </div>
                                            <div>
                                                <strong><?= $row['nama_customer'] ?></strong>
                                                <?php if (isset($row['alamat']) && !empty($row['alamat'])): ?>
                                                    <br><small class="text-muted"><?= $row['alamat'] ?></small>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if (isset($row['kota']) && !empty($row['kota'])): ?>
                                            <span class="badge badge-info"><?= $row['kota'] ?></span>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if (isset($row['jarak_km']) && $row['jarak_km'] > 0): ?>
                                            <strong><?= number_format($row['jarak_km'], 1) ?></strong> km
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-right">
                                        <strong class="text-success"><?= format_rupiah($row['harga_per_sm3']) ?></strong>
                                    </td>
                                    <td class="text-center">
                                        <?php if (isset($row['target_kirim_bulanan']) && $row['target_kirim_bulanan'] > 0): ?>
                                            <strong><?= $row['target_kirim_bulanan'] ?></strong>/bln
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (isset($row['is_active']) && $row['is_active']): ?>
                                            <span class="badge badge-success">Active</span>
                                        <?php else: ?>
                                            <span class="badge badge-secondary">Inactive</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-warning btn-edit-customer" 
                                                data-id="<?= $row['id_customer'] ?>"
                                                data-kode="<?= isset($row['kode_customer']) ? htmlspecialchars($row['kode_customer']) : '' ?>"
                                                data-nama="<?= htmlspecialchars($row['nama_customer']) ?>"
                                                data-alamat="<?= isset($row['alamat']) ? htmlspecialchars($row['alamat']) : '' ?>"
                                                data-kota="<?= isset($row['kota']) ? htmlspecialchars($row['kota']) : '' ?>"
                                                data-jarak="<?= isset($row['jarak_km']) ? $row['jarak_km'] : 0 ?>"
                                                data-harga="<?= $row['harga_per_sm3'] ?>"
                                                data-biaya-km="<?= isset($row['biaya_kirim_per_km']) ? $row['biaya_kirim_per_km'] : 6000 ?>"
                                                data-target="<?= isset($row['target_kirim_bulanan']) ? $row['target_kirim_bulanan'] : 0 ?>"
                                                data-active="<?= isset($row['is_active']) ? $row['is_active'] : 1 ?>">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <!-- Delete button hidden as per request -->
                                        <!-- <button class="btn btn-sm btn-danger btn-delete-customer" 
                                                data-id="<?= $row['id_customer'] ?>"
                                                data-nama="<?= htmlspecialchars($row['nama_customer']) ?>">
                                            <i class="fas fa-trash"></i>
                                        </button> -->
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-center py-4">
                                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">No customers found</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <?php if (!empty($customers)): ?>
    <div class="row">
        <div class="col-md-4">
            <div class="stats-card mb-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #64748b; letter-spacing: 0.5px;">
                            Total Customers
                        </div>
                        <div class="h4 mb-0 font-weight-bold" style="color: #1e293b;">
                            <?= count($customers) ?>
                        </div>
                    </div>
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); border-radius: 15px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-users" style="font-size: 1.8rem; color: #2563eb;"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stats-card success mb-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #64748b; letter-spacing: 0.5px;">
                            Active Customers
                        </div>
                        <div class="h4 mb-0 font-weight-bold" style="color: #1e293b;">
                            <?= count(array_filter($customers, function($c) { return isset($c['is_active']) && $c['is_active']; })) ?>
                        </div>
                    </div>
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); border-radius: 15px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-user-check" style="font-size: 1.8rem; color: #16a34a;"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stats-card mb-4" style="border-left-color: #0ea5e9;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #64748b; letter-spacing: 0.5px;">
                            Avg Price/SM3
                        </div>
                        <div class="h4 mb-0 font-weight-bold" style="color: #1e293b;">
                            <?php 
                                $total_price = array_sum(array_column($customers, 'harga_per_sm3'));
                                echo format_rupiah($total_price / count($customers));
                            ?>
                        </div>
                    </div>
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%); border-radius: 15px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-dollar-sign" style="font-size: 1.8rem; color: #0ea5e9;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
        </div>
    </div>
</div>

<!-- Add Customer Modal -->
<div class="modal fade premium-modal" id="addCustomerModal" tabindex="-1" role="dialog" aria-labelledby="addCustomerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addCustomerModalLabel">
                    <i class="fas fa-user-plus"></i> Add New Customer
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('master/customer_store') ?>" method="post" id="addCustomerForm">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label" for="nama_customer">
                            Customer Name <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="nama_customer" name="nama_customer" 
                               placeholder="Enter customer name" required>
                        <small class="form-text text-muted">
                            <i class="fas fa-info-circle"></i> Full name of the customer or company
                        </small>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label class="form-label" for="alamat">
                                    Address
                                </label>
                                <input type="text" class="form-control" id="alamat" name="alamat" 
                                       placeholder="Enter address">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label" for="kota">
                                    City <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control" id="kota" name="kota" 
                                       placeholder="City" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label" for="jarak_km">
                                    Distance (KM) <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="number" class="form-control" id="jarak_km" name="jarak_km" 
                                           step="0.1" placeholder="0.0" required>
                                    <div class="input-group-append">
                                        <span class="input-group-text">km</span>
                                    </div>
                                </div>
                                <small class="form-text text-muted">Distance from warehouse</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label" for="target_kirim_bulanan">
                                    Monthly Target
                                </label>
                                <div class="input-group">
                                    <input type="number" class="form-control" id="target_kirim_bulanan" name="target_kirim_bulanan" 
                                           placeholder="0">
                                    <div class="input-group-append">
                                        <span class="input-group-text">units</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label" for="harga_per_sm3">
                                    Price per SM3 <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Rp</span>
                                    </div>
                                    <input type="number" class="form-control" id="harga_per_sm3" name="harga_per_sm3" 
                                           step="0.01" placeholder="0.00" required>
                                </div>
                                <small class="form-text text-muted">Price per SM3</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label" for="biaya_kirim_per_km">
                                    Delivery Cost/KM
                                </label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Rp</span>
                                    </div>
                                    <input type="number" class="form-control" id="biaya_kirim_per_km" name="biaya_kirim_per_km" 
                                           value="6000" placeholder="6000">
                                </div>
                                <small class="form-text text-muted">Default: Rp 6,000</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="is_active">Status</label>
                        <select class="form-control" id="is_active" name="is_active">
                            <option value="1" selected>Active</option>
                            <option value="0">Inactive</option>
                        </select>
                        <small class="form-text text-muted">
                            <i class="fas fa-info-circle"></i> Set customer status
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-premium btn-premium-secondary" data-dismiss="modal">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-premium btn-premium-primary">
                        <i class="fas fa-save"></i> Save Customer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Customer Modal -->
<div class="modal fade premium-modal" id="editCustomerModal" tabindex="-1" role="dialog" aria-labelledby="editCustomerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editCustomerModalLabel">
                    <i class="fas fa-edit"></i> Edit Customer
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('master/customer_update') ?>" method="post" id="editCustomerForm">
                <input type="hidden" name="id_customer" id="edit_id_customer">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label" for="edit_nama_customer">
                            Customer Name <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="edit_nama_customer" name="nama_customer" 
                               placeholder="Enter customer name" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label class="form-label" for="edit_alamat">Address</label>
                                <input type="text" class="form-control" id="edit_alamat" name="alamat" 
                                       placeholder="Enter address">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label" for="edit_kota">City <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="edit_kota" name="kota" 
                                       placeholder="City" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label" for="edit_jarak_km">Distance (KM) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" class="form-control" id="edit_jarak_km" name="jarak_km" 
                                           step="0.1" placeholder="0.0" required>
                                    <div class="input-group-append">
                                        <span class="input-group-text">km</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label" for="edit_target_kirim_bulanan">Monthly Target</label>
                                <div class="input-group">
                                    <input type="number" class="form-control" id="edit_target_kirim_bulanan" name="target_kirim_bulanan" 
                                           placeholder="0">
                                    <div class="input-group-append">
                                        <span class="input-group-text">units</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label" for="edit_harga_per_sm3">Price per SM3 <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Rp</span>
                                    </div>
                                    <input type="number" class="form-control" id="edit_harga_per_sm3" name="harga_per_sm3" 
                                           step="0.01" placeholder="0.00" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label" for="edit_biaya_kirim_per_km">Delivery Cost/KM</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Rp</span>
                                    </div>
                                    <input type="number" class="form-control" id="edit_biaya_kirim_per_km" name="biaya_kirim_per_km" 
                                           placeholder="6000">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="edit_is_active">Status</label>
                        <select class="form-control" id="edit_is_active" name="is_active">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-premium btn-premium-secondary" data-dismiss="modal">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-premium btn-premium-warning">
                        <i class="fas fa-save"></i> Update Customer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
