<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Monitoring_model extends CI_Model {
    
    /**
     * Get Monitoring Summary
     */
    public function get_monitoring_summary() {
          $sql = "SELECT 
                          -- Active Deliveries
                          (SELECT COUNT(*) FROM transaksi_pengiriman 
                            WHERE status_pengiriman IN ('ON_DELIVERY', 'SCHEDULED')) AS total_active_deliveries,
                    
                          -- Tabung Siluman (> 30 days)
                          (SELECT COUNT(*) FROM transaksi_pengiriman 
                            WHERE status_pengiriman IN ('ON_DELIVERY', 'SCHEDULED')
                              AND DATEDIFF(DAY, tanggal, GETDATE()) > 30) AS tabung_siluman_count,
                    
                          -- Customers at Risk (kontrak < 80%)
                          (SELECT COUNT(DISTINCT l.id_customer) 
                            FROM log_volume_bulanan l
                            WHERE YEAR(l.periode_bulan) = YEAR(GETDATE())
                              AND MONTH(l.periode_bulan) = MONTH(GETDATE())
                              AND l.fulfillment_percentage < 80) AS customers_at_risk,
                    
                          -- Critical Alerts
                          (SELECT COUNT(*) FROM alert_system 
                            WHERE status_alert = 'ACTIVE' AND alert_level = 'CRITICAL') AS critical_alerts,
                    
                          -- Warning Alerts
                          (SELECT COUNT(*) FROM alert_system 
                            WHERE status_alert = 'ACTIVE' AND alert_level = 'WARNING') AS warning_alerts,
                    
                          -- Average Delivery Time (days)
                          (SELECT AVG(DATEDIFF(DAY, tanggal, tanggal_serah_terima))
                            FROM transaksi_pengiriman
                            WHERE status_pengiriman = 'DELIVERED'
                              AND tanggal >= DATEADD(MONTH, -1, GETDATE())) AS avg_delivery_days,
                    
                          -- On-Time Rate (last 30 days)
                          (SELECT CASE 
                                WHEN COUNT(*) = 0 THEN 100.0
                                ELSE CAST(SUM(CASE WHEN DATEDIFF(DAY, tanggal, ISNULL(tanggal_serah_terima, GETDATE())) <= 7 THEN 1 ELSE 0 END) * 100.0 / COUNT(*) AS DECIMAL(5,2))
                            END FROM transaksi_pengiriman 
                            WHERE tanggal >= DATEADD(DAY, -30, GETDATE())) AS on_time_rate";
        
        $query = $this->db->query($sql);
        return $query->row_array();
    }
    
    /**
     * Get Active Deliveries with Risk Scoring
     */
    public function get_active_deliveries_with_risk() {
        $sql = "SELECT 
                t.id_transaksi,
                t.nomor_transaksi,
                t.tanggal,
                t.jam_kirim,
                c.nama_customer,
                    c.zona,
                    c.token_aging,
                    t.no_rack,
                    r.jenis_rack,
                    t.volume_sm3_final,
                    t.tekanan_serah_terima,
                    DATEDIFF(DAY, t.tanggal, GETDATE()) AS days_at_customer,
                    -- Risk Scoring
                    CASE 
                        WHEN DATEDIFF(DAY, t.tanggal, GETDATE()) > 60 THEN 100
                        WHEN DATEDIFF(DAY, t.tanggal, GETDATE()) > 45 THEN 80
                        WHEN DATEDIFF(DAY, t.tanggal, GETDATE()) > 30 THEN 60
                        WHEN DATEDIFF(DAY, t.tanggal, GETDATE()) > 14 THEN 40
                        WHEN DATEDIFF(DAY, t.tanggal, GETDATE()) > 7 THEN 20
                        ELSE 10
                    END AS risk_score,
                    CASE 
                        WHEN DATEDIFF(DAY, t.tanggal, GETDATE()) > 60 THEN 'CRITICAL'
                        WHEN DATEDIFF(DAY, t.tanggal, GETDATE()) > 45 THEN 'HIGH'
                        WHEN DATEDIFF(DAY, t.tanggal, GETDATE()) > 30 THEN 'MEDIUM'
                        WHEN DATEDIFF(DAY, t.tanggal, GETDATE()) > 14 THEN 'LOW'
                        ELSE 'NORMAL'
                    END AS risk_level,
                    -- Potential Revenue Loss
                    (t.volume_sm3_final * c.harga_per_sm3) AS potential_revenue,
                    c.pic,
                    c.telpon_fax
                FROM transaksi_pengiriman t
                INNER JOIN master_customer c ON t.id_customer = c.id_customer
                LEFT JOIN master_rack r ON t.id_rack = r.id_rack
                WHERE t.status_pengiriman IN ('ON_DELIVERY', 'SCHEDULED')
                ORDER BY risk_score DESC, days_at_customer DESC";
        
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    /**
     * Get Rack Summary
     */
    public function get_rack_summary() {
        $sql = "SELECT 
                    status_rack,
                    COUNT(*) AS jumlah,
                    SUM(CASE WHEN jenis_rack = 'RR' THEN 1 ELSE 0 END) AS jumlah_rr,
                    SUM(CASE WHEN jenis_rack = 'RC' THEN 1 ELSE 0 END) AS jumlah_rc,
                    AVG(CASE WHEN status_rack = 'FILLING' THEN tekanan_terakhir ELSE NULL END) AS avg_pressure
                FROM master_rack
                WHERE is_active = 1
                GROUP BY status_rack";
        
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    /**
     * Get All Racks with Current Status
     */
    public function get_all_racks_with_status() {
        $sql = "SELECT 
                    r.id_rack,
                    r.no_rack,
                    r.jenis_rack,
                    r.kapasitas_m3,
                    r.status_rack,
                    r.tekanan_terakhir,
                    r.tanggal_filling_terakhir,
                    r.volume_sm3_estimated,
                    -- Current location/transaction
                    t.nomor_transaksi,
                    t.tanggal AS tanggal_transaksi,
                    c.nama_customer AS current_customer,
                    c.zona AS current_zona,
                    DATEDIFF(DAY, t.tanggal, GETDATE()) AS days_at_location,
                    -- Last status change
                    (SELECT TOP 1 tanggal_perubahan 
                     FROM rack_status_log 
                     WHERE id_rack = r.id_rack 
                     ORDER BY tanggal_perubahan DESC) AS last_status_change
                FROM master_rack r
                LEFT JOIN transaksi_pengiriman t ON r.id_rack = t.id_rack 
                    AND t.status_pengiriman IN ('ON_DELIVERY', 'SCHEDULED')
                LEFT JOIN master_customer c ON t.id_customer = c.id_customer
                WHERE r.is_active = 1
                ORDER BY r.status_rack, r.no_rack";
        
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    /**
     * Get Delivery Predictions
     */
    public function get_delivery_predictions() {
        // Predict which customers will need delivery soon based on:
        // - Historical consumption patterns
        // - Current volume fulfillment
        // - Days remaining in month
        
        $sql = "SELECT 
                    c.id_customer,
                    c.nama_customer,
                    c.zona,
                    c.min_contract_vol,
                    c.target_contract_vol,
                    -- Current month data
                    ISNULL(l.delivered_volume, 0) AS delivered_this_month,
                    c.min_contract_vol - ISNULL(l.delivered_volume, 0) AS remaining_volume,
                    DATEDIFF(DAY, GETDATE(), EOMONTH(GETDATE())) AS days_remaining,
                    -- Calculate daily rate needed
                    CASE 
                        WHEN DATEDIFF(DAY, GETDATE(), EOMONTH(GETDATE())) > 0 THEN
                            (c.min_contract_vol - ISNULL(l.delivered_volume, 0)) / DATEDIFF(DAY, GETDATE(), EOMONTH(GETDATE()))
                        ELSE 0
                    END AS daily_volume_needed,
                    -- Historical average (last 3 months)
                    (SELECT AVG(delivered_volume) / 30.0
                     FROM log_volume_bulanan
                     WHERE id_customer = c.id_customer
                       AND periode_bulan >= DATEADD(MONTH, -3, DATEFROMPARTS(YEAR(GETDATE()), MONTH(GETDATE()), 1))
                       AND periode_bulan < DATEFROMPARTS(YEAR(GETDATE()), MONTH(GETDATE()), 1)) AS historical_daily_avg,
                    -- Racks needed to fulfill
                    CEILING((c.min_contract_vol - ISNULL(l.delivered_volume, 0)) / 
                        CASE c.kereta 
                            WHEN 'RR' THEN 28.8
                            WHEN 'RC' THEN 19.2
                            ELSE 25.0
                        END) AS racks_needed,
                    -- Prediction status
                    CASE 
                        WHEN ISNULL(l.delivered_volume, 0) >= c.min_contract_vol THEN 'FULFILLED'
                        WHEN (c.min_contract_vol - ISNULL(l.delivered_volume, 0)) / 
                             NULLIF(DATEDIFF(DAY, GETDATE(), EOMONTH(GETDATE())), 0) > 3.0 THEN 'URGENT'
                        WHEN (c.min_contract_vol - ISNULL(l.delivered_volume, 0)) / 
                             NULLIF(DATEDIFF(DAY, GETDATE(), EOMONTH(GETDATE())), 0) > 1.5 THEN 'PRIORITY'
                        WHEN ISNULL(l.delivered_volume, 0) < c.min_contract_vol * 0.5 THEN 'ATTENTION'
                        ELSE 'ON_TRACK'
                    END AS prediction_status,
                    c.payment_terms,
                    c.token_aging,
                    c.pic,
                    c.telpon_fax
                FROM master_customer c
                LEFT JOIN log_volume_bulanan l ON c.id_customer = l.id_customer 
                    AND l.periode_bulan = DATEFROMPARTS(YEAR(GETDATE()), MONTH(GETDATE()), 1)
                WHERE c.is_active = 1
                  AND c.min_contract_vol > 0
                  AND c.payment_terms = 'POSTPAID'
                  AND ISNULL(l.delivered_volume, 0) < c.min_contract_vol
                ORDER BY prediction_status DESC, remaining_volume DESC";
        
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    /**
     * Get Risk Analysis
     */
    public function get_risk_analysis() {
        $sql = "SELECT 
                    alert_level,
                    COUNT(*) AS total_alerts,
                    COUNT(DISTINCT id_customer) AS customers_affected
                FROM alert_system
                WHERE status_alert = 'ACTIVE'
                GROUP BY alert_level";
        
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    /**
     * Get Contract Fulfillment Status
     */
    public function get_contract_fulfillment_status($bulan) {
        $sql = "SELECT 
                    c.id_customer,
                    c.nama_customer,
                    c.zona,
                    c.payment_terms,
                    c.token_aging,
                    c.min_contract_vol,
                    c.target_contract_vol,
                    c.max_contract_vol,
                    ISNULL(l.delivered_volume, 0) AS delivered_volume,
                    ISNULL(l.fulfillment_percentage, 0) AS fulfillment_percentage,
                    ISNULL(l.status_contract, 'PENDING') AS status_contract,
                    c.min_contract_vol - ISNULL(l.delivered_volume, 0) AS volume_shortfall,
                    (c.min_contract_vol - ISNULL(l.delivered_volume, 0)) * c.harga_per_sm3 AS potential_penalty,
                    c.pic,
                    c.telpon_fax,
                    -- Delivery count
                    (SELECT COUNT(*) FROM transaksi_pengiriman 
                     WHERE id_customer = c.id_customer 
                       AND YEAR(tanggal) = YEAR(?)
                       AND MONTH(tanggal) = MONTH(?)
                       AND status_pengiriman IN ('DELIVERED', 'COMPLETED')) AS delivery_count
                FROM master_customer c
                LEFT JOIN log_volume_bulanan l ON c.id_customer = l.id_customer 
                    AND l.periode_bulan = ?
                WHERE c.is_active = 1
                  AND c.min_contract_vol > 0
                  AND c.payment_terms = 'POSTPAID'
                ORDER BY fulfillment_percentage ASC, volume_shortfall DESC";
        
        $query = $this->db->query($sql, [$bulan, $bulan, $bulan]);
        return $query->result_array();
    }
    
    /**
     * Get Zona Performance
     */
    public function get_zona_performance($bulan) {
        $sql = "SELECT 
                    c.zona,
                    COUNT(DISTINCT c.id_customer) AS total_customers,
                    COUNT(t.id_transaksi) AS total_deliveries,
                    SUM(t.volume_sm3_final) AS total_volume,
                    AVG(DATEDIFF(DAY, t.tanggal, t.tanggal_serah_terima)) AS avg_delivery_days,
                    SUM(t.total_biaya) AS total_revenue,
                    -- On-time percentage
                    CASE 
                        WHEN COUNT(t.id_transaksi) = 0 THEN 100.0
                        ELSE CAST(SUM(CASE WHEN DATEDIFF(DAY, t.tanggal, ISNULL(t.tanggal_serah_terima, GETDATE())) <= 7 THEN 1 ELSE 0 END) * 100.0 / COUNT(t.id_transaksi) AS DECIMAL(5,2))
                    END AS on_time_rate
                FROM master_customer c
                LEFT JOIN transaksi_pengiriman t ON c.id_customer = t.id_customer
                    AND YEAR(t.tanggal) = YEAR(?)
                    AND MONTH(t.tanggal) = MONTH(?)
                WHERE c.is_active = 1
                GROUP BY c.zona
                ORDER BY total_volume DESC";
        
        $query = $this->db->query($sql, [$bulan, $bulan]);
        return $query->result_array();
    }
    
    /**
     * Get Driver Performance
     */
    public function get_driver_performance($bulan) {
        $sql = "SELECT 
                    d.id_driver,
                    d.nama_driver,
                    COUNT(t.id_transaksi) AS total_deliveries,
                    SUM(t.volume_sm3_final) AS total_volume,
                    AVG(DATEDIFF(DAY, t.tanggal, t.tanggal_serah_terima)) AS avg_delivery_days,
                    -- On-time percentage
                    CASE 
                        WHEN COUNT(t.id_transaksi) = 0 THEN 100.0
                        ELSE CAST(SUM(CASE WHEN DATEDIFF(DAY, t.tanggal, ISNULL(t.tanggal_serah_terima, GETDATE())) <= 7 THEN 1 ELSE 0 END) * 100.0 / COUNT(t.id_transaksi) AS DECIMAL(5,2))
                    END AS on_time_rate
                FROM master_driver d
                LEFT JOIN transaksi_pengiriman t ON d.id_driver = t.id_driver
                    AND YEAR(t.tanggal) = YEAR(?)
                    AND MONTH(t.tanggal) = MONTH(?)
                WHERE d.is_active = 1
                GROUP BY d.id_driver, d.nama_driver
                ORDER BY total_deliveries DESC";
        
        $query = $this->db->query($sql, [$bulan, $bulan]);
        return $query->result_array();
    }
    
    /**
     * Get Delivery Performance
     */
    public function get_delivery_performance($filters) {
        $sql = "SELECT 
                    CAST(t.tanggal AS DATE) AS tanggal,
                    COUNT(t.id_transaksi) AS jumlah_pengiriman,
                    SUM(t.volume_sm3_final) AS total_volume,
                    SUM(t.total_biaya) AS total_revenue,
                    AVG(t.volume_sm3_final) AS avg_volume_per_delivery,
                    COUNT(DISTINCT t.id_customer) AS unique_customers,
                    COUNT(DISTINCT c.zona) AS zones_served
                FROM transaksi_pengiriman t
                INNER JOIN master_customer c ON t.id_customer = c.id_customer
                WHERE YEAR(t.tanggal) = YEAR(?)
                  AND MONTH(t.tanggal) = MONTH(?)";
        
        $params = [$filters['bulan'], $filters['bulan']];
        
        if (!empty($filters['zona'])) {
            $sql .= " AND c.zona = ?";
            $params[] = $filters['zona'];
        }
        
        $sql .= " GROUP BY CAST(t.tanggal AS DATE)
                  ORDER BY tanggal";
        
        $query = $this->db->query($sql, $params);
        return $query->result_array();
    }
    
    /**
     * Get Active Alerts
     */
    public function get_active_alerts() {
        $sql = "SELECT 
                    a.id_alert,
                    a.alert_type,
                    a.alert_level,
                    a.alert_title,
                    a.alert_message,
                    a.suggested_action,
                    a.alert_date,
                    c.nama_customer,
                    c.zona,
                    c.pic,
                    c.telpon_fax
                FROM alert_system a
                LEFT JOIN master_customer c ON a.id_customer = c.id_customer
                WHERE a.status_alert = 'ACTIVE'
                ORDER BY 
                    CASE a.alert_level 
                        WHEN 'CRITICAL' THEN 1
                        WHEN 'WARNING' THEN 2
                        WHEN 'INFO' THEN 3
                        ELSE 4
                    END,
                    a.alert_date DESC";
        
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    /**
     * Calculate Delivery Risk for Customer
     */
    public function calculate_delivery_risk($id_customer) {
        $sql = "SELECT 
                    c.id_customer,
                    c.nama_customer,
                    c.token_aging,
                    c.payment_terms,
                    -- Current month fulfillment
                    ISNULL(l.fulfillment_percentage, 0) AS fulfillment_percentage,
                    -- Outstanding amount
                    ISNULL(c.current_outstanding, 0) AS current_outstanding,
                    c.credit_limit,
                    -- Days until month end
                    DATEDIFF(DAY, GETDATE(), EOMONTH(GETDATE())) AS days_remaining,
                    -- Active deliveries count
                    (SELECT COUNT(*) FROM transaksi_pengiriman 
                     WHERE id_customer = c.id_customer 
                       AND status_pengiriman IN ('ON_DELIVERY', 'SCHEDULED')) AS active_deliveries,
                    -- Calculate risk score (0-100)
                    (CASE WHEN c.token_aging = 'TUNGGAK2' THEN 40 
                          WHEN c.token_aging = 'TUNGGAK1' THEN 20 
                          ELSE 0 END) +
                    (CASE WHEN ISNULL(c.current_outstanding, 0) > c.credit_limit THEN 30 ELSE 0 END) +
                    (CASE WHEN ISNULL(l.fulfillment_percentage, 0) < 50 AND DATEDIFF(DAY, GETDATE(), EOMONTH(GETDATE())) < 10 THEN 30
                          WHEN ISNULL(l.fulfillment_percentage, 0) < 70 AND DATEDIFF(DAY, GETDATE(), EOMONTH(GETDATE())) < 5 THEN 20
                          ELSE 0 END) AS risk_score
                FROM master_customer c
                LEFT JOIN log_volume_bulanan l ON c.id_customer = l.id_customer 
                    AND l.periode_bulan = DATEFROMPARTS(YEAR(GETDATE()), MONTH(GETDATE()), 1)
                WHERE c.id_customer = ?";
        
        $query = $this->db->query($sql, [$id_customer]);
        return $query->row_array();
    }
}
