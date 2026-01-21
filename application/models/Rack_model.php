<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Model untuk Master Rack
 */
class Rack_model extends CI_Model {
    
    private $table = 'master_rack';
    
    /**
     * Get all racks
     */
    public function get_all() {
        $sql = "SELECT 
                    r.*,
                    c.nama_customer as customer_name
                FROM master_rack r
                LEFT JOIN master_customer c ON r.id_customer_current = c.id_customer
                WHERE r.is_active = 1
                ORDER BY r.no_rack ASC";
        
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    /**
     * Get available racks (TERSEDIA atau FILLING)
     */
    public function get_available_racks() {
        $sql = "SELECT *
                FROM master_rack
                WHERE is_active = 1
                AND status_rack IN ('TERSEDIA', 'FILLING')
                ORDER BY no_rack ASC";
        
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    /**
     * Get racks at customer (DI_CUSTOMER)
     */
    public function get_racks_at_customer($id_customer) {
        $sql = "SELECT *
                FROM master_rack
                WHERE is_active = 1
                AND status_rack = 'DI_CUSTOMER'
                AND id_customer_current = ?
                ORDER BY no_rack ASC";
        
        $query = $this->db->query($sql, [$id_customer]);
        return $query->result_array();
    }
    
    /**
     * Get rack by ID
     */
    public function get_by_id($id) {
        $sql = "SELECT 
                    r.*,
                    c.nama_customer as customer_name
                FROM master_rack r
                LEFT JOIN master_customer c ON r.id_customer_current = c.id_customer
                WHERE r.id_rack = ?";
        
        $query = $this->db->query($sql, [$id]);
        return $query->row_array();
    }
    
    /**
     * Get rack status summary
     */
    public function get_status_summary() {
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
            'DI_CUSTOMER' => 0
        ];
        
        foreach ($result as $row) {
            $summary[$row['status_rack']] = $row['jumlah'];
        }
        
        return $summary;
    }
    
    /**
     * Create new rack
     */
    public function create($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }
    
    /**
     * Update rack
     */
    public function update($id, $data) {
        $this->db->where('id_rack', $id);
        return $this->db->update($this->table, $data);
    }
    
    /**
     * Delete rack (soft delete)
     */
    public function delete($id) {
        $this->db->where('id_rack', $id);
        return $this->db->update($this->table, ['is_active' => 0]);
    }
}
