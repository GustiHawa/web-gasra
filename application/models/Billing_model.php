<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Billing_model extends CI_Model {
    
    /**
     * Get Billing Summary
     */
    public function get_billing_summary($bulan) {
        $sql = "SELECT 
                    -- Invoice counts
                    COUNT(*) AS total_invoice,
                    SUM(CASE WHEN status_payment = 'PAID' THEN 1 ELSE 0 END) AS paid_count,
                    SUM(CASE WHEN status_payment = 'UNPAID' THEN 1 ELSE 0 END) AS unpaid_count,
                    SUM(CASE WHEN status_payment = 'PARTIAL' THEN 1 ELSE 0 END) AS partial_count,
                    SUM(CASE WHEN status_payment = 'OVERDUE' THEN 1 ELSE 0 END) AS overdue_count,
                    -- Amount totals
                    SUM(total_tagihan) AS total_tagihan,
                    SUM(CASE WHEN status_payment = 'PAID' THEN total_tagihan ELSE 0 END) AS total_paid,
                    SUM(sisa_piutang) AS total_outstanding,
                    -- Take-or-pay
                    SUM(CASE WHEN billing_type = 'TAKE_OR_PAY' THEN 1 ELSE 0 END) AS take_or_pay_count,
                    SUM(CASE WHEN billing_type = 'TAKE_OR_PAY' THEN (billable_volume - delivered_volume) * harga_per_sm3 ELSE 0 END) AS take_or_pay_amount
                FROM invoice_bulanan
                WHERE periode_bulan = ?";
        
        $query = $this->db->query($sql, [$bulan]);
        return $query->row_array();
    }
    
    /**
     * Get Invoice List
     */
    public function get_invoice_list($bulan) {
        $sql = "SELECT 
                    i.id_invoice,
                    i.no_invoice,
                    i.id_customer,
                    i.nama_customer,
                    c.zona,
                    c.payment_terms,
                    c.token_aging,
                    i.periode_bulan,
                    i.min_contract_vol,
                    i.delivered_volume,
                    i.billable_volume,
                    i.subtotal_gas,
                    i.total_biaya_kirim,
                    i.total_tagihan,
                    i.sisa_piutang,
                    i.status_payment,
                    i.billing_type,
                    i.invoice_date,
                    i.due_date,
                    DATEDIFF(DAY, i.due_date, GETDATE()) AS days_overdue,
                    CASE 
                        WHEN i.status_payment = 'PAID' THEN 'success'
                        WHEN DATEDIFF(DAY, i.due_date, GETDATE()) > 0 AND i.status_payment != 'PAID' THEN 'danger'
                        WHEN DATEDIFF(DAY, i.due_date, GETDATE()) > -7 AND i.status_payment != 'PAID' THEN 'warning'
                        ELSE 'info'
                    END AS status_badge
                FROM invoice_bulanan i
                INNER JOIN master_customer c ON i.id_customer = c.id_customer
                WHERE i.periode_bulan = ?
                ORDER BY i.status_payment, i.due_date";
        
        $query = $this->db->query($sql, [$bulan]);
        return $query->result_array();
    }
    
    /**
     * Get Invoice Detail
     */
    public function get_invoice_detail($id_invoice) {
        $sql = "SELECT 
                    i.*,
                    c.zona,
                    c.alamat,
                    c.kota,
                    c.telpon_fax,
                    c.pic,
                    c.payment_terms,
                    c.token_aging,
                    c.credit_limit,
                    c.current_outstanding,
                    -- Payment summary
                    ISNULL((SELECT SUM(payment_amount) FROM payment_history WHERE id_invoice = i.id_invoice), 0) AS total_paid_amount,
                    ISNULL((SELECT COUNT(*) FROM payment_history WHERE id_invoice = i.id_invoice), 0) AS payment_count
                FROM invoice_bulanan i
                INNER JOIN master_customer c ON i.id_customer = c.id_customer
                WHERE i.id_invoice = ?";
        
        $query = $this->db->query($sql, [$id_invoice]);
        return $query->row_array();
    }
    
    /**
     * Get Payment History for Invoice
     */
    public function get_payment_history($id_invoice) {
        $sql = "SELECT 
                    p.*,
                    i.no_invoice,
                    c.nama_customer
                FROM payment_history p
                INNER JOIN invoice_bulanan i ON p.id_invoice = i.id_invoice
                INNER JOIN master_customer c ON i.id_customer = c.id_customer
                WHERE p.id_invoice = ?
                ORDER BY p.payment_date DESC";
        
        $query = $this->db->query($sql, [$id_invoice]);
        return $query->result_array();
    }
    
    /**
     * Get All Payment History (with filters)
     */
    public function get_all_payment_history($filters = array()) {
        $sql = "SELECT 
                    p.*,
                    i.no_invoice,
                    c.nama_customer,
                    c.zona
                FROM payment_history p
                INNER JOIN invoice_bulanan i ON p.id_invoice = i.id_invoice
                INNER JOIN master_customer c ON i.id_customer = c.id_customer
                WHERE 1=1";
        
        $params = array();
        
        if (!empty($filters['tanggal_dari'])) {
            $sql .= " AND p.payment_date >= ?";
            $params[] = $filters['tanggal_dari'];
        }
        
        if (!empty($filters['tanggal_sampai'])) {
            $sql .= " AND p.payment_date <= ?";
            $params[] = $filters['tanggal_sampai'];
        }
        
        if (!empty($filters['id_customer'])) {
            $sql .= " AND i.id_customer = ?";
            $params[] = $filters['id_customer'];
        }
        
        if (!empty($filters['payment_method'])) {
            $sql .= " AND p.payment_method = ?";
            $params[] = $filters['payment_method'];
        }
        
        $sql .= " ORDER BY p.payment_date DESC";
        
        $query = $this->db->query($sql, $params);
        return $query->result_array();
    }
    
    /**
     * Get Invoice Deliveries (Transaksi for invoice period)
     */
    public function get_invoice_deliveries($id_customer, $periode_bulan) {
        $sql = "SELECT 
                    t.id_transaksi,
                    t.no_transaksi,
                    t.tanggal,
                    t.jam_kirim,
                    t.no_rack,
                    r.jenis_rack,
                    t.volume_sm3_final,
                    t.harga_per_sm3,
                    t.total_biaya,
                    t.biaya_kirim,
                    t.status_pengiriman,
                    d.nama_driver
                FROM transaksi_pengiriman t
                LEFT JOIN master_rack r ON t.id_rack = r.id_rack
                LEFT JOIN master_driver d ON t.id_driver = d.id_driver
                WHERE t.id_customer = ?
                  AND YEAR(t.tanggal) = YEAR(?)
                  AND MONTH(t.tanggal) = MONTH(?)
                  AND t.status_pengiriman IN ('DELIVERED', 'COMPLETED')
                ORDER BY t.tanggal, t.jam_kirim";
        
        $query = $this->db->query($sql, [$id_customer, $periode_bulan, $periode_bulan]);
        return $query->result_array();
    }
    
    /**
     * Process Payment
     */
    public function process_payment($data) {
        try {
            $this->db->trans_start();
            
            // Get invoice detail
            $invoice = $this->get_invoice_detail($data['id_invoice']);
            
            if (!$invoice) {
                return ['success' => false, 'message' => 'Invoice tidak ditemukan'];
            }
            
            // Validate payment amount
            if ($data['payment_amount'] > $invoice['sisa_piutang']) {
                return ['success' => false, 'message' => 'Jumlah pembayaran melebihi sisa piutang'];
            }
            
            // Insert payment record
            $payment_data = array(
                'id_invoice' => $data['id_invoice'],
                'payment_date' => $data['payment_date'],
                'payment_amount' => $data['payment_amount'],
                'payment_method' => $data['payment_method'],
                'payment_reference' => isset($data['payment_reference']) ? $data['payment_reference'] : '',
                'keterangan' => isset($data['keterangan']) ? $data['keterangan'] : '',
                'created_by' => $data['created_by']
            );
            
            $this->db->insert('payment_history', $payment_data);
            $id_payment = $this->db->insert_id();
            
            // Update invoice
            $new_sisa_piutang = $invoice['sisa_piutang'] - $data['payment_amount'];
            $new_status = ($new_sisa_piutang <= 0) ? 'PAID' : (($new_sisa_piutang < $invoice['total_tagihan']) ? 'PARTIAL' : 'UNPAID');
            
            if ($new_status == 'PAID') {
                $new_sisa_piutang = 0; // Ensure exact zero
            }
            
            $this->db->where('id_invoice', $data['id_invoice']);
            $this->db->update('invoice_bulanan', [
                'sisa_piutang' => $new_sisa_piutang,
                'status_payment' => $new_status,
                'payment_date' => ($new_status == 'PAID') ? $data['payment_date'] : $invoice['payment_date'],
                'updated_date' => date('Y-m-d H:i:s')
            ]);
            
            // Update customer outstanding
            $this->db->query("UPDATE master_customer 
                              SET current_outstanding = (
                                  SELECT ISNULL(SUM(sisa_piutang), 0) 
                                  FROM invoice_bulanan 
                                  WHERE id_customer = ? 
                                    AND status_payment IN ('UNPAID', 'PARTIAL', 'OVERDUE')
                              )
                              WHERE id_customer = ?",
                             [$invoice['id_customer'], $invoice['id_customer']]);
            
            // Update token aging
            $this->update_token_aging($invoice['id_customer']);
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                return ['success' => false, 'message' => 'Gagal memproses pembayaran'];
            }
            
            return [
                'success' => true,
                'message' => 'Pembayaran berhasil diproses',
                'data' => array_merge($payment_data, [
                    'id_payment' => $id_payment,
                    'new_sisa_piutang' => $new_sisa_piutang,
                    'new_status' => $new_status
                ])
            ];
            
        } catch (Exception $e) {
            log_message('error', 'Error process_payment: ' . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
    
    /**
     * Update Token Aging based on outstanding invoices
     */
    public function update_token_aging($id_customer = null) {
        try {
            $this->db->trans_start();
            
            $sql = "UPDATE master_customer
                    SET token_aging = CASE
                        WHEN (SELECT COUNT(*) FROM invoice_bulanan 
                              WHERE id_customer = master_customer.id_customer 
                                AND status_payment IN ('UNPAID', 'OVERDUE')
                                AND due_date < GETDATE()) >= 2 THEN 'TUNGGAK2'
                        WHEN (SELECT COUNT(*) FROM invoice_bulanan 
                              WHERE id_customer = master_customer.id_customer 
                                AND status_payment IN ('UNPAID', 'OVERDUE')
                                AND due_date < GETDATE()) = 1 THEN 'TUNGGAK1'
                        ELSE 'LUNAS'
                    END
                    WHERE 1=1";
            
            $params = array();
            if ($id_customer !== null) {
                $sql .= " AND id_customer = ?";
                $params[] = $id_customer;
            }
            
            $this->db->query($sql, $params);
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                return ['success' => false, 'message' => 'Gagal update token aging'];
            }
            
            // Get updated data
            if ($id_customer !== null) {
                $customer = $this->db->query("SELECT id_customer, nama_customer, token_aging 
                                               FROM master_customer WHERE id_customer = ?", 
                                              [$id_customer])->row_array();
                return [
                    'success' => true,
                    'message' => 'Token aging berhasil di-update',
                    'data' => $customer
                ];
            }
            
            return ['success' => true, 'message' => 'Token aging semua customer berhasil di-update'];
            
        } catch (Exception $e) {
            log_message('error', 'Error update_token_aging: ' . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
    
    /**
     * Get Outstanding List
     */
    public function get_outstanding_list($filters = array()) {
        $sql = "SELECT 
                    c.id_customer,
                    c.nama_customer,
                    c.zona,
                    c.payment_terms,
                    c.token_aging,
                    c.credit_limit,
                    c.current_outstanding,
                    c.pic,
                    c.telpon_fax,
                    -- Invoice details
                    COUNT(i.id_invoice) AS total_unpaid_invoice,
                    SUM(i.sisa_piutang) AS total_outstanding,
                    MIN(i.due_date) AS oldest_due_date,
                    MAX(DATEDIFF(DAY, i.due_date, GETDATE())) AS max_days_overdue,
                    -- Calculate aging bucket
                    SUM(CASE WHEN DATEDIFF(DAY, i.due_date, GETDATE()) <= 0 THEN i.sisa_piutang ELSE 0 END) AS current_amount,
                    SUM(CASE WHEN DATEDIFF(DAY, i.due_date, GETDATE()) BETWEEN 1 AND 30 THEN i.sisa_piutang ELSE 0 END) AS aging_30,
                    SUM(CASE WHEN DATEDIFF(DAY, i.due_date, GETDATE()) BETWEEN 31 AND 60 THEN i.sisa_piutang ELSE 0 END) AS aging_60,
                    SUM(CASE WHEN DATEDIFF(DAY, i.due_date, GETDATE()) > 60 THEN i.sisa_piutang ELSE 0 END) AS aging_over_60
                FROM master_customer c
                INNER JOIN invoice_bulanan i ON c.id_customer = i.id_customer
                WHERE i.status_payment IN ('UNPAID', 'PARTIAL', 'OVERDUE')";
        
        $params = array();
        
        if (!empty($filters['status'])) {
            $sql .= " AND i.status_payment = ?";
            $params[] = $filters['status'];
        }
        
        if (!empty($filters['aging'])) {
            $sql .= " AND c.token_aging = ?";
            $params[] = $filters['aging'];
        }
        
        if (!empty($filters['zona'])) {
            $sql .= " AND c.zona = ?";
            $params[] = $filters['zona'];
        }
        
        $sql .= " GROUP BY c.id_customer, c.nama_customer, c.zona, c.payment_terms, c.token_aging, 
                           c.credit_limit, c.current_outstanding, c.pic, c.telpon_fax
                  ORDER BY total_outstanding DESC, max_days_overdue DESC";
        
        $query = $this->db->query($sql, $params);
        return $query->result_array();
    }
    
    /**
     * Get Aging Summary
     */
    public function get_aging_summary() {
        $sql = "SELECT 
                    token_aging,
                    COUNT(DISTINCT c.id_customer) AS customer_count,
                    COUNT(i.id_invoice) AS invoice_count,
                    SUM(i.sisa_piutang) AS total_amount
                FROM master_customer c
                LEFT JOIN invoice_bulanan i ON c.id_customer = i.id_customer 
                    AND i.status_payment IN ('UNPAID', 'PARTIAL', 'OVERDUE')
                WHERE c.is_active = 1
                GROUP BY token_aging";
        
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    /**
     * Get Revenue Summary
     */
    public function get_revenue_summary($bulan) {
        $sql = "SELECT 
                    SUM(total_tagihan) AS total_invoiced,
                    SUM(CASE WHEN status_payment = 'PAID' THEN total_tagihan ELSE 0 END) AS total_collected,
                    SUM(sisa_piutang) AS total_outstanding,
                    SUM(subtotal_gas) AS total_gas_revenue,
                    SUM(total_biaya_kirim) AS total_delivery_fee,
                    AVG(harga_per_sm3) AS avg_price_per_sm3,
                    SUM(delivered_volume) AS total_volume_delivered,
                    SUM(billable_volume) AS total_volume_billed,
                    -- Collection rate
                    CASE 
                        WHEN SUM(total_tagihan) > 0 THEN
                            CAST(SUM(CASE WHEN status_payment = 'PAID' THEN total_tagihan ELSE 0 END) * 100.0 / SUM(total_tagihan) AS DECIMAL(5,2))
                        ELSE 0
                    END AS collection_rate
                FROM invoice_bulanan
                WHERE periode_bulan = ?";
        
        $query = $this->db->query($sql, [$bulan]);
        return $query->row_array();
    }
    
    /**
     * Get Revenue by Zona
     */
    public function get_revenue_by_zona($bulan) {
        $sql = "SELECT 
                    c.zona,
                    COUNT(DISTINCT i.id_customer) AS customer_count,
                    COUNT(i.id_invoice) AS invoice_count,
                    SUM(i.total_tagihan) AS total_revenue,
                    SUM(CASE WHEN i.status_payment = 'PAID' THEN i.total_tagihan ELSE 0 END) AS collected_amount,
                    SUM(i.billable_volume) AS total_volume
                FROM invoice_bulanan i
                INNER JOIN master_customer c ON i.id_customer = c.id_customer
                WHERE i.periode_bulan = ?
                GROUP BY c.zona
                ORDER BY total_revenue DESC";
        
        $query = $this->db->query($sql, [$bulan]);
        return $query->result_array();
    }
    
    /**
     * Get Revenue by Customer (Top customers)
     */
    public function get_revenue_by_customer($bulan, $limit = 20) {
        $sql = "SELECT TOP (?)
                    i.id_customer,
                    i.nama_customer,
                    c.zona,
                    c.payment_terms,
                    c.token_aging,
                    i.total_tagihan,
                    i.status_payment,
                    i.billable_volume,
                    i.delivered_volume,
                    i.billing_type
                FROM invoice_bulanan i
                INNER JOIN master_customer c ON i.id_customer = c.id_customer
                WHERE i.periode_bulan = ?
                ORDER BY i.total_tagihan DESC";
        
        $query = $this->db->query($sql, [$limit, $bulan]);
        return $query->result_array();
    }
    
    /**
     * Get Active Customers for dropdown
     */
    public function get_active_customers() {
        $sql = "SELECT 
                    id_customer,
                    nama_customer,
                    zona,
                    token_aging
                FROM master_customer
                WHERE is_active = 1
                ORDER BY nama_customer";
        
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    // === ALIAS/ADAPTERS FOR CONTROLLER COMPATIBILITY ===
    public function get_all_invoices($filters = array()) {
        // Map to get_invoice_list, using periode_bulan from filters
        $bulan = isset($filters['periode_bulan']) ? $filters['periode_bulan'] : date('Ym');
        return $this->get_invoice_list($bulan);
    }
    public function get_summary($periode_bulan, $periode_tahun) {
        // Map to get_billing_summary, combine year and month
        $bulan = $periode_tahun . str_pad($periode_bulan, 2, '0', STR_PAD_LEFT);
        return $this->get_billing_summary($bulan);
    }
    public function generate_invoice($data) {
        // Dummy implementation, should be replaced with real logic
        return ['success' => false, 'message' => 'generate_invoice() belum diimplementasi di Billing_model'];
    }
    public function get_invoice_by_id($id) {
        return $this->get_invoice_detail($id);
    }
    public function get_pengiriman_by_invoice($id_invoice) {
        // Dummy implementation, replace with real logic if needed
        return [];
    }
    public function input_payment($data) {
        // Map to process_payment
        return $this->process_payment($data);
    }
    public function get_outstanding_report() {
        // Map to get_outstanding_list
        return $this->get_outstanding_list();
    }
    // === END ADAPTERS ===
}
