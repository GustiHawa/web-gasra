<!-- Premium Sidebar -->
<ul class="navbar-nav premium-sidebar sidebar accordion main-sidebar" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="premium-sidebar-brand" href="<?= base_url('dashboard') ?>">
        <div class="premium-brand-content">
            <div class="premium-brand-icon">
                <i class="fas fa-layer-group"></i>
            </div>
            <div class="premium-brand-text">
                <span class="brand-title">Gasra</span>
                <span class="brand-subtitle">Premium</span>
            </div>
        </div>
    </a>

    <!-- Main Menu -->
    <div class="premium-sidebar-section">
        <span class="premium-section-label">MAIN MENU</span>
    </div>

    <!-- Dashboard (dengan submenu penting) -->
    <li class="nav-item <?= ($this->uri->segment(1) == 'dashboard' || $this->uri->segment(1) == '') ? 'active' : '' ?>">
        <a class="premium-nav-link <?= ($this->uri->segment(1) == 'dashboard' || $this->uri->segment(1) == '') ? '' : 'collapsed' ?>"
           href="#"
           data-toggle="collapse"
           data-target="#collapseDashboard"
           aria-expanded="<?= ($this->uri->segment(1) == 'dashboard' || $this->uri->segment(1) == '') ? 'true' : 'false' ?>"
           aria-controls="collapseDashboard">
            <div class="premium-nav-icon">
                <i class="fas fa-th-large"></i>
            </div>
            <span class="premium-nav-text">Dashboard</span>
            <i class="fas fa-chevron-down premium-chevron-icon"></i>
        </a>
        <div id="collapseDashboard" class="collapse <?= ($this->uri->segment(1) == 'dashboard' || $this->uri->segment(1) == '') ? 'show' : '' ?>"
             aria-labelledby="headingDashboard"
             data-parent="#accordionSidebar">
            <div class="premium-collapse-inner">
                <a class="premium-collapse-item <?= $this->uri->segment(2) == 'predictive' ? 'active' : '' ?>"
                   href="<?= base_url('dashboard/predictive') ?>">
                    <span>Predictive Jadwal</span>
                </a>
                <a class="premium-collapse-item <?= $this->uri->segment(2) == 'early-warning' ? 'active' : '' ?>"
                   href="<?= base_url('dashboard/early-warning') ?>">
                    <span>Early Warning</span>
                </a>
                <a class="premium-collapse-item <?= $this->uri->segment(2) == 'stock-kereta' ? 'active' : '' ?>"
                   href="<?= base_url('dashboard/stock-kereta') ?>">
                    <span>Stock Kereta</span>
                </a>
            </div>
        </div>
    </li>

    <!-- Transaksi -->
    <li class="nav-item <?= $this->uri->segment(1) == 'transaction' ? 'active' : '' ?>">
        <a class="premium-nav-link" href="<?= base_url('transaction') ?>">
            <div class="premium-nav-icon">
                <i class="fas fa-exchange-alt"></i>
            </div>
            <span class="premium-nav-text">Transaksi</span>
        </a>
    </li>

    <!-- Monitoring -->
    <li class="nav-item <?= $this->uri->segment(1) == 'monitoring' ? 'active' : '' ?>">
        <a class="premium-nav-link" href="<?= base_url('monitoring') ?>">
            <div class="premium-nav-icon">
                <i class="fas fa-eye"></i>
            </div>
            <span class="premium-nav-text">Monitoring</span>
        </a>
    </li>

    <!-- Billing -->
    <li class="nav-item <?= $this->uri->segment(1) == 'billing' ? 'active' : '' ?>">
        <a class="premium-nav-link" href="<?= base_url('billing') ?>">
            <div class="premium-nav-icon">
                <i class="fas fa-file-invoice-dollar"></i>
            </div>
            <span class="premium-nav-text">Billing</span>
        </a>
    </li>

    <!-- Alert System -->
    <li class="nav-item <?= $this->uri->segment(1) == 'alert_system' ? 'active' : '' ?>">
        <a class="premium-nav-link" href="<?= base_url('alert_system') ?>">
            <div class="premium-nav-icon">
                <i class="fas fa-bell"></i>
            </div>
            <span class="premium-nav-text">Alert System</span>
        </a>
    </li>

    <!-- Report -->
    <li class="nav-item <?= $this->uri->segment(1) == 'report' ? 'active' : '' ?>">
        <a class="premium-nav-link" href="<?= base_url('report') ?>">
            <div class="premium-nav-icon">
                <i class="fas fa-file-alt"></i>
            </div>
            <span class="premium-nav-text">Reporting</span>
        </a>
    </li>

    <!-- Master Data -->
    <div class="premium-sidebar-section">
        <span class="premium-section-label">MASTER DATA</span>
    </div>
    <li class="nav-item <?= $this->uri->segment(1) == 'master' ? 'active' : '' ?>">
        <a class="premium-nav-link" href="<?= base_url('master') ?>">
            <div class="premium-nav-icon">
                <i class="fas fa-database"></i>
            </div>
            <span class="premium-nav-text">Master Data</span>
        </a>
    </li>

    <!-- Logout -->
    <div style="flex-grow: 1; min-height: 20px;"></div>
    <hr class="premium-divider my-2">
    <li class="nav-item" style="margin-bottom: 1rem;">
        <a class="premium-nav-link logout-link" href="<?= base_url('auth/logout') ?>" onclick="return confirm('Yakin ingin logout?');">
            <div class="premium-nav-icon" style="background: rgba(239, 68, 68, 0.1);">
                <i class="fas fa-sign-out-alt" style="color: #ef4444;"></i>
            </div>
            <span class="premium-nav-text" style="color: #ef4444; font-weight: 600;">Logout</span>
        </a>
    </li>

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="premium-sidebar-footer">
        <button class="premium-toggle-btn" id="sidebarToggle">
            <i class="fas fa-chevron-left"></i>
        </button>
    </div>

</ul>
<!-- End of Premium Sidebar -->
