<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Alert_model extends CI_Model {
    
    /**
     * Get Alert Summary
     */
    public function get_alert_summary() {
        $sql = "SELECT 
                    COUNT(*) AS total_active,
                    SUM(CASE WHEN alert_level = 'CRITICAL' THEN 1 ELSE 0 END) AS critical_count,
                    SUM(CASE WHEN alert_level = 'WARNING' THEN 1 ELSE 0 END) AS warning_count,
                    SUM(CASE WHEN alert_level = 'INFO' THEN 1 ELSE 0 END) AS info_count,
                    -- By type
                    SUM(CASE WHEN alert_type = 'DELIVERY' THEN 1 ELSE 0 END) AS delivery_alerts,
                    SUM(CASE WHEN alert_type = 'PAYMENT' THEN 1 ELSE 0 END) AS payment_alerts,
                    SUM(CASE WHEN alert_type = 'CONTRACT' THEN 1 ELSE 0 END) AS contract_alerts,
                    SUM(CASE WHEN alert_type = 'TABUNG_SILUMAN' THEN 1 ELSE 0 END) AS siluman_alerts,
                    SUM(CASE WHEN alert_type = 'RACK' THEN 1 ELSE 0 END) AS rack_alerts,
                    -- Unread count
                    SUM(CASE WHEN is_read = 0 THEN 1 ELSE 0 END) AS unread_count
                FROM alert_system
                WHERE status_alert = 'ACTIVE'";
        
        $query = $this->db->query($sql);
        return $query->row_array();
    }
    
    /**
     * Get Active Alerts
     */
    public function get_active_alerts($alert_level = null) {
        $sql = "SELECT 
                    a.id_alert,
                    a.alert_type,
                    a.alert_level,
                    a.alert_title,
                    a.alert_message,
                    a.suggested_action,
                    a.alert_date,
                    a.is_read,
                    c.id_customer,
                    c.nama_customer,
                    c.zona,
                    c.pic,
                    c.telpon_fax,
                    DATEDIFF(HOUR, a.alert_date, GETDATE()) AS hours_ago
                FROM alert_system a
                LEFT JOIN master_customer c ON a.id_customer = c.id_customer
                WHERE a.status_alert = 'ACTIVE'";
        
        $params = array();
        
        if ($alert_level !== null) {
            $sql .= " AND a.alert_level = ?";
            $params[] = $alert_level;
        }
        
        $sql .= " ORDER BY 
                    CASE a.alert_level 
                        WHEN 'CRITICAL' THEN 1
                        WHEN 'WARNING' THEN 2
                        WHEN 'INFO' THEN 3
                        ELSE 4
                    END,
                    a.is_read,
                    a.alert_date DESC";
        
        $query = $this->db->query($sql, $params);
        return $query->result_array();
    }
    
    /**
     * Get Alert History
     */
    public function get_alert_history($days = 7) {
        $sql = "SELECT 
                    a.id_alert,
                    a.alert_type,
                    a.alert_level,
                    a.alert_title,
                    a.alert_message,
                    a.status_alert,
                    a.alert_date,
                    a.resolved_date,
                    a.resolved_by,
                    a.resolution_notes,
                    c.nama_customer,
                    c.zona,
                    DATEDIFF(DAY, a.alert_date, GETDATE()) AS days_ago
                FROM alert_system a
                LEFT JOIN master_customer c ON a.id_customer = c.id_customer
                WHERE a.alert_date >= DATEADD(DAY, -?, GETDATE())
                ORDER BY a.alert_date DESC";
        
        $query = $this->db->query($sql, [$days]);
        return $query->result_array();
    }
    
    /**
     * Get Alerts by Filter
     */
    public function get_alerts_by_filter($filters = array()) {
        $sql = "SELECT 
                    a.id_alert,
                    a.alert_type,
                    a.alert_level,
                    a.alert_title,
                    a.alert_message,
                    a.suggested_action,
                    a.status_alert,
                    a.alert_date,
                    a.resolved_date,
                    a.resolved_by,
                    a.is_read,
                    c.nama_customer,
                    c.zona,
                    DATEDIFF(HOUR, a.alert_date, GETDATE()) AS hours_ago
                FROM alert_system a
                LEFT JOIN master_customer c ON a.id_customer = c.id_customer
                WHERE 1=1";
        
        $params = array();
        
        if (!empty($filters['alert_type'])) {
            $sql .= " AND a.alert_type = ?";
            $params[] = $filters['alert_type'];
        }
        
        if (!empty($filters['alert_level'])) {
            $sql .= " AND a.alert_level = ?";
            $params[] = $filters['alert_level'];
        }
        
        if (!empty($filters['status'])) {
            $sql .= " AND a.status_alert = ?";
            $params[] = $filters['status'];
        }
        
        if (!empty($filters['tanggal_dari'])) {
            $sql .= " AND CAST(a.alert_date AS DATE) >= ?";
            $params[] = $filters['tanggal_dari'];
        }
        
        if (!empty($filters['tanggal_sampai'])) {
            $sql .= " AND CAST(a.alert_date AS DATE) <= ?";
            $params[] = $filters['tanggal_sampai'];
        }
        
        $sql .= " ORDER BY 
                    CASE a.alert_level 
                        WHEN 'CRITICAL' THEN 1
                        WHEN 'WARNING' THEN 2
                        WHEN 'INFO' THEN 3
                        ELSE 4
                    END,
                    a.alert_date DESC";
        
        $query = $this->db->query($sql, $params);
        return $query->result_array();
    }
    
    /**
     * Create Alert
     */
    public function create_alert($data) {
        try {
            $insert_data = array(
                'alert_type' => $data['alert_type'],
                'alert_level' => $data['alert_level'],
                'id_customer' => isset($data['id_customer']) ? $data['id_customer'] : null,
                'alert_title' => $data['alert_title'],
                'alert_message' => $data['alert_message'],
                'suggested_action' => isset($data['suggested_action']) ? $data['suggested_action'] : '',
                'status_alert' => 'ACTIVE',
                'is_read' => 0,
                'alert_date' => date('Y-m-d H:i:s')
            );
            
            $this->db->insert('alert_system', $insert_data);
            $id_alert = $this->db->insert_id();
            
            return [
                'success' => true,
                'message' => 'Alert berhasil dibuat',
                'data' => array_merge($insert_data, ['id_alert' => $id_alert])
            ];
            
        } catch (Exception $e) {
            log_message('error', 'Error create_alert: ' . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
    
    /**
     * Acknowledge Alert (Resolve)
     */
    public function acknowledge_alert($id_alert, $resolution_notes, $resolved_by) {
        try {
            // Check if alert exists
            $alert = $this->db->query("SELECT * FROM alert_system WHERE id_alert = ?", [$id_alert])->row_array();
            
            if (!$alert) {
                return ['success' => false, 'message' => 'Alert tidak ditemukan'];
            }
            
            // Update alert
            $this->db->where('id_alert', $id_alert);
            $this->db->update('alert_system', [
                'status_alert' => 'RESOLVED',
                'is_read' => 1,
                'resolved_date' => date('Y-m-d H:i:s'),
                'resolved_by' => $resolved_by,
                'resolution_notes' => $resolution_notes
            ]);
            
            return ['success' => true, 'message' => 'Alert berhasil di-acknowledge'];
            
        } catch (Exception $e) {
            log_message('error', 'Error acknowledge_alert: ' . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
    
    /**
     * Dismiss Alert
     */
    public function dismiss_alert($id_alert, $dismiss_reason, $dismissed_by) {
        try {
            // Check if alert exists
            $alert = $this->db->query("SELECT * FROM alert_system WHERE id_alert = ?", [$id_alert])->row_array();
            
            if (!$alert) {
                return ['success' => false, 'message' => 'Alert tidak ditemukan'];
            }
            
            // Update alert
            $this->db->where('id_alert', $id_alert);
            $this->db->update('alert_system', [
                'status_alert' => 'DISMISSED',
                'is_read' => 1,
                'resolved_date' => date('Y-m-d H:i:s'),
                'resolved_by' => $dismissed_by,
                'resolution_notes' => 'DISMISSED: ' . $dismiss_reason
            ]);
            
            return ['success' => true, 'message' => 'Alert berhasil di-dismiss'];
            
        } catch (Exception $e) {
            log_message('error', 'Error dismiss_alert: ' . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
    
    /**
     * Mark Alert as Read
     */
    public function mark_as_read($id_alert) {
        $this->db->where('id_alert', $id_alert);
        $this->db->update('alert_system', ['is_read' => 1]);
    }
    
    /**
     * Get Unread Alert Count
     */
    public function get_unread_alert_count() {
        $sql = "SELECT COUNT(*) AS count 
                FROM alert_system 
                WHERE status_alert = 'ACTIVE' AND is_read = 0";
        
        $query = $this->db->query($sql);
        $result = $query->row_array();
        
        return $result ? intval($result['count']) : 0;
    }
}
