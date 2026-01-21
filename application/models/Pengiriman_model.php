<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengiriman_model extends CI_Model {
	/**
	 * Get All Transactions with Filters
	 */
	public function get_all($filters = array()) {
		$sql = "SELECT 
					t.id_transaksi,
					t.nomor_transaksi,
					t.tanggal,
					t.id_customer,
					t.customer_name,
					t.id_rc,
					t.no_unit,
					t.jam_kirim,
					t.jam_ambil,
					t.tekanan_kirim,
					t.tekanan_ambil,
					t.sm3,
					t.harga_per_sm3,
					t.total_rupiah,
					t.jarak_km,
					t.biaya_kirim,
					t.total_biaya,
					t.status_pengiriman,
					t.created_by,
					c.kota,
					r.tipe_unit
				FROM transaksi_pengiriman t
				LEFT JOIN master_customer c ON t.id_customer = c.id_customer
				LEFT JOIN master_rc_unit r ON t.id_rc = r.id_rc
				WHERE 1=1";
		$params = array();
		// Apply filters
		if (!empty($filters['start_date'])) {
			$sql .= " AND CAST(t.tanggal AS DATE) >= ?";
			$params[] = $filters['start_date'];
		}
		if (!empty($filters['end_date'])) {
			$sql .= " AND CAST(t.tanggal AS DATE) <= ?";
			$params[] = $filters['end_date'];
		}
		if (!empty($filters['customer_id'])) {
			$sql .= " AND t.id_customer = ?";
			$params[] = $filters['customer_id'];
		}
		if (!empty($filters['status'])) {
			$sql .= " AND t.status_pengiriman = ?";
			$params[] = $filters['status'];
		}
		$sql .= " ORDER BY t.tanggal DESC, t.id_transaksi DESC";
		$query = $this->db->query($sql, $params);
		return $query->result_array();
	}
	/**
	 * Get Transaction by ID
	 */
	public function get_by_id($id) {
		$sql = "SELECT * FROM transaksi_pengiriman WHERE id_transaksi = ?";
		$query = $this->db->query($sql, array($id));
		if ($query->num_rows() > 0) {
			return $query->row_array();
		}
		return false;
	}
	/**
	 * Insert or Update Transaction via Stored Procedure
	 */
	public function save($data) {
		try {
			$sql = "{CALL sp_calculate_sm3_pengiriman(?, ?, ?, ?, ?, ?, ?, ?)}";
			$params = array(
				isset($data['id_transaksi']) ? $data['id_transaksi'] : null,
				$data['id_customer'],
				$data['id_rc'],
				$data['jam_kirim'],
				isset($data['jam_ambil']) ? $data['jam_ambil'] : null,
				$data['tekanan_kirim'],
				isset($data['tekanan_ambil']) ? $data['tekanan_ambil'] : null,
				$data['created_by']
			);
			$query = $this->db->query($sql, $params);
			if ($query && $query->num_rows() > 0) {
				return $query->row_array();
			}
			return false;
		} catch (Exception $e) {
			log_message('error', 'Pengiriman save error: ' . $e->getMessage());
			return false;
		}
	}
	/**
	 * Insert Manual (without stored procedure) - Fallback method
	 */
	public function insert_manual($data) {
		// Generate nomor transaksi
		$nomor_transaksi = $this->generate_nomor_transaksi();
		// Get customer data
		$customer = $this->db->query("SELECT nama_customer, harga_per_sm3, jarak_km, biaya_kirim_per_km 
									   FROM master_customer WHERE id_customer = ?", 
									  array($data['id_customer']))->row_array();
		// Get unit data
		$unit = $this->db->query("SELECT no_unit FROM master_rc_unit WHERE id_rc = ?", 
								  array($data['id_rc']))->row_array();
		$insert_data = array(
			'nomor_transaksi' => $nomor_transaksi,
			'tanggal' => date('Y-m-d', strtotime($data['jam_kirim'])),
			'id_customer' => $data['id_customer'],
			'customer_name' => $customer['nama_customer'],
			'id_rc' => $data['id_rc'],
			'no_unit' => $unit['no_unit'],
			'jam_kirim' => $data['jam_kirim'],
			'jam_ambil' => isset($data['jam_ambil']) ? $data['jam_ambil'] : null,
			'tekanan_kirim' => $data['tekanan_kirim'],
			'tekanan_ambil' => isset($data['tekanan_ambil']) ? $data['tekanan_ambil'] : null,
			'sm3' => 0, // Will be calculated later when picked up
			'harga_per_sm3' => $customer['harga_per_sm3'],
			'total_rupiah' => 0,
			'jarak_km' => $customer['jarak_km'],
			'biaya_kirim' => $customer['jarak_km'] * $customer['biaya_kirim_per_km'],
			'total_biaya' => 0,
			'status_pengiriman' => 'DELIVERED',
			'created_by' => $data['created_by'],
			'created_date' => date('Y-m-d H:i:s')
		);
		$this->db->insert('transaksi_pengiriman', $insert_data);
		if ($this->db->affected_rows() > 0) {
			return array_merge($insert_data, array('id_transaksi' => $this->db->insert_id()));
		}
		return false;
	}
	/**
	 * Generate Unique Nomor Transaksi
	 */
	private function generate_nomor_transaksi() {
		$date = date('Ymd');
		$prefix = 'TRX-' . $date . '-';
		// Get last number for today
		$sql = "SELECT TOP 1 nomor_transaksi 
				FROM transaksi_pengiriman 
				WHERE nomor_transaksi LIKE ? 
				ORDER BY nomor_transaksi DESC";
		$query = $this->db->query($sql, array($prefix . '%'));
		if ($query->num_rows() > 0) {
			$last = $query->row_array();
			$last_number = (int)substr($last['nomor_transaksi'], -4);
			$new_number = $last_number + 1;
		} else {
			$new_number = 1;
		}
		return $prefix . str_pad($new_number, 4, '0', STR_PAD_LEFT);
	}
	/**
	 * Delete Transaction
	 */
	public function delete($id) {
		$sql = "DELETE FROM transaksi_pengiriman WHERE id_transaksi = ?";
		return $this->db->query($sql, array($id));
	}
	/**
	 * Update Status Pengiriman
	 */
	public function update_status($id, $status) {
		$sql = "UPDATE transaksi_pengiriman 
				SET status_pengiriman = ?, updated_date = GETDATE() 
				WHERE id_transaksi = ?";
		return $this->db->query($sql, array($status, $id));
	}
	/**
	 * Get All Jadwal
	 */
	public function get_all_jadwal() {
		$sql = "SELECT 
					j.id_jadwal,
					j.id_customer,
					COALESCE(j.customer_name, c.nama_customer) as customer_name,
					j.tanggal_rencana,
					j.jam_rencana,
					j.estimasi_sm3,
					j.status,
					j.keterangan,
					j.created_by,
					j.created_date,
					c.kota
				FROM jadwal_pengiriman j
				LEFT JOIN master_customer c ON j.id_customer = c.id_customer
				ORDER BY j.tanggal_rencana DESC, j.jam_rencana DESC";
		$query = $this->db->query($sql);
		return $query->result_array();
	}
	/**
	 * Get Jadwal by ID
	 */
	public function get_jadwal_by_id($id) {
		$sql = "SELECT 
					j.*,
					c.nama_customer,
					c.kota
				FROM jadwal_pengiriman j
				LEFT JOIN master_customer c ON j.id_customer = c.id_customer
				WHERE j.id_jadwal = ?";
		$query = $this->db->query($sql, array($id));
		if ($query->num_rows() > 0) {
			return $query->row_array();
		}
		return false;
	}
	/**
	 * Create Jadwal
	 */
	public function create_jadwal($data) {
		$sql = "INSERT INTO jadwal_pengiriman (
					id_customer, customer_name, id_rc, tanggal_rencana, 
					jam_rencana, estimasi_sm3, jumlah_unit_dibutuhkan, 
					prioritas, status, keterangan, created_by, created_date
				) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, GETDATE())";
		$params = array(
			$data['id_customer'],
			$data['customer_name'] ?? null,
			$data['id_rc'] ?? null,
			$data['tanggal_rencana'],
			$data['jam_rencana'] ?? null,
			$data['estimasi_sm3'],
			$data['jumlah_unit_dibutuhkan'] ?? 1,
			$data['prioritas'] ?? 3,
			$data['status'] ?? 'PLANNED',
			$data['keterangan'] ?? null,
			$data['created_by'] ?? $this->session->userdata('username')
		);
		return $this->db->query($sql, $params);
	}
	/**
	 * Update Jadwal
	 */
	public function update_jadwal($id, $data) {
		$sql = "UPDATE jadwal_pengiriman 
				SET id_customer = ?,
					customer_name = ?,
					id_rc = ?,
					tanggal_rencana = ?,
					jam_rencana = ?,
					estimasi_sm3 = ?,
					jumlah_unit_dibutuhkan = ?,
					prioritas = ?,
					status = ?,
					keterangan = ?,
					updated_date = GETDATE()
				WHERE id_jadwal = ?";
		$params = array(
			$data['id_customer'],
			$data['customer_name'] ?? null,
			$data['id_rc'] ?? null,
			$data['tanggal_rencana'],
			$data['jam_rencana'] ?? null,
			$data['estimasi_sm3'],
			$data['jumlah_unit_dibutuhkan'] ?? 1,
			$data['prioritas'] ?? 3,
			$data['status'] ?? 'PLANNED',
			$data['keterangan'] ?? null,
			$id
		);
		return $this->db->query($sql, $params);
	}
	/**
	 * Delete Jadwal
	 */
	public function delete_jadwal($id) {
		$sql = "DELETE FROM jadwal_pengiriman WHERE id_jadwal = ?";
		return $this->db->query($sql, array($id));
	}
}
