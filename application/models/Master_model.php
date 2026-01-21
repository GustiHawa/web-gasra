<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Master_model extends CI_Model {
    
    public function get_all_customers() {
        $sql = "SELECT 
                    id_customer, 
                    kode_customer,
                    nama_customer, 
                    alamat,
                    kota,
                    jarak_km,
                    ISNULL(harga_per_sm3, 0) as harga_per_sm3,
                    ISNULL(biaya_kirim_per_km, 6000) as biaya_kirim_per_km,
                    ISNULL(target_kirim_bulanan, 0) as target_kirim_bulanan,
                    is_active, 
                    created_date
                FROM master_customer
                WHERE is_active = 1
                ORDER BY nama_customer ASC";
        
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    public function get_all_rc_units() {
        $sql = "SELECT 
                    id_rc, 
                    no_unit, 
                    tipe_unit,
                    kapasitas,
                    status_unit,
                    lokasi_terakhir,
                    deskripsi, 
                    is_active, 
                    created_date
                FROM master_rc_unit
                WHERE is_active = 1
                ORDER BY no_unit ASC";
        
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    // PENTING: Query ini hanya menampilkan yang TIDAK DELETED (is_active != -1)
    public function get_customers_for_display() {
        $sql = "SELECT 
                    id_customer, 
                    kode_customer,
                    nama_customer, 
                    alamat,
                    kota,
                    jarak_km,
                    ISNULL(harga_per_sm3, 0) as harga_per_sm3,
                    ISNULL(biaya_kirim_per_km, 6000) as biaya_kirim_per_km,
                    ISNULL(target_kirim_bulanan, 0) as target_kirim_bulanan,
                    is_active, 
                    created_date
                FROM master_customer
                WHERE is_active IN (0, 1)
                ORDER BY nama_customer ASC";
        
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    public function get_rc_units_for_display() {
        $sql = "SELECT 
                    id_rc, 
                    no_unit, 
                    tipe_unit,
                    kapasitas,
                    status_unit,
                    lokasi_terakhir,
                    deskripsi, 
                    is_active, 
                    created_date
                FROM master_rc_unit
                WHERE is_active IN (0, 1)
                ORDER BY no_unit ASC";
        
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    public function get_customer_by_id($id) {
        $sql = "SELECT * FROM master_customer WHERE id_customer = ?";
        $query = $this->db->query($sql, array($id));
        
        if ($query->num_rows() > 0) {
            return $query->row_array();
        }
        return false;
    }
    
    public function get_rc_unit_by_id($id) {
        $sql = "SELECT * FROM master_rc_unit WHERE id_rc = ?";
        $query = $this->db->query($sql, array($id));
        
        if ($query->num_rows() > 0) {
            return $query->row_array();
        }
        return false;
    }
    
    public function insert_customer($data) {
        return $this->db->insert('master_customer', $data);
    }
    
    public function insert_rc_unit($data) {
        return $this->db->insert('master_rc_unit', $data);
    }
    
    public function update_customer($id, $data) {
        $this->db->where('id_customer', $id);
        return $this->db->update('master_customer', $data);
    }
    
    public function update_rc_unit($id, $data) {
        $this->db->where('id_rc', $id);
        return $this->db->update('master_rc_unit', $data);
    }
    
    public function delete_customer($id) {
        // Ensure ID is valid
        $id = (int)$id;
        
        if ($id <= 0) {
            log_message('error', 'Invalid customer ID: ' . $id);
            return false;
        }
        
        // Check if exists
        $check = $this->db->get_where('master_customer', ['id_customer' => $id]);
        
        if ($check->num_rows() == 0) {
            log_message('error', 'Customer not found with ID: ' . $id);
            return false;
        }
        
        // Perform soft delete using Query Builder
        $this->db->where('id_customer', $id);
        $this->db->update('master_customer', ['is_active' => -1]);
        
        $affected = $this->db->affected_rows();
        
        log_message('info', 'Soft delete customer ID ' . $id . ' - Affected rows: ' . $affected);
        
        // Check for errors
        $error = $this->db->error();
        if (!empty($error['message'])) {
            log_message('error', 'Database error: ' . $error['message']);
            return false;
        }
        
        return ($affected > 0);
    }
    
    public function delete_rc_unit($id) {
        // Ensure ID is valid
        $id = (int)$id;
        
        if ($id <= 0) {
            log_message('error', 'Invalid RC/Unit ID: ' . $id);
            return false;
        }
        
        // Check if exists
        $check = $this->db->get_where('master_rc_unit', ['id_rc' => $id]);
        
        if ($check->num_rows() == 0) {
            log_message('error', 'RC/Unit not found with ID: ' . $id);
            return false;
        }
        
        // Perform soft delete using Query Builder
        $this->db->where('id_rc', $id);
        $this->db->update('master_rc_unit', ['is_active' => -1]);
        
        $affected = $this->db->affected_rows();
        
        log_message('info', 'Soft delete RC/Unit ID ' . $id . ' - Affected rows: ' . $affected);
        
        // Check for errors
        $error = $this->db->error();
        if (!empty($error['message'])) {
            log_message('error', 'Database error: ' . $error['message']);
            return false;
        }
        
        return ($affected > 0);
    }
    
    public function get_stock_kereta() {
        $sql = "SELECT 
                    c.id_customer,
                    c.nama_customer,
                    COUNT(s.id_stock) as stock_total,
                    SUM(CASE WHEN s.status = 'DI_CUSTOMER' THEN 1 ELSE 0 END) as stock_di_customer,
                    SUM(CASE WHEN s.status = 'DI_WAREHOUSE' THEN 1 ELSE 0 END) as stock_di_warehouse,
                    SUM(CASE WHEN s.status = 'DALAM_PERJALANAN' THEN 1 ELSE 0 END) as stock_dalam_perjalanan,
                    MAX(s.updated_date) as updated_date
                FROM master_customer c
                LEFT JOIN stock_kereta_customer s ON c.id_customer = s.id_customer
                WHERE c.is_active = 1
                GROUP BY c.id_customer, c.nama_customer
                ORDER BY c.nama_customer ASC";
        
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    public function update_stock_kereta($id, $data) {
        // Update berdasarkan ID stock kereta individual
        $sql = "UPDATE stock_kereta_customer 
                SET status = ?,
                    tekanan_terakhir = ?,
                    updated_date = GETDATE()
                WHERE id_stock = ?";
        
        $params = array(
            $data['status'],
            $data['tekanan_terakhir'] ?? null,
            $id
        );
        
        return $this->db->query($sql, $params);
    }
    
    public function get_stock_detail_by_customer($id_customer) {
        $sql = "SELECT 
                    s.id_stock,
                    s.id_rc,
                    r.no_unit,
                    s.tanggal_penempatan,
                    s.status,
                    s.tekanan_terakhir,
                    s.tanggal_cek_terakhir
                FROM stock_kereta_customer s
                LEFT JOIN master_rc_unit r ON s.id_rc = r.id_rc
                WHERE s.id_customer = ?
                ORDER BY s.tanggal_penempatan DESC";
        
        $query = $this->db->query($sql, array($id_customer));
        return $query->result_array();
    }
    
    public function get_stock_kereta_by_customer($id_customer) {
        $sql = "SELECT 
                    s.id_stock,
                    s.id_rc,
                    r.no_unit,
                    s.tanggal_penempatan,
                    s.status,
                    s.tekanan_terakhir,
                    s.tanggal_cek_terakhir,
                    s.estimasi_habis
                FROM stock_kereta_customer s
                LEFT JOIN master_rc_unit r ON s.id_rc = r.id_rc
                WHERE s.id_customer = ?
                ORDER BY s.tanggal_penempatan DESC";
        
        $query = $this->db->query($sql, array($id_customer));
        return $query->result_array();
    }
}
