<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaction_model extends CI_Model {
    
    /**
     * Get Active Customers
     */
    public function get_active_customers() {
        $sql = "SELECT 
                    id_customer,
                    nama_customer,
                    zona,
                    alamat,
                    kota,
                    telpon_fax,
                    pic,
                    kereta,
                    payment_terms,
                    token_aging,
                    min_contract_vol,
                    max_contract_vol,
                    target_contract_vol,
                    harga_per_sm3,
                    credit_limit,
                    current_outstanding
                FROM master_customer
                WHERE is_active = 1
                ORDER BY nama_customer";
        
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    /**
     * Get Available Racks (TERSEDIA or FILLING status)
     */
    public function get_available_racks() {
        $sql = "SELECT 
                    id_rack,
                    no_rack,
                    jenis_rack,
                    kapasitas_m3,
                    status_rack,
                    tekanan_terakhir,
                    tanggal_filling_terakhir,
                    volume_sm3_estimated
                FROM master_rack
                WHERE is_active = 1
                  AND status_rack IN ('TERSEDIA', 'FILLING')
                ORDER BY no_rack";
        
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    /**
     * Get Active Drivers
     */
    public function get_active_drivers() {
        $sql = "SELECT 
                    id_driver,
                    nama_driver,
                    no_sim,
                    telpon
                FROM master_driver
                WHERE is_active = 1
                ORDER BY nama_driver";
        
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    /**
     * Get Customer Detail with Contract Info
     */
    public function get_customer_detail($id_customer) {
        $sql = "SELECT 
                    c.*,
                    -- Monthly volume usage
                    ISNULL((SELECT SUM(volume_sm3_final) 
                     FROM transaksi_pengiriman 
                     WHERE id_customer = c.id_customer 
                       AND YEAR(tanggal) = YEAR(GETDATE())
                       AND MONTH(tanggal) = MONTH(GETDATE())
                       AND status_pengiriman IN ('DELIVERED', 'COMPLETED')), 0) AS volume_bulan_ini,
                    -- Outstanding invoices
                    ISNULL((SELECT SUM(sisa_piutang) 
                     FROM invoice_bulanan 
                     WHERE id_customer = c.id_customer 
                       AND status_payment IN ('UNPAID', 'PARTIAL')), 0) AS total_outstanding,
                    -- Active racks at customer
                    ISNULL((SELECT COUNT(*) 
                     FROM transaksi_pengiriman 
                     WHERE id_customer = c.id_customer 
                       AND status_pengiriman IN ('ON_DELIVERY', 'SCHEDULED')), 0) AS racks_at_customer
                FROM master_customer c
                WHERE c.id_customer = ?";
        
        $query = $this->db->query($sql, [$id_customer]);
        return $query->row_array();
    }
    
    /**
     * Get Rack Detail
     */
    public function get_rack_detail($id_rack) {
        $sql = "SELECT 
                    r.*,
                    -- Last transaction
                    (SELECT TOP 1 no_transaksi 
                     FROM transaksi_pengiriman 
                     WHERE id_rack = r.id_rack 
                     ORDER BY tanggal DESC) AS no_transaksi_terakhir,
                    (SELECT TOP 1 tanggal 
                     FROM transaksi_pengiriman 
                     WHERE id_rack = r.id_rack 
                     ORDER BY tanggal DESC) AS tanggal_transaksi_terakhir
                FROM master_rack r
                WHERE r.id_rack = ?";
        
        $query = $this->db->query($sql, [$id_rack]);
        return $query->row_array();
    }
    
    /**
     * Save Pengiriman Transaction
     */
    public function save_pengiriman($data) {
        try {
            $this->db->trans_start();
            
            // Generate No Transaksi
            $no_transaksi = $this->_generate_no_transaksi();
            
            // Get customer data for calculation
            $customer = $this->get_customer_detail($data['id_customer']);
            $rack = $this->get_rack_detail($data['id_rack']);
            
            if (!$customer || !$rack) {
                return ['success' => false, 'message' => 'Customer atau Rack tidak ditemukan'];
            }
            
            // Calculate SM3
            $calculation_mode = strtoupper($customer['kereta']); // RR, RC, FPV
            $sm3_calculation = $this->_calculate_sm3($calculation_mode, $data, $rack);
            
            // Prepare insert data
            $insert_data = array(
                'no_transaksi' => $no_transaksi,
                'tanggal' => $data['tanggal'],
                'id_customer' => $data['id_customer'],
                'id_rack' => $data['id_rack'],
                'no_rack' => $rack['no_rack'],
                'id_kendaraan' => isset($data['id_kendaraan']) ? $data['id_kendaraan'] : null,
                'id_driver' => isset($data['id_driver']) ? $data['id_driver'] : null,
                'jam_kirim' => $data['jam_kirim'],
                'tekanan_serah_terima' => $data['tekanan_kirim'],
                'suhu' => isset($data['suhu_kirim']) ? $data['suhu_kirim'] : 30,
                'volume_sm3_flowmeter' => isset($data['volume_sm3_flowmeter']) ? $data['volume_sm3_flowmeter'] : null,
                'volume_sm3_final' => $sm3_calculation['sm3_final'],
                'sm3' => $sm3_calculation['sm3_final'], // for backward compatibility
                'harga_per_sm3' => $customer['harga_per_sm3'],
                'total_biaya' => $sm3_calculation['sm3_final'] * $customer['harga_per_sm3'],
                'status_pengiriman' => 'ON_DELIVERY',
                'keterangan' => isset($data['keterangan']) ? $data['keterangan'] : '',
                'created_by' => $data['created_by'],
                'created_date' => date('Y-m-d H:i:s')
            );
            
            // Insert transaction
            $this->db->insert('transaksi_pengiriman', $insert_data);
            $id_transaksi = $this->db->insert_id();
            
            // Update rack status to ON_DELIVERY
            $this->db->where('id_rack', $data['id_rack']);
            $this->db->update('master_rack', [
                'status_rack' => 'ON_DELIVERY',
                'updated_date' => date('Y-m-d H:i:s')
            ]);
            
            // Log rack status change
            $this->db->insert('rack_status_log', [
                'id_rack' => $data['id_rack'],
                'status_from' => $rack['status_rack'],
                'status_to' => 'ON_DELIVERY',
                'id_transaksi' => $id_transaksi,
                'keterangan' => 'Pengiriman ke ' . $customer['nama_customer'],
                'created_by' => $data['created_by']
            ]);
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                return ['success' => false, 'message' => 'Gagal menyimpan transaksi'];
            }
            
            return [
                'success' => true,
                'message' => 'Pengiriman berhasil disimpan',
                'no_transaksi' => $no_transaksi,
                'data' => array_merge($insert_data, ['id_transaksi' => $id_transaksi])
            ];
            
        } catch (Exception $e) {
            log_message('error', 'Error save_pengiriman: ' . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
    
    /**
     * Save Pengambilan (Update existing transaction)
     */
    public function save_pengambilan($data) {
        try {
            $this->db->trans_start();
            
            // Get transaction detail
            $transaksi = $this->get_transaction_detail($data['id_transaksi']);
            
            if (!$transaksi) {
                return ['success' => false, 'message' => 'Transaksi tidak ditemukan'];
            }
            
            // Update transaction with pengambilan data
            $update_data = array(
                'tanggal_serah_terima' => $data['tanggal_ambil'],
                'jam_ambil' => isset($data['jam_ambil']) ? $data['jam_ambil'] : null,
                'status_pengiriman' => 'DELIVERED',
                'keterangan' => (isset($data['keterangan_ambil']) ? $data['keterangan_ambil'] : ''),
                'updated_by' => $data['updated_by'],
                'updated_date' => date('Y-m-d H:i:s')
            );
            
            $this->db->where('id_transaksi', $data['id_transaksi']);
            $this->db->update('transaksi_pengiriman', $update_data);
            
            // Update rack status to TERSEDIA (ready for next filling)
            $this->db->where('id_rack', $transaksi['id_rack']);
            $this->db->update('master_rack', [
                'status_rack' => 'TERSEDIA',
                'tekanan_terakhir' => isset($data['tekanan_ambil']) ? $data['tekanan_ambil'] : 0,
                'updated_date' => date('Y-m-d H:i:s')
            ]);
            
            // Log rack status change
            $this->db->insert('rack_status_log', [
                'id_rack' => $transaksi['id_rack'],
                'status_from' => 'DI_CUSTOMER',
                'status_to' => 'TERSEDIA',
                'id_transaksi' => $data['id_transaksi'],
                'keterangan' => 'Pengambilan dari ' . $transaksi['nama_customer'],
                'created_by' => $data['updated_by']
            ]);
            
            // Log volume for monthly tracking
            $this->_log_volume_bulanan($transaksi);
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                return ['success' => false, 'message' => 'Gagal menyimpan pengambilan'];
            }
            
            return [
                'success' => true,
                'message' => 'Pengambilan berhasil disimpan',
                'data' => $update_data
            ];
            
        } catch (Exception $e) {
            log_message('error', 'Error save_pengambilan: ' . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
    
    /**
     * Get Active Deliveries (Racks at customer)
     */
    public function get_active_deliveries() {
        $sql = "SELECT 
                    t.id_transaksi,
                    t.no_transaksi,
                    t.tanggal,
                    t.jam_kirim,
                    c.nama_customer,
                    c.zona,
                    c.alamat,
                    c.telpon_fax,
                    c.pic,
                    t.no_rack,
                    r.jenis_rack,
                    t.volume_sm3_final,
                    t.tekanan_serah_terima,
                    DATEDIFF(DAY, t.tanggal, GETDATE()) AS days_at_customer,
                    CASE 
                        WHEN DATEDIFF(DAY, t.tanggal, GETDATE()) > 30 THEN 'SILUMAN'
                        WHEN DATEDIFF(DAY, t.tanggal, GETDATE()) > 14 THEN 'WARNING'
                        ELSE 'NORMAL'
                    END AS delivery_status
                FROM transaksi_pengiriman t
                INNER JOIN master_customer c ON t.id_customer = c.id_customer
                LEFT JOIN master_rack r ON t.id_rack = r.id_rack
                WHERE t.status_pengiriman IN ('ON_DELIVERY', 'SCHEDULED')
                ORDER BY days_at_customer DESC, t.tanggal ASC";
        
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    /**
     * Get Transaction History with filters
     */
    public function get_transaction_history($filters = array()) {
        $sql = "SELECT 
                    t.id_transaksi,
                    t.no_transaksi,
                    t.tanggal,
                    t.jam_kirim,
                    c.nama_customer,
                    c.zona,
                    t.no_rack,
                    r.jenis_rack,
                    t.volume_sm3_final,
                    t.total_biaya,
                    t.status_pengiriman,
                    t.tanggal_serah_terima,
                    d.nama_driver
                FROM transaksi_pengiriman t
                INNER JOIN master_customer c ON t.id_customer = c.id_customer
                LEFT JOIN master_rack r ON t.id_rack = r.id_rack
                LEFT JOIN master_driver d ON t.id_driver = d.id_driver
                WHERE 1=1";
        
        $params = array();
        
        if (!empty($filters['tanggal_dari'])) {
            $sql .= " AND t.tanggal >= ?";
            $params[] = $filters['tanggal_dari'];
        }
        
        if (!empty($filters['tanggal_sampai'])) {
            $sql .= " AND t.tanggal <= ?";
            $params[] = $filters['tanggal_sampai'];
        }
        
        if (!empty($filters['id_customer'])) {
            $sql .= " AND t.id_customer = ?";
            $params[] = $filters['id_customer'];
        }
        
        if (!empty($filters['status'])) {
            $sql .= " AND t.status_pengiriman = ?";
            $params[] = $filters['status'];
        }
        
        $sql .= " ORDER BY t.tanggal DESC, t.jam_kirim DESC";
        
        $query = $this->db->query($sql, $params);
        return $query->result_array();
    }
    
    /**
     * Get Transaction Detail
     */
    public function get_transaction_detail($id_transaksi) {
        $sql = "SELECT 
                    t.*,
                    c.nama_customer,
                    c.zona,
                    c.alamat,
                    c.kota,
                    c.telpon_fax,
                    c.pic,
                    c.kereta,
                    c.payment_terms,
                    c.token_aging,
                    r.jenis_rack,
                    r.kapasitas_m3,
                    d.nama_driver,
                    d.no_sim,
                    d.telpon AS telpon_driver,
                    k.nopol,
                    k.jenis AS jenis_kendaraan
                FROM transaksi_pengiriman t
                INNER JOIN master_customer c ON t.id_customer = c.id_customer
                LEFT JOIN master_rack r ON t.id_rack = r.id_rack
                LEFT JOIN master_driver d ON t.id_driver = d.id_driver
                LEFT JOIN master_kendaraan k ON t.id_kendaraan = k.id_kendaraan
                WHERE t.id_transaksi = ?";
        
        $query = $this->db->query($sql, [$id_transaksi]);
        return $query->row_array();
    }
    
    /**
     * PRIVATE: Generate No Transaksi
     */
    private function _generate_no_transaksi() {
        $prefix = 'TRX-' . date('Ymd');
        
        $sql = "SELECT TOP 1 no_transaksi 
                FROM transaksi_pengiriman 
                WHERE no_transaksi LIKE ? 
                ORDER BY no_transaksi DESC";
        
        $query = $this->db->query($sql, [$prefix . '%']);
        
        if ($query->num_rows() > 0) {
            $last_no = $query->row()->no_transaksi;
            $last_seq = intval(substr($last_no, -4));
            $new_seq = $last_seq + 1;
        } else {
            $new_seq = 1;
        }
        
        return $prefix . '-' . str_pad($new_seq, 4, '0', STR_PAD_LEFT);
    }
    
    /**
     * PRIVATE: Calculate SM3 based on mode
     */
    private function _calculate_sm3($mode, $data, $rack) {
        $sm3_final = 0;
        
        switch ($mode) {
            case 'FPV':
                // FPV Mode: Use flowmeter reading only
                $sm3_final = isset($data['volume_sm3_flowmeter']) ? floatval($data['volume_sm3_flowmeter']) : 0;
                break;
                
            case 'RR':
                // CRADDLE SIMPLE Mode (RR): Capacity * 0.8 * Pressure Factor
                $tekanan = isset($data['tekanan_kirim']) ? floatval($data['tekanan_kirim']) : 200;
                $pressure_factor = $tekanan / 200; // Normalize to 200 bar
                $sm3_final = $rack['kapasitas_m3'] * 0.8 * $pressure_factor;
                break;
                
            case 'RC':
                // CRADDLE V2 Mode (RC): More complex calculation with temperature
                $tekanan = isset($data['tekanan_kirim']) ? floatval($data['tekanan_kirim']) : 200;
                $suhu = isset($data['suhu_kirim']) ? floatval($data['suhu_kirim']) : 30;
                $suhu_kelvin = $suhu + 273.15;
                
                // Using ideal gas law approximation
                $pressure_factor = $tekanan / 200;
                $temp_factor = 303.15 / $suhu_kelvin; // 30°C reference = 303.15K
                
                $sm3_final = $rack['kapasitas_m3'] * 0.8 * $pressure_factor * $temp_factor;
                break;
                
            default:
                // Fallback: Simple calculation
                $sm3_final = isset($data['volume_sm3_flowmeter']) ? floatval($data['volume_sm3_flowmeter']) : 
                             ($rack['kapasitas_m3'] * 0.8);
        }
        
        return array(
            'sm3_final' => round($sm3_final, 2),
            'calculation_mode' => $mode
        );
    }
    
    /**
     * PRIVATE: Log Volume Bulanan (for tracking)
     */
    private function _log_volume_bulanan($transaksi) {
        $bulan = date('Y-m-01', strtotime($transaksi['tanggal']));
        
        // Check if log exists
        $sql = "SELECT * FROM log_volume_bulanan 
                WHERE id_customer = ? AND periode_bulan = ?";
        $query = $this->db->query($sql, [$transaksi['id_customer'], $bulan]);
        
        if ($query->num_rows() > 0) {
            // Update existing log
            $this->db->query("UPDATE log_volume_bulanan 
                              SET delivered_volume = delivered_volume + ?,
                                  updated_date = GETDATE()
                              WHERE id_customer = ? AND periode_bulan = ?",
                             [$transaksi['volume_sm3_final'], $transaksi['id_customer'], $bulan]);
        } else {
            // Insert new log
            $customer = $this->get_customer_detail($transaksi['id_customer']);
            $this->db->insert('log_volume_bulanan', [
                'id_customer' => $transaksi['id_customer'],
                'periode_bulan' => $bulan,
                'min_contract_vol' => isset($customer['min_contract_vol']) ? $customer['min_contract_vol'] : 0,
                'delivered_volume' => $transaksi['volume_sm3_final'],
                'created_date' => date('Y-m-d H:i:s')
            ]);
        }
    }
}
