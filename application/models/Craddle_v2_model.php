<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Craddle_v2_model extends CI_Model {
    public function get_all() {
        $sql = "SELECT 
                    t.id_transaksi,
                    t.nomor_transaksi,
                    t.tanggal,
                    t.jam_kirim,
                    t.jam_ambil,
                    t.tekanan_kirim,
                    t.tekanan_ambil,
                    t.sm3,
                    t.total_rupiah,
                    t.created_by,
                    t.customer_name,
                    t.harga_per_sm3,
                    t.no_unit
                FROM transaksi_pengiriman t
                WHERE t.status_pengiriman = 'DELIVERED'
                ORDER BY t.id_transaksi DESC";
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    public function get_by_id($id) {
        $sql = "SELECT * FROM transaksi_pengiriman WHERE id_transaksi = ?";
        $query = $this->db->query($sql, array($id));
        if ($query->num_rows() > 0) {
            return $query->row_array();
        }
        return false;
    }
    public function insert($data) {
        $sql = "{CALL sp_calculate_sm3_pengiriman(
            NULL,
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            ?
        )}";
        $params = array(
            $data['id_customer'],
            $data['id_rc'],
            $data['jam_kirim'],
            $data['jam_ambil'],
            $data['tekanan_kirim'],
            $data['tekanan_ambil'],
            $data['created_by']
        );
        $query = $this->db->query($sql, $params);
        return ($query !== false);
    }
    public function update($id, $data) {
        $sql = "UPDATE transaksi_pengiriman SET
                    id_customer = ?,
                    id_rc = ?,
                    jam_kirim = ?,
                    jam_ambil = ?,
                    tekanan_kirim = ?,
                    tekanan_ambil = ?,
                    updated_date = GETDATE()
                WHERE id_transaksi = ?";
        $params = array(
            $data['id_customer'],
            $data['id_rc'],
            $data['jam_kirim'],
            $data['jam_ambil'],
            $data['tekanan_kirim'],
            $data['tekanan_ambil'],
            $id
        );
        return $this->db->query($sql, $params);
    }
    public function delete($id) {
        $sql = "DELETE FROM transaksi_pengiriman WHERE id_transaksi = ?";
        return $this->db->query($sql, array($id));
    }
    public function get_filtered($month = null) {
        $sql = "SELECT 
                    t.*
                FROM transaksi_pengiriman t
                WHERE t.status_pengiriman = 'DELIVERED'";
        if ($month) {
            $sql .= " AND YEAR(t.tanggal) = YEAR(?) AND MONTH(t.tanggal) = MONTH(?)";
            $sql .= " ORDER BY t.tanggal DESC";
            $query = $this->db->query($sql, array($month, $month));
        } else {
            $sql .= " ORDER BY t.tanggal DESC";
            $query = $this->db->query($sql);
        }
        return $query->result_array();
    }
}
