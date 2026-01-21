<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth_model extends CI_Model {
    
    private $table = 'users';
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }
    
    /**
     * Check user login credentials
     */
    public function check_login($username, $password) {
        // Query menggunakan SQL Server
        $sql = "SELECT id_user, username, nama_lengkap, role, password 
                FROM {$this->table} 
                WHERE username = ? AND password = ?";
        
        $query = $this->db->query($sql, array($username, $password));
        
        if ($query && $query->num_rows() > 0) {
            return $query->row_array();
        }
        
        return false;
    }
    
    /**
     * Get user by ID
     */
    public function get_user_by_id($user_id) {
        $sql = "SELECT id_user, username, nama_lengkap, role 
                FROM {$this->table} 
                WHERE id_user = ?";
        
        $query = $this->db->query($sql, array($user_id));
        
        if ($query && $query->num_rows() > 0) {
            return $query->row_array();
        }
        
        return false;
    }
    
    /**
     * Get user by username
     */
    public function get_user_by_username($username) {
        $sql = "SELECT id_user, username, nama_lengkap, role 
                FROM {$this->table} 
                WHERE username = ?";
        
        $query = $this->db->query($sql, array($username));
        
        if ($query && $query->num_rows() > 0) {
            return $query->row_array();
        }
        
        return false;
    }
    
    /**
     * Update last login
     */
    public function update_last_login($user_id) {
        $sql = "UPDATE {$this->table} 
                SET last_login = GETDATE() 
                WHERE id_user = ?";
        
        return $this->db->query($sql, array($user_id));
    }
}
