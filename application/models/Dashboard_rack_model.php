<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Model untuk Dashboard Rack Cradle System
 */
class Dashboard_model extends CI_Model {
    
    /**
     * Get dashboard statistics via stored procedure
     */
    public function get_dashboard_stats($tanggal = null) {
        try {
            if ($tanggal === null) {
                $tanggal = date('Y-m-d');
            }
            
            $sql = "EXEC sp_get_dashboard_stats @tanggal = ?";
            $query = $this->db->query($sql, [$tanggal]);
            
            if ($query) {
                return $query->row_array();
            }
            
            // Fallback if stored procedure fails
            return [
                'total_pengiriman_hari_ini' => 0,
                'total_sm3_hari_ini' => 0,
                'zona_aktif' => 0,
                'on_time_rate' => 100,
                'rack_tersedia' => 0,
                'rack_filling' => 0,
                'rack_on_delivery' => 0,
                'rack_di_customer' => 0
            ];
            
        } catch (Exception $e) {
            log_message('error', 'Error get_dashboard_stats: ' . $e->getMessage());
            return [];
        }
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
                    c.zona,
                    COUNT(DISTINCT t.id_customer) as jumlah_customer,
                    COUNT(t.id_transaksi) as jumlah_pengiriman,
                    SUM(t.volume_sm3_final) as total_sm3,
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
        $sql = "SELECT 
                    c.id_customer,
                    c.nama_customer,
                    c.token_aging,
                    COUNT(i.id_invoice) as jumlah_invoice_unpaid,
                    SUM(i.sisa_piutang) as total_outstanding
                FROM master_customer c
                LEFT JOIN invoice_bulanan i ON c.id_customer = i.id_customer 
                    AND i.status_payment != 'PAID' 
                    AND i.sisa_piutang > 0
                WHERE c.token_aging IN ('TUNGGAK1', 'TUNGGAK2')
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
                    c.zona,
                    c.target_contract_vol,
                    COUNT(t.id_transaksi) as jumlah_pengiriman,
                    SUM(t.volume_sm3_final) as total_sm3,
                    SUM(t.total_biaya) as total_revenue
                FROM master_customer c
                LEFT JOIN transaksi_pengiriman t ON c.id_customer = t.id_customer
                    AND MONTH(t.tanggal) = ?
                    AND YEAR(t.tanggal) = ?
                    AND t.status_pengiriman = 'DELIVERED'
                WHERE c.is_active = 1
                GROUP BY c.id_customer, c.nama_customer, c.zona, c.target_contract_vol
                ORDER BY total_sm3 DESC
                OFFSET 0 ROWS FETCH NEXT ? ROWS ONLY";
        
        $query = $this->db->query($sql, [$bulan, $tahun, $limit]);
        return $query->result_array();
    }
    
    /**
     * Get volume trend (7 hari terakhir)
     */
    public function get_volume_trend_weekly() {
        $sql = "SELECT 
                    CAST(tanggal AS DATE) as tanggal,
                    COUNT(*) as jumlah_pengiriman,
                    SUM(volume_sm3_final) as total_sm3
                FROM transaksi_pengiriman
                WHERE tanggal >= DATEADD(DAY, -7, GETDATE())
                AND status_pengiriman = 'DELIVERED'
                GROUP BY CAST(tanggal AS DATE)
                ORDER BY tanggal ASC";
        
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    /**
     * Get revenue trend (bulan ini vs bulan lalu)
     */
    public function get_revenue_trend() {
        $sql = "SELECT 
                    YEAR(tanggal) as tahun,
                    MONTH(tanggal) as bulan,
                    COUNT(*) as jumlah_pengiriman,
                    SUM(volume_sm3_final) as total_sm3,
                    SUM(total_biaya) as total_revenue
                FROM transaksi_pengiriman
                WHERE tanggal >= DATEADD(MONTH, -2, GETDATE())
                AND status_pengiriman = 'DELIVERED'
                GROUP BY YEAR(tanggal), MONTH(tanggal)
                ORDER BY tahun DESC, bulan DESC";
        
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    /**
     * Get kontrak compliance summary
     */
    public function get_kontrak_compliance() {
        $bulan = date('n');
        $tahun = date('Y');
        
        $sql = "SELECT 
                    c.id_customer,
                    c.nama_customer,
                    c.min_contract_vol,
                    c.max_contract_vol,
                    c.target_contract_vol,
                    ISNULL(SUM(t.volume_sm3_final), 0) as total_sm3_terkirim,
                    CASE 
                        WHEN ISNULL(SUM(t.volume_sm3_final), 0) < c.min_contract_vol THEN 'UNDER'
                        WHEN ISNULL(SUM(t.volume_sm3_final), 0) > c.max_contract_vol THEN 'OVER'
                        ELSE 'ON_TARGET'
                    END as status_kontrak,
                    CASE 
                        WHEN c.target_contract_vol > 0 
                        THEN (ISNULL(SUM(t.volume_sm3_final), 0) / c.target_contract_vol) * 100 
                        ELSE 0 
                    END as persentase_pencapaian
                FROM master_customer c
                LEFT JOIN transaksi_pengiriman t ON c.id_customer = t.id_customer
                    AND MONTH(t.tanggal) = ?
                    AND YEAR(t.tanggal) = ?
                    AND t.status_pengiriman = 'DELIVERED'
                WHERE c.is_active = 1
                AND c.min_contract_vol > 0
                GROUP BY c.id_customer, c.nama_customer, c.min_contract_vol, c.max_contract_vol, c.target_contract_vol
                ORDER BY persentase_pencapaian DESC";
        
        $query = $this->db->query($sql, [$bulan, $tahun]);
        return $query->result_array();
    }
    
    /**
     * Get alert: customer yang belum menerima pengiriman minggu ini
     */
    public function get_customer_no_delivery_alert() {
        $sql = "SELECT 
                    c.id_customer,
                    c.nama_customer,
                    c.zona,
                    c.token_aging,
                    MAX(t.tanggal) as pengiriman_terakhir,
                    DATEDIFF(DAY, MAX(t.tanggal), GETDATE()) as hari_sejak_pengiriman_terakhir
                FROM master_customer c
                LEFT JOIN transaksi_pengiriman t ON c.id_customer = t.id_customer
                WHERE c.is_active = 1
                GROUP BY c.id_customer, c.nama_customer, c.zona, c.token_aging
                HAVING MAX(t.tanggal) < DATEADD(DAY, -7, GETDATE()) 
                    OR MAX(t.tanggal) IS NULL
                ORDER BY hari_sejak_pengiriman_terakhir DESC";
        
        $query = $this->db->query($sql);
        return $query->result_array();
    }
}
