# QUICK START GUIDE - RACK CRADLE SYSTEM v3.0

## 🚀 LANGKAH EKSEKUSI CEPAT

### ⚡ STEP 1: SETUP DATABASE (5-10 menit)

#### 1.1 Buka SQL Server Management Studio (SSMS)
```
- Connect ke: localhost
- Database: UJI_DB
```

#### 1.2 Execute SQL Setup Files
```sql
-- File 1: Setup Tables & Columns
-- Location: c:\xampp74\htdocs\web-gasra-v3\SETUP_RACK_CRADLE_COMPLETE_SYSTEM.sql
-- Action: Execute seluruh script
-- Expected: 6 new tables, 14 new columns, 9 indexes

-- File 2: Create Stored Procedures  
-- Location: c:\xampp74\htdocs\web-gasra-v3\STORED_PROCEDURES_RACK_CRADLE.sql
-- Action: Execute seluruh script
-- Expected: 4 stored procedures
```

#### 1.3 Verify Installation
```sql
-- Check tables
SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES 
WHERE TABLE_NAME IN (
    'master_rack', 
    'invoice_bulanan', 
    'payment_history', 
    'log_volume_bulanan', 
    'rack_status_log', 
    'alert_system'
);
-- Expected: 6 rows

-- Check stored procedures
SELECT ROUTINE_NAME FROM INFORMATION_SCHEMA.ROUTINES 
WHERE ROUTINE_NAME LIKE '%rack%' OR ROUTINE_NAME LIKE '%invoice%';
-- Expected: 4 stored procedures

-- Check master_customer columns
SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS 
WHERE TABLE_NAME = 'master_customer' 
  AND COLUMN_NAME IN (
      'payment_terms', 'token_aging', 'credit_limit', 
      'current_outstanding', 'min_contract_vol', 'target_contract_vol'
  );
-- Expected: 6 rows
```

---

### ⚡ STEP 2: TEST BACKEND (5 menit)

#### 2.1 Test Dashboard
```
URL: http://localhost/web-gasra-v3/dashboard
Expected: Dashboard tampil dengan statistics enhanced
```

#### 2.2 Test Stored Procedures (Via SSMS)
```sql
-- Test 1: Dashboard Stats
EXEC sp_get_dashboard_stats_v2 @tanggal = '2026-01-21';
-- Expected: 1 row dengan 14 columns

-- Test 2: Tabung Siluman
EXEC sp_detect_tabung_siluman @threshold_days = 30;
-- Expected: List racks > 30 days (mungkin empty jika belum ada data)

-- Test 3: Early Warning
EXEC sp_early_warning_contract @days_before_month_end = 5;
-- Expected: Warning message atau list customers at risk

-- Test 4: Generate Invoice (TEST - pastikan bulan valid)
EXEC sp_generate_invoice_bulanan 
    @bulan = '2026-01-01',  -- First day of current month
    @id_customer = NULL,     -- All customers
    @created_by = 'SYSTEM';
-- Expected: Invoice generated successfully or error if no deliveries
```

---

### ⚡ STEP 3: TEST CONTROLLERS (5 menit)

#### 3.1 Test Transaction Module
```
URL: http://localhost/web-gasra-v3/transaction
Expected: Form input pengiriman (mungkin error jika view belum dibuat)
Note: Controller & Model sudah ready, tinggal buat view
```

#### 3.2 Test Monitoring Module
```
URL: http://localhost/web-gasra-v3/monitoring
Expected: Monitoring dashboard (mungkin error jika view belum dibuat)
Note: Controller & Model sudah ready, tinggal buat view
```

#### 3.3 Test Billing Module
```
URL: http://localhost/web-gasra-v3/billing
Expected: Billing dashboard (mungkin error jika view belum dibuat)
Note: Controller & Model sudah ready, tinggal buat view
```

#### 3.4 Test Alert Module
```
URL: http://localhost/web-gasra-v3/alert_system
Expected: Alert dashboard (mungkin error jika view belum dibuat)
Note: Controller & Model sudah ready, tinggal buat view
```

---

### ⚡ STEP 4: POPULATE SAMPLE DATA (10 menit)

#### 4.1 Insert Sample Racks
```sql
-- Insert sample racks
INSERT INTO master_rack (no_rack, jenis_rack, kapasitas_m3, status_rack, tekanan_terakhir, is_active)
VALUES 
('RR-001', 'RR', 10.0, 'TERSEDIA', 200, 1),
('RR-002', 'RR', 10.0, 'FILLING', 180, 1),
('RC-001', 'RC', 6.67, 'TERSEDIA', 200, 1),
('RC-002', 'RC', 6.67, 'ON_DELIVERY', 190, 1);

-- Verify
SELECT * FROM master_rack;
```

#### 4.2 Update Sample Customers
```sql
-- Update existing customers dengan payment info
UPDATE master_customer
SET 
    payment_terms = 'POSTPAID',
    token_aging = 'LUNAS',
    min_contract_vol = 50.0,
    target_contract_vol = 75.0,
    max_contract_vol = 100.0,
    credit_limit = 50000000,
    current_outstanding = 0,
    harga_per_sm3 = 15000
WHERE id_customer IN (SELECT TOP 5 id_customer FROM master_customer WHERE is_active = 1);

-- Verify
SELECT id_customer, nama_customer, payment_terms, token_aging, min_contract_vol 
FROM master_customer 
WHERE payment_terms = 'POSTPAID';
```

#### 4.3 Create Sample Transaction (Manual Insert untuk Testing)
```sql
-- Get sample customer & rack
DECLARE @id_customer INT = (SELECT TOP 1 id_customer FROM master_customer WHERE payment_terms = 'POSTPAID' AND is_active = 1);
DECLARE @id_rack INT = (SELECT TOP 1 id_rack FROM master_rack WHERE status_rack = 'TERSEDIA');
DECLARE @no_rack VARCHAR(50) = (SELECT no_rack FROM master_rack WHERE id_rack = @id_rack);

-- Insert sample delivery
INSERT INTO transaksi_pengiriman (
    no_transaksi, tanggal, id_customer, id_rack, no_rack,
    jam_kirim, tekanan_serah_terima, suhu, volume_sm3_final,
    harga_per_sm3, total_biaya, status_pengiriman, created_by
)
VALUES (
    'TRX-' + FORMAT(GETDATE(), 'yyyyMMdd') + '-0001',
    GETDATE(),
    @id_customer,
    @id_rack,
    @no_rack,
    '08:00',
    200.0,
    30.0,
    28.8,  -- RR rack × 0.8 × pressure_factor
    15000,
    432000,  -- 28.8 × 15000
    'ON_DELIVERY',
    'SYSTEM'
);

-- Update rack status
UPDATE master_rack 
SET status_rack = 'ON_DELIVERY' 
WHERE id_rack = @id_rack;

-- Verify
SELECT * FROM transaksi_pengiriman WHERE no_transaksi LIKE 'TRX-' + FORMAT(GETDATE(), 'yyyyMMdd') + '%';
```

---

### ⚡ STEP 5: TEST BUSINESS FLOWS (15 menit)

#### 5.1 Test Token Aging System
```sql
-- Create overdue invoice untuk testing
DECLARE @id_customer INT = (SELECT TOP 1 id_customer FROM master_customer WHERE payment_terms = 'POSTPAID');

INSERT INTO invoice_bulanan (
    no_invoice, id_customer, nama_customer, periode_bulan,
    delivered_volume, billable_volume, harga_per_sm3,
    subtotal_gas, total_tagihan, sisa_piutang,
    status_payment, billing_type, invoice_date, due_date
)
VALUES (
    'INV-TEST-001',
    @id_customer,
    (SELECT nama_customer FROM master_customer WHERE id_customer = @id_customer),
    DATEADD(MONTH, -2, DATEFROMPARTS(YEAR(GETDATE()), MONTH(GETDATE()), 1)),  -- 2 months ago
    25.0,
    50.0,  -- Take-or-pay triggered
    15000,
    750000,
    750000,
    750000,
    'UNPAID',
    'TAKE_OR_PAY',
    DATEADD(MONTH, -2, GETDATE()),
    DATEADD(MONTH, -2, DATEADD(DAY, 30, GETDATE()))  -- Overdue
);

-- Update token aging
UPDATE master_customer
SET token_aging = CASE
    WHEN (SELECT COUNT(*) FROM invoice_bulanan 
          WHERE id_customer = master_customer.id_customer 
            AND status_payment = 'UNPAID'
            AND due_date < GETDATE()) >= 2 THEN 'TUNGGAK2'
    WHEN (SELECT COUNT(*) FROM invoice_bulanan 
          WHERE id_customer = master_customer.id_customer 
            AND status_payment = 'UNPAID'
            AND due_date < GETDATE()) = 1 THEN 'TUNGGAK1'
    ELSE 'LUNAS'
END
WHERE id_customer = @id_customer;

-- Verify
SELECT 
    c.id_customer,
    c.nama_customer,
    c.token_aging,
    COUNT(i.id_invoice) AS overdue_invoices,
    SUM(i.sisa_piutang) AS total_outstanding
FROM master_customer c
LEFT JOIN invoice_bulanan i ON c.id_customer = i.id_customer
    AND i.status_payment = 'UNPAID'
    AND i.due_date < GETDATE()
WHERE c.id_customer = @id_customer
GROUP BY c.id_customer, c.nama_customer, c.token_aging;
-- Expected: token_aging should show TUNGGAK1 or TUNGGAK2
```

#### 5.2 Test Generate Invoice (Real)
```sql
-- Generate invoice untuk current month
EXEC sp_generate_invoice_bulanan 
    @bulan = DATEFROMPARTS(YEAR(GETDATE()), MONTH(GETDATE()), 1),
    @id_customer = NULL,
    @created_by = 'ADMIN';

-- Check generated invoices
SELECT * FROM invoice_bulanan 
WHERE periode_bulan = DATEFROMPARTS(YEAR(GETDATE()), MONTH(GETDATE()), 1);

-- Check take-or-pay cases
SELECT 
    no_invoice,
    nama_customer,
    min_contract_vol,
    delivered_volume,
    billable_volume,
    billing_type,
    total_tagihan
FROM invoice_bulanan
WHERE billing_type = 'TAKE_OR_PAY';
```

#### 5.3 Test Tabung Siluman Detection
```sql
-- Create old delivery (untuk testing siluman)
INSERT INTO transaksi_pengiriman (
    no_transaksi, tanggal, id_customer, id_rack, no_rack,
    volume_sm3_final, status_pengiriman, created_by
)
VALUES (
    'TRX-OLD-001',
    DATEADD(DAY, -35, GETDATE()),  -- 35 days ago
    (SELECT TOP 1 id_customer FROM master_customer WHERE payment_terms = 'POSTPAID'),
    (SELECT TOP 1 id_rack FROM master_rack WHERE status_rack = 'TERSEDIA'),
    'TEST-SILUMAN',
    25.0,
    'ON_DELIVERY',
    'SYSTEM'
);

-- Run detection
EXEC sp_detect_tabung_siluman @threshold_days = 30;
-- Expected: Should detect the 35-day-old delivery
```

---

### ⚡ STEP 6: TEST AJAX FUNCTIONS (Optional - via Browser Console)

#### 6.1 Test Generate Invoice (AJAX)
```javascript
// Open browser console on billing page
$.post('billing/generate_invoice', {
    bulan: '2026-01-01',
    id_customer: null,
    created_by: 'ADMIN'
}, function(response) {
    console.log(response);
});
```

#### 6.2 Test Process Payment (AJAX)
```javascript
$.post('billing/process_payment', {
    id_invoice: 1,  // Use actual invoice ID
    payment_date: '2026-01-21',
    payment_amount: 100000,
    payment_method: 'TRANSFER',
    payment_reference: 'TEST-001'
}, function(response) {
    console.log(response);
});
```

#### 6.3 Test Customer Validation (AJAX)
```javascript
$.post('transaction/get_customer_detail', {
    id_customer: 1  // Use actual customer ID
}, function(response) {
    console.log(response);
    // Check: delivery_allowed, warning_message, token_aging
});
```

---

### ⚡ STEP 7: VERIFY COMPLETE SYSTEM

#### 7.1 Check All Tables
```sql
-- Check record counts
SELECT 'master_rack' AS table_name, COUNT(*) AS record_count FROM master_rack
UNION ALL
SELECT 'invoice_bulanan', COUNT(*) FROM invoice_bulanan
UNION ALL
SELECT 'payment_history', COUNT(*) FROM payment_history
UNION ALL
SELECT 'log_volume_bulanan', COUNT(*) FROM log_volume_bulanan
UNION ALL
SELECT 'rack_status_log', COUNT(*) FROM rack_status_log
UNION ALL
SELECT 'alert_system', COUNT(*) FROM alert_system;
```

#### 7.2 Check Dashboard Stats
```sql
EXEC sp_get_dashboard_stats_v2 @tanggal = CAST(GETDATE() AS DATE);
```

#### 7.3 Check Stored Procedures
```sql
-- List all rack-related SPs
SELECT 
    ROUTINE_NAME,
    CREATED,
    LAST_ALTERED
FROM INFORMATION_SCHEMA.ROUTINES
WHERE ROUTINE_TYPE = 'PROCEDURE'
  AND (ROUTINE_NAME LIKE '%rack%' 
       OR ROUTINE_NAME LIKE '%invoice%' 
       OR ROUTINE_NAME LIKE '%siluman%');
```

---

## ✅ CHECKLIST TESTING

### Database Setup
- [ ] SETUP_RACK_CRADLE_COMPLETE_SYSTEM.sql executed successfully
- [ ] STORED_PROCEDURES_RACK_CRADLE.sql executed successfully
- [ ] All 6 new tables created
- [ ] All 9 indexes created
- [ ] master_customer has 6 new columns
- [ ] transaksi_pengiriman has 6 new columns

### Stored Procedures
- [ ] sp_get_dashboard_stats_v2 returns data
- [ ] sp_detect_tabung_siluman detects old deliveries
- [ ] sp_generate_invoice_bulanan creates invoices with take-or-pay
- [ ] sp_early_warning_contract shows contract warnings

### Controllers Accessible
- [ ] http://localhost/web-gasra-v3/dashboard (works)
- [ ] http://localhost/web-gasra-v3/transaction (controller exists)
- [ ] http://localhost/web-gasra-v3/monitoring (controller exists)
- [ ] http://localhost/web-gasra-v3/billing (controller exists)
- [ ] http://localhost/web-gasra-v3/alert_system (controller exists)

### Business Logic
- [ ] Token aging calculation (LUNAS/TUNGGAK1/TUNGGAK2)
- [ ] Take-or-pay billing (delivered < min → bill min)
- [ ] Tabung siluman detection (> 30 days)
- [ ] Payment processing updates token_aging
- [ ] Risk scoring calculation
- [ ] Early warning 5 days before month end

### Sample Data
- [ ] Sample racks inserted
- [ ] Sample customers updated with payment info
- [ ] Sample transactions created
- [ ] Sample invoice generated
- [ ] Sample payment processed

---

## 🔧 TROUBLESHOOTING

### Issue 1: "Table already exists"
```sql
-- Drop and recreate
DROP TABLE IF EXISTS master_rack;
DROP TABLE IF EXISTS invoice_bulanan;
-- Then re-run SETUP_RACK_CRADLE_COMPLETE_SYSTEM.sql
```

### Issue 2: "Stored procedure not found"
```sql
-- Re-run stored procedure creation
-- File: STORED_PROCEDURES_RACK_CRADLE.sql
```

### Issue 3: "Column does not exist in master_customer"
```sql
-- Check columns
SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS 
WHERE TABLE_NAME = 'master_customer';

-- If missing, re-run ALTER statements from SETUP file
```

### Issue 4: "No data returned from SP"
```sql
-- Populate sample data first (see STEP 4)
-- Then retry stored procedure
```

### Issue 5: "Controller not found"
```
-- Check file exists:
-- c:\xampp74\htdocs\web-gasra-v3\application\controllers\Transaction.php
-- c:\xampp74\htdocs\web-gasra-v3\application\controllers\Monitoring.php
-- c:\xampp74\htdocs\web-gasra-v3\application\controllers\Billing.php
-- c:\xampp74\htdocs\web-gasra-v3\application\controllers\Alert_system.php
```

---

## 📞 NEXT ACTION

**Setelah semua testing berhasil:**

1. **Develop Views** - Buat UI untuk semua modul (lihat IMPLEMENTASI_COMPLETE_SUMMARY.md)
2. **Integrasi Template** - Gunakan template existing (SB Admin 2)
3. **Testing User Flow** - Test complete flow dari input sampai report
4. **Production Data** - Migrate real customer & rack data
5. **Training** - User training untuk semua modul baru

---

## 🎉 SUCCESS INDICATORS

✅ All stored procedures return data without error  
✅ Dashboard shows enhanced statistics  
✅ Invoice generation creates take-or-pay records  
✅ Payment processing updates token_aging automatically  
✅ Tabung siluman detection finds old deliveries  
✅ Early warning system shows at-risk customers  
✅ All controllers accessible (even if views not yet created)  

---

**SYSTEM STATUS: BACKEND READY ✅**  
**READY FOR: FRONTEND DEVELOPMENT**

---

*Quick Start Guide - Rack Cradle System v3.0*  
*Last Updated: 2026-01-21*
