<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_model extends CI_Model {
    
    /**
     * Get Dashboard Statistics - Rack Cradle System V2 (Enhanced)
     */
    public function get_dashboard_stats($tanggal = null) {
        try {
            if ($tanggal === null) {
                $tanggal = date('Y-m-d');
            }
            
            $sql = "EXEC sp_get_dashboard_stats_v2 @tanggal = ?";
            $query = $this->db->query($sql, [$tanggal]);
            
            if ($query && $query->num_rows() > 0) {
                return $query->row_array();
            }
        } catch (Exception $e) {
            log_message('error', 'Error get_dashboard_stats: ' . $e->getMessage());
        }
        
        // Fallback if stored procedure fails
        return array(
            'total_pengiriman_hari_ini' => 0,
            'total_sm3_hari_ini' => 0,
            'zona_aktif' => 0,
            'on_time_rate' => 100,
            'rack_tersedia' => 0,
            'rack_filling' => 0,
            'rack_on_delivery' => 0,
            'rack_di_customer' => 0,
            'total_pengiriman_bulan_ini' => 0,
            'total_sm3_bulan_ini' => 0,
            'total_revenue_bulan_ini' => 0,
            'critical_alerts' => 0,
            'warning_alerts' => 0,
            'tabung_siluman_count' => 0
        );
    }
    
    /**
     * Get Tabung Siluman Detection
     */
    public function get_tabung_siluman($threshold_days = 30) {
        try {
            $sql = "EXEC sp_detect_tabung_siluman @threshold_days = ?";
            $query = $this->db->query($sql, [$threshold_days]);
            
            if ($query) {
                return $query->result_array();
            }
        } catch (Exception $e) {
            log_message('error', 'Error get_tabung_siluman: ' . $e->getMessage());
        }
        
        return array();
    }
    
    /**
     * Generate Monthly Invoice
     */
    public function generate_monthly_invoice($bulan, $id_customer = null, $created_by = 'SYSTEM') {
        try {
            // Bulan format: 2024-01-01 for January 2024
            $sql = "EXEC sp_generate_invoice_bulanan @bulan = ?, @id_customer = ?, @created_by = ?";
            $query = $this->db->query($sql, [$bulan, $id_customer, $created_by]);
            
            if ($query) {
                return array(
                    'success' => true,
                    'data' => $query->result_array()
                );
            }
        } catch (Exception $e) {
            log_message('error', 'Error generate_monthly_invoice: ' . $e->getMessage());
            return array(
                'success' => false,
                'error' => $e->getMessage()
            );
        }
        
        return array('success' => false, 'error' => 'Unknown error');
    }
    
    /**
     * Get Early Warning Contract
     */
    public function get_early_warning_contract($days_before_month_end = 5) {
        try {
            $sql = "EXEC sp_early_warning_contract @days_before_month_end = ?";
            $query = $this->db->query($sql, [$days_before_month_end]);
            
            if ($query) {
                return $query->result_array();
            }
        } catch (Exception $e) {
            log_message('error', 'Error get_early_warning_contract: ' . $e->getMessage());
        }
        
        return array();
    }
    
    /**
     * Get pengiriman hari ini
     */
    public function get_pengiriman_hari_ini($tanggal = null) {
        if ($tanggal === null) {
            $tanggal = date('Y-m-d');
        }
        
        $sql = "SELECT 
                    t.*,
                    c.nama_customer,
                    c.zona,
                    c.kota,
                    c.alamat
                FROM transaksi_pengiriman t
                LEFT JOIN master_customer c ON t.id_customer = c.id_customer
                WHERE CAST(t.tanggal AS DATE) = ?
                ORDER BY t.jam_kirim ASC";
        
        $query = $this->db->query($sql, [$tanggal]);
        return $query->result_array();
    }
    
    /**
     * Get jadwal pengiriman hari ini
     */
    public function get_jadwal_pengiriman_hari_ini($tanggal = null) {
        if ($tanggal === null) {
            $tanggal = date('Y-m-d');
        }
        
        $sql = "SELECT 
                    j.*,
                    c.nama_customer,
                    c.zona,
                    c.kota,
                    c.alamat,
                    c.jarak_km
                FROM jadwal_pengiriman j
                LEFT JOIN master_customer c ON j.id_customer = c.id_customer
                WHERE CAST(j.tanggal_rencana AS DATE) = ?
                ORDER BY j.jam_rencana ASC";
        
        $query = $this->db->query($sql, [$tanggal]);
        return $query->result_array();
    }
    
    /**
     * Get zona aktif dengan detail
     */
    public function get_zona_aktif($tanggal = null) {
        if ($tanggal === null) {
            $tanggal = date('Y-m-d');
        }
        
        $sql = "SELECT 
                    ISNULL(c.zona, 'UNKNOWN') as zona,
                    COUNT(DISTINCT t.id_customer) as jumlah_customer,
                    COUNT(t.id_transaksi) as jumlah_pengiriman,
                    SUM(ISNULL(t.volume_sm3_final, t.sm3)) as total_sm3,
                    AVG(c.jarak_km) as avg_jarak_km
                FROM transaksi_pengiriman t
                INNER JOIN master_customer c ON t.id_customer = c.id_customer
                WHERE CAST(t.tanggal AS DATE) = ?
                GROUP BY c.zona
                ORDER BY jumlah_pengiriman DESC";
        
        $query = $this->db->query($sql, [$tanggal]);
        return $query->result_array();
    }
    
    /**
     * Get rack status summary
     */
    public function get_rack_status_summary() {
        // Check if master_rack table exists
        $table_exists = $this->db->query("SELECT 1 FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_NAME = 'master_rack'")->num_rows() > 0;
        
        if (!$table_exists) {
            return [
                'TERSEDIA' => 0,
                'FILLING' => 0,
                'ON_DELIVERY' => 0,
                'DI_CUSTOMER' => 0,
                'TOTAL' => 0
            ];
        }
        
        $sql = "SELECT 
                    status_rack,
                    COUNT(*) as jumlah
                FROM master_rack
                WHERE is_active = 1
                GROUP BY status_rack";
        
        $query = $this->db->query($sql);
        $result = $query->result_array();
        
        // Convert to associative array
        $summary = [
            'TERSEDIA' => 0,
            'FILLING' => 0,
            'ON_DELIVERY' => 0,
            'DI_CUSTOMER' => 0,
            'TOTAL' => 0
        ];
        
        foreach ($result as $row) {
            $summary[$row['status_rack']] = $row['jumlah'];
            $summary['TOTAL'] += $row['jumlah'];
        }
        
        return $summary;
    }
    
    /**
     * Get customer dengan tunggakan
     */
    public function get_customer_tunggakan() {
        // Check if invoice_bulanan table exists
        $table_exists = $this->db->query("SELECT 1 FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_NAME = 'invoice_bulanan'")->num_rows() > 0;
        
        if (!$table_exists) {
            return [];
        }
        
        $sql = "SELECT 
                    c.id_customer,
                    c.nama_customer,
                    ISNULL(c.token_aging, 'BAIK') as token_aging,
                    COUNT(i.id_invoice) as jumlah_invoice_unpaid,
                    SUM(i.sisa_piutang) as total_outstanding
                FROM master_customer c
                LEFT JOIN invoice_bulanan i ON c.id_customer = i.id_customer 
                    AND i.status_payment != 'PAID' 
                    AND i.sisa_piutang > 0
                WHERE ISNULL(c.token_aging, 'BAIK') IN ('TUNGGAK1', 'TUNGGAK2')
                GROUP BY c.id_customer, c.nama_customer, c.token_aging
                ORDER BY total_outstanding DESC";
        
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    /**
     * Get top customers by volume
     */
    public function get_top_customers_by_volume($limit = 5) {
        $bulan = date('n');
        $tahun = date('Y');
        
        $sql = "SELECT 
                    c.id_customer,
                    c.nama_customer,
                    ISNULL(c.zona, c.kota) as zona,
                    ISNULL(c.target_contract_vol, 0) as target_contract_vol,
                    COUNT(t.id_transaksi) as jumlah_pengiriman,
                    SUM(ISNULL(t.volume_sm3_final, t.sm3)) as total_sm3,
                    SUM(t.total_biaya) as total_revenue
                FROM master_customer c
                LEFT JOIN transaksi_pengiriman t ON c.id_customer = t.id_customer
                    AND MONTH(t.tanggal) = ?
                    AND YEAR(t.tanggal) = ?
                    AND t.status_pengiriman IN ('DELIVERED', 'COMPLETED')
                WHERE c.is_active = 1
                GROUP BY c.id_customer, c.nama_customer, c.zona, c.kota, c.target_contract_vol
                ORDER BY total_sm3 DESC
                OFFSET 0 ROWS FETCH NEXT ? ROWS ONLY";
        
        $query = $this->db->query($sql, [$bulan, $tahun, $limit]);
        return $query->result_array();
    }
    
    /**
     * Get Today's Deliveries with Zones
     */
    public function get_todays_deliveries($zone = null, $vehicle_type = null, $time_period = null) {
        $today = date('Y-m-d');
        
        $sql = "SELECT 
                    j.id_jadwal,
                    j.tanggal_rencana,
                    j.jam_rencana,
                    c.kode_customer,
                    c.nama_customer,
                    c.kota AS zone,
                    c.jarak_km,
                    j.jumlah_unit_dibutuhkan,
                    j.no_unit,
                    j.status,
                    j.prioritas,
                    j.estimasi_sm3,
                    CASE 
                        WHEN CAST(j.jam_rencana AS TIME) < '12:00:00' THEN 'MORNING'
                        WHEN CAST(j.jam_rencana AS TIME) < '17:00:00' THEN 'AFTERNOON'
                        ELSE 'EVENING'
                    END AS period,
                    CASE 
                        WHEN c.jarak_km <= 15 THEN 'Type A'
                        WHEN c.jarak_km <= 25 THEN 'Type B'
                        ELSE 'Type C'
                    END AS vehicle_type,
                    t.nomor_transaksi,
                    t.status_pengiriman
                FROM jadwal_pengiriman j
                INNER JOIN master_customer c ON j.id_customer = c.id_customer
                LEFT JOIN transaksi_pengiriman t ON j.id_transaksi = t.id_transaksi
                WHERE CAST(j.tanggal_rencana AS DATE) = ?
                    AND j.status IN ('PLANNED', 'CONFIRMED', 'ON_DELIVERY')";
        
        $params = array($today);
        
        // Apply filters
        if ($zone && $zone != 'all') {
            $sql .= " AND c.kota = ?";
            $params[] = $zone;
        }
        
        if ($vehicle_type && $vehicle_type != 'all') {
            $sql .= " AND CASE 
                        WHEN c.jarak_km <= 15 THEN 'Type A'
                        WHEN c.jarak_km <= 25 THEN 'Type B'
                        ELSE 'Type C'
                    END = ?";
            $params[] = $vehicle_type;
        }
        
        if ($time_period && $time_period != 'all') {
            $sql .= " AND CASE 
                        WHEN CAST(j.jam_rencana AS TIME) < '12:00:00' THEN 'MORNING'
                        WHEN CAST(j.jam_rencana AS TIME) < '17:00:00' THEN 'AFTERNOON'
                        ELSE 'EVENING'
                    END = ?";
            $params[] = $time_period;
        }
        
        $sql .= " ORDER BY j.jam_rencana ASC, j.prioritas ASC";
        
        $query = $this->db->query($sql, $params);
        return $query->result_array();
    }
    
    /**
     * Get Active Zones Count
     */
    public function get_active_zones() {
        $sql = "SELECT COUNT(DISTINCT c.kota) AS total_zones
                FROM jadwal_pengiriman j
                INNER JOIN master_customer c ON j.id_customer = c.id_customer
                WHERE CAST(j.tanggal_rencana AS DATE) = CAST(GETDATE() AS DATE)
                    AND j.status IN ('PLANNED', 'CONFIRMED', 'ON_DELIVERY')";
        
        $query = $this->db->query($sql);
        $result = $query->row_array();
        return $result['total_zones'];
    }
    
    /**
     * Calculate On-Time Rate
     */
    public function get_ontime_rate() {
        $sql = "SELECT 
                    COUNT(*) AS total,
                    SUM(CASE WHEN selisih_jam <= 0 THEN 1 ELSE 0 END) AS ontime
                FROM log_keterlambatan
                WHERE MONTH(tanggal_rencana) = MONTH(GETDATE())
                    AND YEAR(tanggal_rencana) = YEAR(GETDATE())";
        
        $query = $this->db->query($sql);
        $result = $query->row_array();
        
        if ($result['total'] > 0) {
            return round(($result['ontime'] / $result['total']) * 100);
        }
        
        return 97; // Default 97%
    }
    
    /**
     * Get Delivery Trend (Last 7 days)
     */
    public function get_delivery_trend() {
        $sql = "SELECT 
                    CAST(j.tanggal_rencana AS DATE) AS tanggal,
                    COUNT(*) AS total_deliveries,
                    SUM(CASE WHEN j.status = 'COMPLETED' THEN 1 ELSE 0 END) AS completed
                FROM jadwal_pengiriman j
                WHERE j.tanggal_rencana >= DATEADD(DAY, -7, GETDATE())
                GROUP BY CAST(j.tanggal_rencana AS DATE)
                ORDER BY tanggal";
        
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    /**
     * Get Revenue by Customer (Top 5)
     */
    public function get_top_customers($limit = 5) {
        $sql = "SELECT TOP (?)
                    c.nama_customer,
                    c.kode_customer,
                    COUNT(t.id_transaksi) AS total_transaksi,
                    SUM(t.sm3) AS total_sm3,
                    SUM(t.total_rupiah) AS total_revenue,
                    SUM(t.biaya_kirim) AS total_biaya_kirim,
                    SUM(t.total_biaya) AS net_profit
                FROM master_customer c
                LEFT JOIN transaksi_pengiriman t ON c.id_customer = t.id_customer
                WHERE MONTH(t.tanggal) = MONTH(GETDATE())
                    AND YEAR(t.tanggal) = YEAR(GETDATE())
                GROUP BY c.id_customer, c.nama_customer, c.kode_customer
                ORDER BY total_revenue DESC";
        
        $query = $this->db->query($sql, array($limit));
        return $query->result_array();
    }
    
    /**
     * Get Predictive Keterlambatan
     */
    public function get_predictive_delays() {
        $sql = "{CALL sp_predict_keterlambatan}";
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    /**
     * Get Tabung Siluman Alerts
     */
    public function get_tabung_siluman_alerts() {
        $sql = "{CALL sp_detect_tabung_siluman}";
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    /**
     * Get Monthly Revenue Chart Data
     */
    public function get_monthly_revenue_chart() {
        $sql = "SELECT 
                    MONTH(tanggal) AS bulan,
                    SUM(total_rupiah) AS revenue,
                    SUM(biaya_kirim) AS costs,
                    SUM(total_biaya) AS profit
                FROM transaksi_pengiriman
                WHERE YEAR(tanggal) = YEAR(GETDATE())
                GROUP BY MONTH(tanggal)
                ORDER BY bulan";
        
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    /**
     * Get Delivery Performance by Zone
     */
    public function get_zone_performance() {
        $sql = "SELECT 
                    c.kota AS zone,
                    COUNT(t.id_transaksi) AS total_deliveries,
                    AVG(c.jarak_km) AS avg_distance,
                    SUM(t.total_rupiah) AS total_revenue,
                    SUM(t.biaya_kirim) AS total_costs
                FROM transaksi_pengiriman t
                INNER JOIN master_customer c ON t.id_customer = c.id_customer
                WHERE MONTH(t.tanggal) = MONTH(GETDATE())
                GROUP BY c.kota
                ORDER BY total_revenue DESC";
        
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    /**
     * Get Recent Transactions for Sales Dashboard (using transaksi_pengiriman)
     */
    public function get_recent_transactions($limit = 10) {
        $sql = "SELECT TOP (?) 
                    id_transaksi, 
                    tanggal, 
                    customer_name, 
                    no_unit,
                    sm3, 
                    total_rupiah
                FROM transaksi_pengiriman
                ORDER BY tanggal DESC, id_transaksi DESC";
        
        $query = $this->db->query($sql, array($limit));
        return $query->result_array();
    }
    
    /**
     * Get Monthly Revenue Trend for Sales Dashboard (using transaksi_pengiriman)
     */
    public function get_monthly_revenue_trend() {
        $sql = "SELECT 
                    MONTH(tanggal) as bulan,
                    YEAR(tanggal) as tahun,
                    SUM(total_rupiah) as total
                FROM transaksi_pengiriman
                WHERE tanggal >= DATEADD(MONTH, -11, DATEFROMPARTS(YEAR(GETDATE()), MONTH(GETDATE()), 1))
                GROUP BY YEAR(tanggal), MONTH(tanggal)
                ORDER BY YEAR(tanggal), MONTH(tanggal)";
        
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    /**
     * Get Daily Revenue Trend for Sales Dashboard (using transaksi_pengiriman)
     */
    public function get_daily_revenue_trend() {
        $sql = "SELECT 
                    CAST(tanggal AS DATE) as tanggal,
                    SUM(total_rupiah) as total
                FROM transaksi_pengiriman
                WHERE tanggal >= DATEADD(DAY, -6, CAST(GETDATE() AS DATE))
                GROUP BY CAST(tanggal AS DATE)
                ORDER BY tanggal";
        
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    /**
     * Get SM3 and Transaction Trend for Sales Dashboard (using transaksi_pengiriman)
     */
    public function get_sm3_and_transaction_trend() {
        $sql = "SELECT 
                    MONTH(tanggal) as bulan,
                    SUM(sm3) as total_sm3,
                    COUNT(*) as total_transaksi
                FROM transaksi_pengiriman
                WHERE tanggal >= DATEADD(MONTH, -11, DATEFROMPARTS(YEAR(GETDATE()), MONTH(GETDATE()), 1))
                GROUP BY MONTH(tanggal)
                ORDER BY MONTH(tanggal)";
        
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    /**
     * Get Customer Trend for Sales Dashboard (using transaksi_pengiriman)
     */
    public function get_customer_trend() {
        $sql = "SELECT 
                    MONTH(tanggal) as bulan,
                    COUNT(DISTINCT customer_name) as total_customers
                FROM transaksi_pengiriman
                WHERE tanggal >= DATEADD(MONTH, -4, GETDATE())
                GROUP BY MONTH(tanggal)
                ORDER BY MONTH(tanggal)";
        
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    // =====================================================
    // DASHBOARD PREDICTIVE JADWAL METHODS
    // =====================================================
    
    /**
     * Get Jadwal Statistics
     */
    public function get_jadwal_stats() {
        $sql = "SELECT 
                    (SELECT COUNT(*) FROM jadwal_pengiriman WHERE CAST(tanggal_rencana AS DATE) = CAST(GETDATE() AS DATE)) AS jadwal_hari_ini,
                    (SELECT COUNT(*) FROM jadwal_pengiriman WHERE tanggal_rencana >= GETDATE() AND tanggal_rencana < DATEADD(DAY, 7, GETDATE())) AS jadwal_minggu_ini,
                    (SELECT COUNT(*) FROM jadwal_pengiriman WHERE status = 'CANCELLED' OR (tanggal_aktual_kirim IS NOT NULL AND tanggal_aktual_kirim > tanggal_rencana)) AS total_terlambat,
                    (SELECT COUNT(*) FROM jadwal_pengiriman WHERE status = 'COMPLETED' AND tanggal_aktual_kirim IS NOT NULL AND tanggal_aktual_kirim <= tanggal_rencana) AS total_ontime,
                    (SELECT ISNULL(SUM(jumlah_unit_dibutuhkan), 0) FROM jadwal_pengiriman WHERE CAST(tanggal_rencana AS DATE) = CAST(GETDATE() AS DATE)) AS kereta_dibutuhkan_hari_ini,
                    (SELECT COUNT(*) FROM stock_kereta_customer WHERE status = 'Available') AS kereta_available";
        
        $query = $this->db->query($sql);
        return $query->row_array();
    }
    
    /**
     * Get Jadwal Timeline (7 hari ke depan)
     */
    public function get_jadwal_timeline($days = 7) {
        $sql = "SELECT 
                    j.id_jadwal,
                    j.tanggal_rencana,
                    j.jam_rencana,
                    c.nama_customer,
                    c.kota AS zona,
                    c.jarak_km,
                    j.jumlah_unit_dibutuhkan,
                    j.estimasi_sm3 AS target_kirim_sm3,
                    j.no_unit,
                    j.status,
                    CASE 
                        WHEN j.status = 'CANCELLED' OR (j.tanggal_aktual_kirim IS NOT NULL AND j.tanggal_aktual_kirim > j.tanggal_rencana) THEN 'danger'
                        WHEN DATEDIFF(HOUR, GETDATE(), j.tanggal_rencana) < 24 THEN 'warning'
                        ELSE 'success'
                    END AS status_color
                FROM jadwal_pengiriman j
                INNER JOIN master_customer c ON j.id_customer = c.id_customer
                WHERE j.tanggal_rencana >= CAST(GETDATE() AS DATE)
                    AND j.tanggal_rencana < DATEADD(DAY, ?, CAST(GETDATE() AS DATE))
                ORDER BY j.tanggal_rencana, j.jam_rencana";
        
        $query = $this->db->query($sql, array($days));
        return $query->result_array();
    }
    
    /**
     * Get Volume vs Capacity Chart Data
     */
    public function get_volume_vs_capacity() {
        $sql = "SELECT 
                    CAST(j.tanggal_rencana AS DATE) AS tanggal,
                    SUM(j.jumlah_unit_dibutuhkan) AS volume_dibutuhkan,
                    (SELECT COUNT(*) FROM stock_kereta_customer WHERE status = 'Available') AS kapasitas_tersedia
                FROM jadwal_pengiriman j
                WHERE j.tanggal_rencana >= CAST(GETDATE() AS DATE)
                    AND j.tanggal_rencana < DATEADD(DAY, 7, CAST(GETDATE() AS DATE))
                GROUP BY CAST(j.tanggal_rencana AS DATE)
                ORDER BY tanggal";
        
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    /**
     * Get High Risk Zones
     */
    public function get_high_risk_zones() {
        $sql = "SELECT TOP 5
                    c.kota AS zona,
                    COUNT(j.id_jadwal) AS total_jadwal,
                    SUM(CASE WHEN j.status = 'CANCELLED' OR (j.tanggal_aktual_kirim IS NOT NULL AND j.tanggal_aktual_kirim > j.tanggal_rencana) THEN 1 ELSE 0 END) AS jumlah_terlambat,
                    CAST(SUM(CASE WHEN j.status = 'CANCELLED' OR (j.tanggal_aktual_kirim IS NOT NULL AND j.tanggal_aktual_kirim > j.tanggal_rencana) THEN 1 ELSE 0 END) * 100.0 / NULLIF(COUNT(j.id_jadwal), 0) AS DECIMAL(5,2)) AS persentase_delay,
                    c.jarak_km
                FROM jadwal_pengiriman j
                INNER JOIN master_customer c ON j.id_customer = c.id_customer
                WHERE j.tanggal_rencana >= DATEADD(MONTH, -1, GETDATE())
                GROUP BY c.kota, c.jarak_km
                HAVING SUM(CASE WHEN j.status = 'CANCELLED' OR (j.tanggal_aktual_kirim IS NOT NULL AND j.tanggal_aktual_kirim > j.tanggal_rencana) THEN 1 ELSE 0 END) > 0
                ORDER BY persentase_delay DESC, total_jadwal DESC";
        
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    /**
     * Get Today's Delivery Targets
     */
    public function get_todays_delivery_targets() {
        $sql = "SELECT 
                    j.id_jadwal,
                    c.nama_customer,
                    c.kota AS zona,
                    j.estimasi_sm3 AS target_kirim_sm3,
                    j.jumlah_unit_dibutuhkan,
                    j.jam_rencana,
                    j.no_unit,
                    j.status,
                    c.jarak_km,
                    CASE 
                        WHEN c.jarak_km > 100 THEN 'Jauh'
                        WHEN c.jarak_km > 50 THEN 'Sedang'
                        ELSE 'Dekat'
                    END AS kategori_jarak
                FROM jadwal_pengiriman j
                INNER JOIN master_customer c ON j.id_customer = c.id_customer
                WHERE CAST(j.tanggal_rencana AS DATE) = CAST(GETDATE() AS DATE)
                ORDER BY j.jam_rencana";
        
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    // =====================================================
    // DASHBOARD EARLY WARNING METHODS
    // =====================================================
    
    /**
     * Get Realtime Transactions (today)
     */
    public function get_realtime_transactions() {
        $sql = "SELECT TOP 10
                    t.id_transaksi,
                    t.nomor_transaksi,
                    t.tanggal,
                    t.customer_name,
                    t.no_unit,
                    t.sm3,
                    t.total_rupiah,
                    t.status_pengiriman
                FROM transaksi_pengiriman t
                WHERE CAST(t.tanggal AS DATE) = CAST(GETDATE() AS DATE)
                ORDER BY t.tanggal DESC";
        
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    /**
     * Get Transaction Count Today
     */
    public function get_transaction_count_today() {
        $sql = "SELECT COUNT(*) AS total FROM transaksi_pengiriman WHERE CAST(tanggal AS DATE) = CAST(GETDATE() AS DATE)";
        $query = $this->db->query($sql);
        $result = $query->row_array();
        return $result['total'];
    }
    
    /**
     * Get Transaction Count This Week
     */
    public function get_transaction_count_week() {
        $sql = "SELECT COUNT(*) AS total FROM transaksi_pengiriman 
                WHERE tanggal >= DATEADD(DAY, -7, GETDATE())";
        $query = $this->db->query($sql);
        $result = $query->row_array();
        return $result['total'];
    }
    
    /**
     * Get Transaction Count This Month
     */
    public function get_transaction_count_month() {
        $sql = "SELECT COUNT(*) AS total FROM transaksi_pengiriman 
                WHERE MONTH(tanggal) = MONTH(GETDATE()) AND YEAR(tanggal) = YEAR(GETDATE())";
        $query = $this->db->query($sql);
        $result = $query->row_array();
        return $result['total'];
    }
    
    /**
     * Get Revenue per Customer (Top N)
     */
    public function get_revenue_per_customer($limit = 10) {
        $sql = "SELECT TOP (?)
                    customer_name,
                    COUNT(*) AS total_transaksi,
                    SUM(sm3) AS total_sm3,
                    SUM(total_rupiah) AS total_revenue
                FROM transaksi_pengiriman
                WHERE MONTH(tanggal) = MONTH(GETDATE()) AND YEAR(tanggal) = YEAR(GETDATE())
                GROUP BY customer_name
                ORDER BY total_revenue DESC";
        
        $query = $this->db->query($sql, array($limit));
        return $query->result_array();
    }
    
    /**
     * Get Total Revenue This Month
     */
    public function get_total_revenue() {
        $sql = "SELECT ISNULL(SUM(total_rupiah), 0) AS total 
                FROM transaksi_pengiriman 
                WHERE MONTH(tanggal) = MONTH(GETDATE()) AND YEAR(tanggal) = YEAR(GETDATE())";
        $query = $this->db->query($sql);
        $result = $query->row_array();
        return $result['total'];
    }
    
    /**
     * Get Biaya Pengiriman Analysis (Jarak x Rp 6.000)
     */
    public function get_biaya_pengiriman_analysis() {
        $sql = "SELECT TOP 10
                    c.nama_customer,
                    c.kota,
                    c.jarak_km,
                    COUNT(t.id_transaksi) AS total_pengiriman,
                    (c.jarak_km * 6000) AS biaya_per_trip,
                    (COUNT(t.id_transaksi) * c.jarak_km * 6000) AS total_biaya_estimated
                FROM master_customer c
                LEFT JOIN transaksi_pengiriman t ON c.nama_customer = t.customer_name
                WHERE MONTH(t.tanggal) = MONTH(GETDATE()) AND YEAR(t.tanggal) = YEAR(GETDATE())
                GROUP BY c.nama_customer, c.kota, c.jarak_km
                ORDER BY total_biaya_estimated DESC";
        
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    /**
     * Get Total Biaya Estimated This Month
     */
    public function get_total_biaya_estimated() {
        $sql = "SELECT 
                    SUM(c.jarak_km * 6000) AS total_biaya
                FROM transaksi_pengiriman t
                INNER JOIN master_customer c ON t.customer_name = c.nama_customer
                WHERE MONTH(t.tanggal) = MONTH(GETDATE()) AND YEAR(t.tanggal) = YEAR(GETDATE())";
        
        $query = $this->db->query($sql);
        $result = $query->row_array();
        return $result['total_biaya'] ?? 0;
    }
    
    /**
     * Get Late Deliveries
     */
    public function get_late_deliveries() {
        $sql = "SELECT COUNT(*) AS total 
                FROM jadwal_pengiriman 
                WHERE status = 'CANCELLED' 
                   OR (tanggal_aktual_kirim IS NOT NULL AND tanggal_aktual_kirim > tanggal_rencana)";
        $query = $this->db->query($sql);
        $result = $query->row_array();
        return $result['total'];
    }
    
    /**
     * Get Low Revenue Customers (this month vs last month)
     */
    public function get_low_revenue_customers() {
        $sql = "SELECT COUNT(*) AS total FROM (
                    SELECT customer_name
                    FROM transaksi_pengiriman
                    WHERE MONTH(tanggal) = MONTH(GETDATE())
                    GROUP BY customer_name
                    HAVING SUM(total_rupiah) < (
                        SELECT AVG(revenue) FROM (
                            SELECT SUM(total_rupiah) AS revenue
                            FROM transaksi_pengiriman
                            WHERE MONTH(tanggal) = MONTH(DATEADD(MONTH, -1, GETDATE()))
                            GROUP BY customer_name
                        ) sub
                    )
                ) AS low_revenue";
        
        $query = $this->db->query($sql);
        $result = $query->row_array();
        return $result['total'];
    }
    
    /**
     * Get High Cost Routes (jarak > 100km)
     */
    public function get_high_cost_routes() {
        $sql = "SELECT COUNT(*) AS total 
                FROM master_customer 
                WHERE jarak_km > 100 AND is_active = 1";
        
        $query = $this->db->query($sql);
        $result = $query->row_array();
        return $result['total'];
    }
    
    /**
     * Get Revenue Trend Weekly (7 hari terakhir)
     */
    public function get_revenue_trend_weekly() {
        $sql = "SELECT 
                    CAST(tanggal AS DATE) AS tanggal,
                    SUM(total_rupiah) AS revenue
                FROM transaksi_pengiriman
                WHERE tanggal >= DATEADD(DAY, -7, GETDATE())
                GROUP BY CAST(tanggal AS DATE)
                ORDER BY tanggal";
        
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    /**
     * Get Biaya Trend Weekly (7 hari terakhir)
     */
    public function get_biaya_trend_weekly() {
        $sql = "SELECT 
                    CAST(t.tanggal AS DATE) AS tanggal,
                    SUM(c.jarak_km * 6000) AS biaya
                FROM transaksi_pengiriman t
                INNER JOIN master_customer c ON t.customer_name = c.nama_customer
                WHERE t.tanggal >= DATEADD(DAY, -7, GETDATE())
                GROUP BY CAST(t.tanggal AS DATE)
                ORDER BY tanggal";
        
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    // =====================================================
    // DASHBOARD STOCK KERETA METHODS
    // =====================================================
    
    /**
     * Get Total Kereta
     */
    public function get_total_kereta() {
        $sql = "SELECT COUNT(*) AS total FROM stock_kereta_customer";
        $query = $this->db->query($sql);
        $result = $query->row_array();
        return $result['total'];
    }
    
    /**
     * Get Available Kereta
     */
    public function get_available_kereta() {
        $sql = "SELECT COUNT(*) AS total FROM stock_kereta_customer WHERE status = 'Available'";
        $query = $this->db->query($sql);
        $result = $query->row_array();
        return $result['total'];
    }
    
    /**
     * Get In Use Kereta
     */
    public function get_in_use_kereta() {
        $sql = "SELECT COUNT(*) AS total FROM stock_kereta_customer WHERE status = 'In Use'";
        $query = $this->db->query($sql);
        $result = $query->row_array();
        return $result['total'];
    }
    
    /**
     * Get Maintenance Kereta
     */
    public function get_maintenance_kereta() {
        $sql = "SELECT COUNT(*) AS total FROM stock_kereta_customer WHERE status = 'Maintenance'";
        $query = $this->db->query($sql);
        $result = $query->row_array();
        return $result['total'];
    }
    
    /**
     * Get Stock vs Need per Customer
     */
    public function get_stock_vs_need_per_customer() {
        $sql = "SELECT 
                    c.nama_customer,
                    c.kota,
                    ISNULL(s.total_stock, 0) AS stock_available,
                    ISNULL(j.kereta_needed, 0) AS kereta_needed,
                    CASE 
                        WHEN ISNULL(s.total_stock, 0) >= ISNULL(j.kereta_needed, 0) THEN 'Cukup'
                        ELSE 'Kurang'
                    END AS status
                FROM master_customer c
                LEFT JOIN (
                    SELECT id_customer, COUNT(*) AS total_stock
                    FROM stock_kereta_customer
                    WHERE status = 'Available'
                    GROUP BY id_customer
                ) s ON c.id_customer = s.id_customer
                LEFT JOIN (
                    SELECT id_customer, SUM(jumlah_unit_dibutuhkan) AS kereta_needed
                    FROM jadwal_pengiriman
                    WHERE CAST(tanggal_rencana AS DATE) = CAST(GETDATE() AS DATE)
                    GROUP BY id_customer
                ) j ON c.id_customer = j.id_customer
                WHERE c.is_active = 1
                ORDER BY c.nama_customer";
        
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    /**
     * Get Alokasi Kereta per Customer
     */
    public function get_alokasi_kereta_per_customer() {
        $sql = "SELECT 
                    c.nama_customer,
                    COUNT(s.id_stock) AS total_kereta,
                    SUM(CASE WHEN s.status = 'Available' THEN 1 ELSE 0 END) AS available,
                    SUM(CASE WHEN s.status = 'In Use' THEN 1 ELSE 0 END) AS in_use,
                    SUM(CASE WHEN s.status = 'Maintenance' THEN 1 ELSE 0 END) AS maintenance
                FROM master_customer c
                LEFT JOIN stock_kereta_customer s ON c.id_customer = s.id_customer
                WHERE c.is_active = 1
                GROUP BY c.nama_customer
                HAVING COUNT(s.id_stock) > 0
                ORDER BY total_kereta DESC";
        
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    /**
     * Get Insufficient Stock Customers
     */
    public function get_insufficient_stock_customers() {
        $sql = "SELECT 
                    c.nama_customer,
                    c.kota,
                    ISNULL(s.total_stock, 0) AS stock_available,
                    j.kereta_needed,
                    (j.kereta_needed - ISNULL(s.total_stock, 0)) AS kekurangan
                FROM master_customer c
                INNER JOIN (
                    SELECT id_customer, SUM(jumlah_unit_dibutuhkan) AS kereta_needed
                    FROM jadwal_pengiriman
                    WHERE CAST(tanggal_rencana AS DATE) = CAST(GETDATE() AS DATE)
                    GROUP BY id_customer
                ) j ON c.id_customer = j.id_customer
                LEFT JOIN (
                    SELECT id_customer, COUNT(*) AS total_stock
                    FROM stock_kereta_customer
                    WHERE status = 'Available'
                    GROUP BY id_customer
                ) s ON c.id_customer = s.id_customer
                WHERE ISNULL(s.total_stock, 0) < j.kereta_needed
                ORDER BY kekurangan DESC";
        
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    /**
     * Get Stock Movement Chart (7 hari terakhir)
     */
    public function get_stock_movement_chart($days = 7) {
        // Simplified: Return dummy data for now
        // In production, you would track stock changes in a log table
        $sql = "SELECT 
                    CAST(DATEADD(DAY, -number, GETDATE()) AS DATE) AS tanggal,
                    (SELECT COUNT(*) FROM stock_kereta_customer WHERE status = 'Available') AS available,
                    (SELECT COUNT(*) FROM stock_kereta_customer WHERE status = 'In Use') AS in_use
                FROM master..spt_values
                WHERE type = 'P' AND number < ?
                ORDER BY tanggal";
        
        $query = $this->db->query($sql, array($days));
        return $query->result_array();
    }
    
    /**
     * Get Stock by Customer Chart
     */
    public function get_stock_by_customer_chart() {
        $sql = "SELECT TOP 10
                    c.nama_customer,
                    COUNT(s.id_stock) AS total_stock
                FROM master_customer c
                LEFT JOIN stock_kereta_customer s ON c.id_customer = s.id_customer
                WHERE c.is_active = 1
                GROUP BY c.nama_customer
                HAVING COUNT(s.id_stock) > 0
                ORDER BY total_stock DESC";
        
        $query = $this->db->query($sql);
        return $query->result_array();
    }
}

