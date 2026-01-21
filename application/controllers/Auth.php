<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property Auth_model $auth_model
 */
class Auth extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('auth_model');
        $this->load->library('session');
        $this->load->helper('url');
    }
    
    public function login() {
        // Jika sudah login, redirect ke dashboard
        if ($this->session->userdata('logged_in') === TRUE) {
            redirect('dashboard');
        }
        
        $data['title'] = 'Login';
        $this->load->view('auth/login', $data);
    }
    
    public function do_login() {
        $username = $this->input->post('username', TRUE);
        $password = $this->input->post('password', TRUE);
        
        if (empty($username) || empty($password)) {
            $this->session->set_flashdata('error', 'Username dan Password wajib diisi');
            redirect('login');
        }
        
        $user = $this->auth_model->check_login($username, $password);
        
        if ($user) {
            // Set session
            $session_data = array(
                'user_id' => $user['id_user'],
                'username' => $user['username'],
                'nama_lengkap' => $user['nama_lengkap'],
                'role' => $user['role'],
                'logged_in' => TRUE
            );
            
            $this->session->set_userdata($session_data);
            
            redirect('dashboard');
        } else {
            $this->session->set_flashdata('error', 'Username atau Password salah');
            redirect('login');
        }
    }
    
    public function logout() {
        $this->session->sess_destroy();
        redirect('login');
    }
}