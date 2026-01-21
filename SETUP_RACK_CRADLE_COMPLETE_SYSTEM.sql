-- ========================================
-- RACK CRADLE COMPLETE SYSTEM SETUP
-- Database: UJI_DB
-- Created: 2026-01-21
-- ========================================

USE [UJI_DB]
GO

-- ========================================
-- SECTION 1: ALTER EXISTING TABLES
-- ========================================

-- 1.1 Update master_customer
IF NOT EXISTS (SELECT * FROM sys.columns WHERE object_id = OBJECT_ID(N'master_customer') AND name = 'min_contract_vol')
BEGIN
    ALTER TABLE master_customer ADD min_contract_vol DECIMAL(18,2) DEFAULT 0;
END

IF NOT EXISTS (SELECT * FROM sys.columns WHERE object_id = OBJECT_ID(N'master_customer') AND name = 'max_contract_vol')
BEGIN
    ALTER TABLE master_customer ADD max_contract_vol DECIMAL(18,2) DEFAULT 0;
END

IF NOT EXISTS (SELECT * FROM sys.columns WHERE object_id = OBJECT_ID(N'master_customer') AND name = 'target_contract_vol')
BEGIN
    ALTER TABLE master_customer ADD target_contract_vol DECIMAL(18,2) DEFAULT 0;
END

IF NOT EXISTS (SELECT * FROM sys.columns WHERE object_id = OBJECT_ID(N'master_customer') AND name = 'payment_terms')
BEGIN
    ALTER TABLE master_customer ADD payment_terms NVARCHAR(20) DEFAULT 'POSTPAID'; -- POSTPAID/PREPAID
END

IF NOT EXISTS (SELECT * FROM sys.columns WHERE object_id = OBJECT_ID(N'master_customer') AND name = 'credit_limit')
BEGIN
    ALTER TABLE master_customer ADD credit_limit DECIMAL(18,2) DEFAULT 0;
END

IF NOT EXISTS (SELECT * FROM sys.columns WHERE object_id = OBJECT_ID(N'master_customer') AND name = 'current_outstanding')
BEGIN
    ALTER TABLE master_customer ADD current_outstanding DECIMAL(18,2) DEFAULT 0;
END

-- ========================================
-- SECTION 2: CREATE NEW TABLES
-- ========================================

-- 2.1 master_rack (Master Rack/Tabung)
IF NOT EXISTS (SELECT * FROM sys.objects WHERE object_id = OBJECT_ID(N'master_rack') AND type = 'U')
BEGIN
    CREATE TABLE master_rack (
        id_rack INT PRIMARY KEY IDENTITY(1,1),
        no_rack NVARCHAR(50) UNIQUE NOT NULL,
        jenis_rack NVARCHAR(10) DEFAULT 'RR', -- RR/RC
        tube_volume DECIMAL(10,2) DEFAULT 10, -- LWC dalam liter
        tube_count INT DEFAULT 12, -- jumlah tube per rack
        capacity_sm3 DECIMAL(10,2) DEFAULT 28.8, -- Kapasitas SM3 maksimal
        kondisi NVARCHAR(20) DEFAULT 'BAIK',
        status_rack NVARCHAR(20) DEFAULT 'TERSEDIA', -- TERSEDIA, FILLING, ON_DELIVERY, DI_CUSTOMER, MAINTENANCE
        last_kirim DATETIME,
        last_ambil DATETIME,
        current_customer_id INT,
        current_pressure DECIMAL(10,2),
        total_cycle INT DEFAULT 0,
        is_active BIT DEFAULT 1,
        created_date DATETIME DEFAULT GETDATE(),
        updated_date DATETIME
    );
    PRINT 'Table master_rack created successfully';
END

-- 2.2 invoice_bulanan (Monthly Invoice)
IF NOT EXISTS (SELECT * FROM sys.objects WHERE object_id = OBJECT_ID(N'invoice_bulanan') AND type = 'U')
BEGIN
    CREATE TABLE invoice_bulanan (
        id_invoice INT PRIMARY KEY IDENTITY(1,1),
        no_invoice NVARCHAR(50) UNIQUE NOT NULL,
        id_customer INT NOT NULL,
        nama_customer NVARCHAR(100),
        periode_bulan DATE NOT NULL, -- Format: 2024-01-01 untuk Januari 2024
        min_contract_vol DECIMAL(18,2) DEFAULT 0,
        delivered_volume DECIMAL(18,2) DEFAULT 0,
        billable_volume DECIMAL(18,2) DEFAULT 0, -- Actual or min (take-or-pay)
        harga_per_sm3 DECIMAL(18,2),
        subtotal_gas DECIMAL(18,2),
        total_biaya_kirim DECIMAL(18,2),
        total_tagihan DECIMAL(18,2),
        total_dibayar DECIMAL(18,2) DEFAULT 0,
        sisa_piutang DECIMAL(18,2),
        status_payment NVARCHAR(20) DEFAULT 'UNPAID', -- UNPAID, PARTIAL, PAID
        billing_type NVARCHAR(20) DEFAULT 'ACTUAL_USAGE', -- ACTUAL_USAGE, TAKE_OR_PAY
        invoice_date DATE,
        due_date DATE,
        paid_date DATE,
        notes NVARCHAR(500),
        created_by NVARCHAR(50),
        created_date DATETIME DEFAULT GETDATE(),
        updated_date DATETIME,
        FOREIGN KEY (id_customer) REFERENCES master_customer(id_customer)
    );
    PRINT 'Table invoice_bulanan created successfully';
END

-- 2.3 payment_history (Payment History)
IF NOT EXISTS (SELECT * FROM sys.objects WHERE object_id = OBJECT_ID(N'payment_history') AND type = 'U')
BEGIN
    CREATE TABLE payment_history (
        id_payment INT PRIMARY KEY IDENTITY(1,1),
        id_invoice INT NOT NULL,
        id_customer INT NOT NULL,
        payment_date DATE NOT NULL,
        payment_amount DECIMAL(18,2) NOT NULL,
        payment_method NVARCHAR(50), -- TRANSFER, CASH, GIRO, etc
        payment_ref NVARCHAR(100), -- No. transfer, no. giro, etc
        notes NVARCHAR(500),
        created_by NVARCHAR(50),
        created_date DATETIME DEFAULT GETDATE(),
        FOREIGN KEY (id_invoice) REFERENCES invoice_bulanan(id_invoice),
        FOREIGN KEY (id_customer) REFERENCES master_customer(id_customer)
    );
    PRINT 'Table payment_history created successfully';
END

-- 2.4 log_volume_bulanan (Monthly Volume Log)
IF NOT EXISTS (SELECT * FROM sys.objects WHERE object_id = OBJECT_ID(N'log_volume_bulanan') AND type = 'U')
BEGIN
    CREATE TABLE log_volume_bulanan (
        id_log INT PRIMARY KEY IDENTITY(1,1),
        id_customer INT NOT NULL,
        periode_bulan DATE NOT NULL,
        min_contract_vol DECIMAL(18,2) DEFAULT 0,
        max_contract_vol DECIMAL(18,2) DEFAULT 0,
        target_contract_vol DECIMAL(18,2) DEFAULT 0,
        delivered_volume DECIMAL(18,2) DEFAULT 0,
        invoiced_volume DECIMAL(18,2) DEFAULT 0,
        fulfillment_percentage DECIMAL(5,2) DEFAULT 0,
        status_contract NVARCHAR(20) DEFAULT 'ON_TRACK', -- ON_TRACK, BELOW_MIN, EXCEEDED, AT_RISK
        warning_level NVARCHAR(20) DEFAULT 'NORMAL', -- NORMAL, WARNING, CRITICAL
        created_date DATETIME DEFAULT GETDATE(),
        updated_date DATETIME,
        FOREIGN KEY (id_customer) REFERENCES master_customer(id_customer),
        UNIQUE (id_customer, periode_bulan)
    );
    PRINT 'Table log_volume_bulanan created successfully';
END

-- 2.5 rack_status_log (Rack Status Change Log)
IF NOT EXISTS (SELECT * FROM sys.objects WHERE object_id = OBJECT_ID(N'rack_status_log') AND type = 'U')
BEGIN
    CREATE TABLE rack_status_log (
        id_log INT PRIMARY KEY IDENTITY(1,1),
        id_rack INT NOT NULL,
        no_rack NVARCHAR(50),
        status_from NVARCHAR(20),
        status_to NVARCHAR(20),
        id_transaksi INT,
        id_customer INT,
        pressure DECIMAL(10,2),
        change_reason NVARCHAR(200),
        changed_by NVARCHAR(50),
        changed_date DATETIME DEFAULT GETDATE(),
        FOREIGN KEY (id_rack) REFERENCES master_rack(id_rack)
    );
    PRINT 'Table rack_status_log created successfully';
END

-- 2.6 alert_system (Alert & Notification System)
IF NOT EXISTS (SELECT * FROM sys.objects WHERE object_id = OBJECT_ID(N'alert_system') AND type = 'U')
BEGIN
    CREATE TABLE alert_system (
        id_alert INT PRIMARY KEY IDENTITY(1,1),
        alert_type NVARCHAR(50) NOT NULL, -- CONTRACT, PAYMENT, RACK_MISSING, DELIVERY_DELAY, MAINTENANCE
        alert_level NVARCHAR(20) DEFAULT 'INFO', -- INFO, WARNING, CRITICAL
        id_customer INT,
        id_transaksi INT,
        id_rack INT,
        alert_title NVARCHAR(200),
        alert_message NVARCHAR(1000),
        suggested_action NVARCHAR(500),
        status_alert NVARCHAR(20) DEFAULT 'ACTIVE', -- ACTIVE, ACKNOWLEDGED, RESOLVED, DISMISSED
        acknowledged_by NVARCHAR(50),
        acknowledged_date DATETIME,
        resolved_by NVARCHAR(50),
        resolved_date DATETIME,
        resolution_notes NVARCHAR(500),
        created_date DATETIME DEFAULT GETDATE(),
        FOREIGN KEY (id_customer) REFERENCES master_customer(id_customer),
        FOREIGN KEY (id_rack) REFERENCES master_rack(id_rack)
    );
    PRINT 'Table alert_system created successfully';
END

-- ========================================
-- SECTION 3: CREATE INDEXES
-- ========================================

-- Indexes for transaksi_pengiriman
IF NOT EXISTS (SELECT * FROM sys.indexes WHERE name = 'idx_transaksi_customer_date' AND object_id = OBJECT_ID('transaksi_pengiriman'))
    CREATE INDEX idx_transaksi_customer_date ON transaksi_pengiriman(id_customer, tanggal);

IF NOT EXISTS (SELECT * FROM sys.indexes WHERE name = 'idx_transaksi_status' AND object_id = OBJECT_ID('transaksi_pengiriman'))
    CREATE INDEX idx_transaksi_status ON transaksi_pengiriman(status_pengiriman) INCLUDE (tanggal, jam_kirim);

-- Indexes for invoice_bulanan
IF NOT EXISTS (SELECT * FROM sys.indexes WHERE name = 'idx_invoice_customer_periode' AND object_id = OBJECT_ID('invoice_bulanan'))
    CREATE INDEX idx_invoice_customer_periode ON invoice_bulanan(id_customer, periode_bulan);

IF NOT EXISTS (SELECT * FROM sys.indexes WHERE name = 'idx_invoice_status' AND object_id = OBJECT_ID('invoice_bulanan'))
    CREATE INDEX idx_invoice_status ON invoice_bulanan(status_payment, due_date);

-- Indexes for master_rack
IF NOT EXISTS (SELECT * FROM sys.indexes WHERE name = 'idx_rack_status' AND object_id = OBJECT_ID('master_rack'))
    CREATE INDEX idx_rack_status ON master_rack(status_rack, is_active);

-- Indexes for alert_system
IF NOT EXISTS (SELECT * FROM sys.indexes WHERE name = 'idx_alert_status' AND object_id = OBJECT_ID('alert_system'))
    CREATE INDEX idx_alert_status ON alert_system(status_alert, alert_level) INCLUDE (created_date, id_customer);

-- Indexes for log_volume_bulanan
IF NOT EXISTS (SELECT * FROM sys.indexes WHERE name = 'idx_log_volume_periode' AND object_id = OBJECT_ID('log_volume_bulanan'))
    CREATE INDEX idx_log_volume_periode ON log_volume_bulanan(periode_bulan, status_contract);

PRINT '========================================';
PRINT 'Database setup completed successfully!';
PRINT '========================================';
PRINT 'Next steps:';
PRINT '1. Run STORED_PROCEDURES_RACK_CRADLE.sql';
PRINT '2. Run VIEWS_RACK_CRADLE.sql';
PRINT '3. Insert sample data';
PRINT '========================================';
