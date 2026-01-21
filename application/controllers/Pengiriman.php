<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property Pengiriman_model $pengiriman_model
 * @property Master_model $master_model
 */
class Pengiriman extends Admin_Controller {
    
	public function __construct() {
		parent::__construct();
		$this->load->model('pengiriman_model');
		$this->load->model('master_model');
	}
    
	public function index() {
		$data['title'] = 'Transaksi Pengiriman';
		$data['pengiriman'] = $this->pengiriman_model->get_all();
        
		$this->load->view('templates/header', $data);
		$this->load->view('templates/sidebar');
		$this->load->view('templates/topbar');
		$this->load->view('pengiriman/index', $data);
		$this->load->view('templates/footer');
	}
    
	public function create() {
		$data['title'] = 'Transaksi Pengiriman - Create';
		$data['customers'] = $this->master_model->get_all_customers();
		$data['rc_units'] = $this->master_model->get_all_rc_units();
        
		$this->load->view('templates/header', $data);
		$this->load->view('templates/sidebar');
		$this->load->view('templates/topbar');
		$this->load->view('pengiriman/create', $data);
		$this->load->view('templates/footer');
	}
    
	public function store() {
		$this->form_validation->set_rules('id_customer', 'Customer', 'required');
		$this->form_validation->set_rules('id_rc', 'RC/Unit', 'required');
		$this->form_validation->set_rules('tanggal_kirim', 'Tanggal Kirim', 'required');
		$this->form_validation->set_rules('jam_kirim', 'Jam Kirim', 'required');
		$this->form_validation->set_rules('tekanan_kirim', 'Tekanan Kirim', 'required|numeric');
        
		if ($this->form_validation->run() == FALSE) {
			set_message('error', validation_errors());
			redirect('pengiriman/create');
		}
        
		// Prepare data untuk stored procedure
		$tanggal_kirim = $this->input->post('tanggal_kirim');
		$jam_kirim = $this->input->post('jam_kirim');
		$jam_kirim_full = $tanggal_kirim . ' ' . $jam_kirim . ':00';
        
		$data = array(
			'id_customer' => $this->input->post('id_customer'),
			'id_rc' => $this->input->post('id_rc'),
			'jam_kirim' => $jam_kirim_full,
			'jam_ambil' => null, // Belum ada pengambilan
			'tekanan_kirim' => $this->input->post('tekanan_kirim'),
			'tekanan_ambil' => null, // Belum ada pengambilan
			'created_by' => $this->session->userdata('username') ?: 'Admin'
		);
        
		// Try stored procedure first
		$result = $this->pengiriman_model->save($data);
        
		// If stored procedure fails, use manual insert as fallback
		if (!$result) {
			log_message('info', 'Stored procedure failed, using manual insert');
			$result = $this->pengiriman_model->insert_manual($data);
		}
        
		if ($result) {
			$sm3_info = isset($result['sm3']) && $result['sm3'] > 0 
				? 'SM3: ' . number_format($result['sm3'], 2) 
				: 'SM3 akan dihitung saat pengambilan';
			set_message('success', 'Transaksi berhasil disimpan! ' . $sm3_info);
			redirect('pengiriman');
		} else {
			set_message('error', 'Gagal menyimpan data. Error: ' . $this->db->error()['message']);
			redirect('pengiriman/create');
		}
	}
    
	public function edit($id) {
		$data['title'] = 'Transaksi Pengiriman - Edit';
		$data['pengiriman'] = $this->pengiriman_model->get_by_id($id);
		$data['customers'] = $this->master_model->get_all_customers();
		$data['rc_units'] = $this->master_model->get_all_rc_units();
        
		if (!$data['pengiriman']) {
			set_message('error', 'Data tidak ditemukan');
			redirect('pengiriman');
		}
        
		$this->load->view('templates/header', $data);
		$this->load->view('templates/sidebar');
		$this->load->view('templates/topbar');
		$this->load->view('pengiriman/edit', $data);
		$this->load->view('templates/footer');
	}
    
	public function update($id) {
		$this->form_validation->set_rules('id_customer', 'Customer', 'required');
		$this->form_validation->set_rules('id_rc', 'RC/Unit', 'required');
		$this->form_validation->set_rules('tanggal_kirim', 'Tanggal Kirim', 'required');
		$this->form_validation->set_rules('jam_kirim', 'Jam Kirim', 'required');
		$this->form_validation->set_rules('estimasi_sm3', 'Estimasi SM3', 'required|numeric');
        
		if ($this->form_validation->run() == FALSE) {
			set_message('error', validation_errors());
			redirect('pengiriman/edit/' . $id);
		}
        
		// Pengiriman_model does not have update(), use save() for upsert logic
		$data = $this->input->post();
		$data['id_transaksi'] = $id;
		$result = $this->pengiriman_model->save($data);
        
		if ($result) {
			set_message('success', 'Data berhasil diupdate');
			redirect('pengiriman');
		} else {
			set_message('error', 'Gagal mengupdate data');
			redirect('pengiriman/edit/' . $id);
		}
	}
    
	public function detail($id) {
		$data['title'] = 'Transaksi Pengiriman - Detail';
		$data['pengiriman'] = $this->pengiriman_model->get_by_id($id);
        
		if (!$data['pengiriman']) {
			set_message('error', 'Data tidak ditemukan');
			redirect('pengiriman');
		}
        
		$this->load->view('templates/header', $data);
		$this->load->view('templates/sidebar');
		$this->load->view('templates/topbar');
		$this->load->view('pengiriman/detail', $data);
		$this->load->view('templates/footer');
	}
    
	public function delete($id) {
		$result = $this->pengiriman_model->delete($id);
        
		if ($result) {
			set_message('success', 'Data berhasil dihapus');
		} else {
			set_message('error', 'Gagal menghapus data');
		}
        
		redirect('pengiriman');
	}
    
	public function update_status($id) {
		header('Content-Type: application/json');
        
		$status = $this->input->post('status');
		$result = $this->pengiriman_model->update_status($id, $status);
        
		echo json_encode([
			'success' => $result,
			'message' => $result ? 'Status berhasil diupdate' : 'Gagal mengupdate status'
		]);
	}
}
