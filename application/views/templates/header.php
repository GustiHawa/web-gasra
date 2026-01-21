<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="<?= APP_NAME ?> - Gas Management System">
    <meta name="author" content="<?= COMPANY_NAME ?>">
    <title><?= isset($title) ? $title . ' | ' : '' ?><?= APP_NAME ?></title>
    
    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Bootstrap 4 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap4.min.css">
    <!-- Select2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.5.2/dist/select2-bootstrap4.min.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/custom.css') ?>">
    
    <style>
        :root {
            --primary-color: #4e73df;
            --primary-dark: #224abe;
            --success-color: #1cc88a;
            --info-color: #36b9cc;
            --warning-color: #f6c23e;
            --danger-color: #e74a3b;
            --secondary-color: #858796;
            --light-color: #f8f9fc;
            --dark-color: #5a5c69;
        }
        
        body {
            font-family: 'Source Sans Pro', sans-serif;
            background-color: var(--light-color);
            font-size: 14px;
        }
        
        /* Page Wrapper */
        #wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* Mobile Top Bar - NEW */
        .mobile-topbar {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 60px;
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            z-index: 1001;
            align-items: center;
            padding: 0 1rem;
        }

        .mobile-topbar .hamburger-btn {
            width: 45px;
            height: 45px;
            background: rgba(255,255,255,0.2);
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .mobile-topbar .hamburger-btn:hover {
            background: rgba(255,255,255,0.3);
            transform: scale(1.05);
        }

        .mobile-topbar .mobile-brand {
            flex: 1;
            text-align: center;
            color: white;
            font-weight: 800;
            font-size: 1.3rem;
            letter-spacing: -0.5px;
        }

        .mobile-topbar .mobile-user {
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 0.9rem;
        }

        @media (max-width: 768px) {
            .mobile-topbar {
                display: flex;
            }

            #content-wrapper {
                padding-top: 60px;
            }
        }
        
        /* Premium Sidebar Styling */
        .premium-sidebar {
            width: 280px;
            min-height: 100vh;
            height: 100vh;
            background: #ffffff;
            box-shadow: 2px 0 20px rgba(0, 0, 0, 0.08);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            overflow-y: auto;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
        }

        .premium-sidebar.collapsed {
            width: 80px;
        }

        .premium-sidebar.collapsed .premium-nav-text,
        .premium-sidebar.collapsed .premium-section-label,
        .premium-sidebar.collapsed .premium-brand-text,
        .premium-sidebar.collapsed .premium-badge {
            opacity: 0;
            visibility: hidden;
        }

        .premium-sidebar.collapsed .premium-nav-icon {
            margin-right: 0;
        }

        /* Premium Brand */
        .premium-sidebar-brand {
            padding: 2rem 1.5rem;
            border-bottom: 2px solid #f0f2f5;
            text-decoration: none;
            display: block;
            transition: all 0.3s ease;
        }

        .premium-sidebar-brand:hover {
            background: #f8f9fa;
            text-decoration: none;
        }

        .premium-brand-content {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .premium-brand-icon {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }

        .premium-brand-icon i {
            font-size: 22px;
            color: white;
        }

        .premium-brand-text {
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
        }

        .brand-title {
            font-size: 1.4rem;
            font-weight: 800;
            color: #1a202c;
            line-height: 1;
            letter-spacing: -0.5px;
        }

        .brand-subtitle {
            font-size: 0.75rem;
            color: #2563eb;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 2px;
        }

        /* Premium Section */
        .premium-sidebar-section {
            padding: 2rem 1.5rem 0.75rem;
        }

        .premium-sidebar-section:first-of-type {
            padding-top: 1.5rem;
        }

        .premium-section-label {
            font-size: 0.7rem;
            font-weight: 700;
            color: #a0aec0;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            transition: all 0.3s ease;
        }

        /* Premium Nav Items */
        .premium-sidebar .nav-item {
            margin: 0.25rem 0.75rem;
        }

        .premium-nav-link {
            display: flex;
            align-items: center;
            padding: 0.85rem 1rem;
            color: #4a5568;
            text-decoration: none;
            border-radius: 12px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            font-weight: 600;
            font-size: 0.95rem;
        }

        .premium-nav-link:hover {
            background: #f7fafc;
            color: #2563eb;
            text-decoration: none;
            transform: translateX(4px);
        }

        .premium-sidebar .nav-item.active .premium-nav-link {
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
            color: white;
            box-shadow: 0 4px 16px rgba(37, 99, 235, 0.3);
            transform: translateX(4px);
        }

        .premium-sidebar .nav-item.active .premium-nav-icon {
            color: white;
        }

        .premium-nav-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            margin-right: 1rem;
            flex-shrink: 0;
            transition: all 0.3s ease;
            font-size: 1.1rem;
        }

        .premium-nav-link:hover .premium-nav-icon {
            background: rgba(37, 99, 235, 0.1);
        }

        .premium-sidebar .nav-item.active .premium-nav-icon {
            background: rgba(255, 255, 255, 0.2);
        }

        .premium-nav-text {
            flex: 1;
            transition: all 0.3s ease;
        }

        .premium-badge {
            background: #2563eb;
            color: white;
            font-size: 0.65rem;
            padding: 0.25rem 0.6rem;
            border-radius: 12px;
            font-weight: 700;
            letter-spacing: 0.3px;
            transition: all 0.3s ease;
        }

        .premium-sidebar .nav-item.active .premium-badge {
            background: white;
            color: #2563eb;
        }

        /* Premium Sidebar Footer */
        .premium-sidebar-footer {
            padding: 1.5rem;
            border-top: 2px solid #f0f2f5;
            margin-top: auto;
        }

        /* Premium Divider */
        .premium-divider {
            border: 0;
            border-top: 2px solid #f0f2f5;
            margin: 1rem 1.5rem;
        }

        /* Logout Link Styling */
        .logout-link:hover {
            background: rgba(239, 68, 68, 0.05) !important;
        }

        .logout-link:hover .premium-nav-icon {
            background: rgba(239, 68, 68, 0.15) !important;
        }

        .logout-link:hover .premium-nav-text {
            color: #dc2626 !important;
        }

        .premium-toggle-btn {
            width: 45px;
            height: 45px;
            border: 2px solid #e2e8f0;
            background: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            color: #2563eb;
            font-size: 1rem;
        }

        .premium-toggle-btn:hover {
            background: #2563eb;
            color: white;
            border-color: #2563eb;
            transform: scale(1.05);
        }

        /* Sidebar Overlay for Mobile */
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
            display: none;
            transition: all 0.3s ease;
        }

        .sidebar-overlay.active {
            display: block;
        }

        /* Mobile Responsive for Premium Sidebar */
        @media (max-width: 768px) {
            .premium-sidebar {
                transform: translateX(-100%);
                top: 60px; /* Below mobile topbar */
                height: calc(100vh - 60px);
            }

            .premium-sidebar.mobile-open {
                transform: translateX(0);
            }

            #content-wrapper {
                margin-left: 0;
                width: 100%;
            }

            .premium-sidebar.collapsed ~ #content-wrapper {
                margin-left: 0;
                width: 100%;
            }

            /* Hide desktop toggle button on mobile */
            .premium-sidebar-footer {
                display: none;
            }
        }

        @media (min-width: 769px) {
            .premium-sidebar.collapsed .premium-nav-link {
                justify-content: center;
                padding: 0.85rem 0.5rem;
            }
        }
        
        /* Content Wrapper */
        #content-wrapper {
            margin-left: 280px;
            width: calc(100% - 280px);
            background-color: var(--light-color);
            overflow-x: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            padding-top: 0;
        }

        .premium-sidebar.collapsed ~ #content-wrapper {
            margin-left: 80px;
            width: calc(100% - 80px);
        }

        @media (max-width: 768px) {
            #content-wrapper {
                margin-left: 0 !important;
                width: 100% !important;
            }
        }
        
        #content {
            flex: 1 0 auto;
        }
        
        .container-fluid {
            padding: 1.5rem;
            max-width: 100%;
        }
        
        /* Scroll to top */
        .scroll-to-top {
            position: fixed;
            right: 1.5rem;
            bottom: 1.5rem;
            display: none;
            width: 3rem;
            height: 3rem;
            text-align: center;
            color: #fff;
            background: rgba(90, 92, 105, 0.7);
            line-height: 48px;
            border-radius: 50%;
            z-index: 1000;
            transition: all 0.3s ease;
        }
        
        .scroll-to-top:hover {
            background: var(--primary-color);
            color: #fff;
            transform: scale(1.1);
        }
        
        /* Cards */
        .card {
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            border: none;
            margin-bottom: 1.5rem;
            border-radius: 0.35rem;
        }
        
        .card-header {
            background-color: #f8f9fc;
            border-bottom: 1px solid #e3e6f0;
            padding: 0.75rem 1.25rem;
        }
        
        /* Border colors */
        .border-left-primary {
            border-left: 0.25rem solid var(--primary-color) !important;
        }
        
        .border-left-success {
            border-left: 0.25rem solid var(--success-color) !important;
        }
        
        .border-left-info {
            border-left: 0.25rem solid var(--info-color) !important;
        }
        
        .border-left-warning {
            border-left: 0.25rem solid var(--warning-color) !important;
        }
        
        .border-left-danger {
            border-left: 0.25rem solid var(--danger-color) !important;
        }
        
        /* Sticky footer */
        .sticky-footer {
            padding: 2rem 0;
            flex-shrink: 0;
            background-color: #fff;
            box-shadow: 0 -0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }
        
        /* Buttons */
        .btn {
            border-radius: 0.35rem;
            font-weight: 600;
        }
        
        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }
        
        /* Tables */
        .table {
            font-size: 0.875rem;
        }
        
        .table thead th {
            vertical-align: middle;
            border-bottom: 2px solid #e3e6f0;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
        }
        
        /* Badges */
        .badge {
            font-weight: 600;
            padding: 0.35em 0.65em;
        }
        
        /* Loading Overlay */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.9);
            z-index: 9999;
            display: none;
            justify-content: center;
            align-items: center;
        }
        
        .loading-overlay.show {
            display: flex;
        }
    </style>
</head>
<body id="page-top">

<!-- Loading Overlay -->
<div class="loading-overlay">
    <div class="text-center">
        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
            <span class="sr-only">Loading...</span>
        </div>
        <p class="mt-3">Loading...</p>
    </div>
</div>

<!-- Mobile Top Bar - NEW -->
<div class="mobile-topbar">
    <button class="hamburger-btn" id="mobileMenuToggle">
        <i class="fas fa-bars"></i>
    </button>
    <div class="mobile-brand">Gasra</div>
    <div class="mobile-user">
        <?= strtoupper(substr($this->session->userdata('username'), 0, 2)) ?>
    </div>
</div>

<!-- Page Wrapper -->
<div id="wrapper">

    <?php $this->load->view('templates/sidebar'); ?>
