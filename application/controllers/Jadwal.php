<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property Pengiriman_model $pengiriman_model
 * @property Master_model $master_model
 */
class Jadwal extends Admin_Controller {
    
	public function __construct() {
		parent::__construct();
		$this->load->model('pengiriman_model');
		$this->load->model('master_model');
	}
    
	public function index() {
		$data['title'] = 'Jadwal Pengiriman';
		$data['jadwal'] = $this->pengiriman_model->get_all_jadwal();
        
		$this->load->view('templates/header', $data);
		$this->load->view('templates/sidebar');
		$this->load->view('templates/topbar');
		$this->load->view('jadwal/index', $data);
		$this->load->view('templates/footer');
	}
    
	public function calendar() {
		$data['title'] = 'Kalender Jadwal Pengiriman';
        
		$this->load->view('templates/header', $data);
		$this->load->view('templates/sidebar');
		$this->load->view('templates/topbar');
		$this->load->view('jadwal/calendar', $data);
		$this->load->view('templates/footer');
	}
    
	public function create() {
		$data['title'] = 'Jadwal Pengiriman - Create';
		$data['customers'] = $this->master_model->get_all_customers();
		$data['rc_units'] = $this->master_model->get_all_rc_units();
        
		$this->load->view('templates/header', $data);
		$this->load->view('templates/sidebar');
		$this->load->view('templates/topbar');
		$this->load->view('jadwal/create', $data);
		$this->load->view('templates/footer');
	}
    
	public function store() {
		$this->form_validation->set_rules('id_customer', 'Customer', 'required');
		$this->form_validation->set_rules('tanggal_rencana', 'Tanggal Rencana', 'required');
		$this->form_validation->set_rules('estimasi_sm3', 'Estimasi SM3', 'required|numeric');
        
		if ($this->form_validation->run() == FALSE) {
			set_message('error', validation_errors());
			redirect('jadwal/create');
		}
        
		// Get data from form
		$data = $this->input->post();
        
		// Get customer name from database
		$customer = $this->master_model->get_customer_by_id($data['id_customer']);
		if ($customer) {
			$data['customer_name'] = $customer['nama_customer'];
		}
        
		$result = $this->pengiriman_model->create_jadwal($data);
        
		if ($result) {
			set_message('success', 'Jadwal berhasil disimpan');
			redirect('jadwal');
		} else {
			set_message('error', 'Gagal menyimpan jadwal');
			redirect('jadwal/create');
		}
	}
    
	public function edit($id) {
		$data['title'] = 'Jadwal Pengiriman - Edit';
		$data['jadwal'] = $this->pengiriman_model->get_jadwal_by_id($id);
		$data['customers'] = $this->master_model->get_all_customers();
		$data['rc_units'] = $this->master_model->get_all_rc_units();
        
		if (!$data['jadwal']) {
			set_message('error', 'Data tidak ditemukan');
			redirect('jadwal');
		}
        
		$this->load->view('templates/header', $data);
		$this->load->view('templates/sidebar');
		$this->load->view('templates/topbar');
		$this->load->view('jadwal/edit', $data);
		$this->load->view('templates/footer');
	}
    
	public function update($id) {
		$this->form_validation->set_rules('id_customer', 'Customer', 'required');
		$this->form_validation->set_rules('tanggal_rencana', 'Tanggal Rencana', 'required');
		$this->form_validation->set_rules('estimasi_sm3', 'Estimasi SM3', 'required|numeric');
        
		if ($this->form_validation->run() == FALSE) {
			set_message('error', validation_errors());
			redirect('jadwal/edit/' . $id);
		}
        
		// Get data from form
		$data = $this->input->post();
        
		// Get customer name from database
		$customer = $this->master_model->get_customer_by_id($data['id_customer']);
		if ($customer) {
			$data['customer_name'] = $customer['nama_customer'];
		}
        
		$result = $this->pengiriman_model->update_jadwal($id, $data);
        
		if ($result) {
			set_message('success', 'Jadwal berhasil diupdate');
			redirect('jadwal');
		} else {
			set_message('error', 'Gagal mengupdate jadwal');
			redirect('jadwal/edit/' . $id);
		}
	}
    
	public function delete($id) {
		$result = $this->pengiriman_model->delete_jadwal($id);
        
		if ($result) {
			set_message('success', 'Jadwal berhasil dihapus');
		} else {
			set_message('error', 'Gagal menghapus jadwal');
		}
        
		redirect('jadwal');
	}
}
