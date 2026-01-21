<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        <div class="container-fluid" style="padding-top: 1.5rem;">
            <!-- Premium Page Header -->
            <div class="premium-page-header">
                <div class="d-flex align-items-center justify-content-between">
                    <h1>
                        <i class="fas fa-truck"></i>
                        <span><?= $title ?></span>
                    </h1>
                    <button type="button" class="btn btn-add" data-toggle="modal" data-target="#addRcUnitModal">
                        <i class="fas fa-plus-circle"></i> Add New RC/Unit
                    </button>
                </div>
            </div>

            <!-- Flash Message -->
            <?= get_message() ?>

            <!-- RC Unit Table Card -->
    <div class="premium-card mb-4">
        <div class="premium-card-header">
            <h6>
                <i class="fas fa-list"></i>
                RC/Unit List
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th>Unit ID</th>
                            <th>Unit Number</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Created Date</th>
                            <th width="10%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($rc_units)): ?>
                            <?php $no = 1; foreach ($rc_units as $row): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><strong>#<?= $row['id_rc'] ?></strong></td>
                                    <td>
                                        <span class="badge badge-info" style="font-size: 14px; padding: 8px 12px;">
                                            <?= $row['no_unit'] ?>
                                        </span>
                                    </td>
                                    <td><?= !empty($row['deskripsi']) ? $row['deskripsi'] : '-' ?></td>
                                    <td>
                                        <?php if (isset($row['is_active']) && $row['is_active']): ?>
                                            <span class="badge badge-success">Active</span>
                                        <?php else: ?>
                                            <span class="badge badge-secondary">Inactive</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (isset($row['created_date']) && !empty($row['created_date'])): ?>
                                            <?= date('d M Y', strtotime($row['created_date'])) ?>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-warning btn-edit-rcunit" 
                                                data-id="<?= $row['id_rc'] ?>"
                                                data-unit="<?= htmlspecialchars($row['no_unit']) ?>"
                                                data-desc="<?= htmlspecialchars($row['deskripsi']) ?>"
                                                data-active="<?= isset($row['is_active']) ? $row['is_active'] : 1 ?>">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <!-- Delete button hidden as per request -->
                                        <!-- <button class="btn btn-sm btn-danger btn-delete-rcunit" 
                                                data-id="<?= $row['id_rc'] ?>"
                                                data-unit="<?= htmlspecialchars($row['no_unit']) ?>">
                                            <i class="fas fa-trash"></i>
                                        </button> -->
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">No RC/Units found</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <?php if (!empty($rc_units)): ?>
    <div class="row">
        <div class="col-md-6">
            <div class="stats-card mb-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #64748b; letter-spacing: 0.5px;">
                            Total Units
                        </div>
                        <div class="h4 mb-0 font-weight-bold" style="color: #1e293b;">
                            <?= count($rc_units) ?>
                        </div>
                    </div>
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); border-radius: 15px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-truck" style="font-size: 1.8rem; color: #2563eb;"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="stats-card success mb-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #64748b; letter-spacing: 0.5px;">
                            Active Units
                        </div>
                        <div class="h4 mb-0 font-weight-bold" style="color: #1e293b;">
                            <?= count(array_filter($rc_units, function($u) { return isset($u['is_active']) && $u['is_active']; })) ?>
                        </div>
                    </div>
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); border-radius: 15px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-check-circle" style="font-size: 1.8rem; color: #16a34a;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
        </div>
    </div>
</div>

<!-- Add RC/Unit Modal -->
<div class="modal fade premium-modal" id="addRcUnitModal" tabindex="-1" role="dialog" aria-labelledby="addRcUnitModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addRcUnitModalLabel">
                    <i class="fas fa-truck"></i> Add New RC/Unit
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('master/rc_unit_store') ?>" method="post" id="addRcUnitForm">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label" for="no_unit">
                            Unit Number <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="no_unit" name="no_unit" 
                               placeholder="e.g. RC-001" required>
                        <small class="form-text text-muted">
                            <i class="fas fa-info-circle"></i> Unique identifier for the RC/Unit
                        </small>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="deskripsi">Description</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" 
                                  placeholder="Optional unit description or notes"></textarea>
                        <small class="form-text text-muted">
                            <i class="fas fa-info-circle"></i> Additional information about this unit
                        </small>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="is_active">Status</label>
                        <select class="form-control" id="is_active" name="is_active">
                            <option value="1" selected>Active</option>
                            <option value="0">Inactive</option>
                        </select>
                        <small class="form-text text-muted">
                            <i class="fas fa-info-circle"></i> Set unit status
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-premium btn-premium-secondary" data-dismiss="modal">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-premium btn-premium-primary">
                        <i class="fas fa-save"></i> Save RC/Unit
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit RC/Unit Modal -->
<div class="modal fade premium-modal" id="editRcUnitModal" tabindex="-1" role="dialog" aria-labelledby="editRcUnitModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editRcUnitModalLabel">
                    <i class="fas fa-edit"></i> Edit RC/Unit
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('master/rc_unit_update') ?>" method="post" id="editRcUnitForm">
                <input type="hidden" name="id_rc" id="edit_id_rc">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label" for="edit_no_unit">
                            Unit Number <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="edit_no_unit" name="no_unit" 
                               placeholder="e.g. RC-001" required>
                        <small class="form-text text-muted">
                            <i class="fas fa-info-circle"></i> Unique identifier for the RC/Unit
                        </small>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="edit_deskripsi">Description</label>
                        <textarea class="form-control" id="edit_deskripsi" name="deskripsi" rows="3" 
                                  placeholder="Optional unit description or notes"></textarea>
                        <small class="form-text text-muted">
                            <i class="fas fa-info-circle"></i> Additional information about this unit
                        </small>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="edit_is_active_rc">Status</label>
                        <select class="form-control" id="edit_is_active_rc" name="is_active">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                        <small class="form-text text-muted">
                            <i class="fas fa-info-circle"></i> Set unit status
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-premium btn-premium-secondary" data-dismiss="modal">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-premium btn-premium-warning">
                        <i class="fas fa-save"></i> Update RC/Unit
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>