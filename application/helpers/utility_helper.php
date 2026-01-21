<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('format_rupiah')) {
    function format_rupiah($amount) {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}

if (!function_exists('format_rupiah_short')) {
    function format_rupiah_short($amount) {
        if ($amount >= 1000000000) {
            return 'Rp ' . number_format($amount / 1000000000, 1, ',', '.') . 'M';
        } elseif ($amount >= 1000000) {
            return 'Rp ' . number_format($amount / 1000000, 1, ',', '.') . 'Jt';
        } elseif ($amount >= 1000) {
            return 'Rp ' . number_format($amount / 1000, 0, ',', '.') . 'Rb';
        }
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}

if (!function_exists('format_date')) {
    function format_date($date, $format = DISPLAY_DATE_FORMAT) {
        if (empty($date)) return '-';
        return date($format, strtotime($date));
    }
}

if (!function_exists('format_number')) {
    function format_number($number, $decimals = 2) {
        return number_format($number, $decimals, '.', ',');
    }
}

if (!function_exists('is_logged_in')) {
    function is_logged_in() {
        $CI =& get_instance();
        return $CI->session->userdata('logged_in') === TRUE;
    }
}

if (!function_exists('get_username')) {
    function get_username() {
        $CI =& get_instance();
        return $CI->session->userdata('username');
    }
}

if (!function_exists('set_message')) {
    function set_message($type, $message) {
        $CI =& get_instance();
        $CI->session->set_flashdata('message', array(
            'type' => $type,
            'text' => $message
        ));
    }
}

if (!function_exists('get_message')) {
    function get_message() {
        $CI =& get_instance();
        $message = $CI->session->flashdata('message');
        if ($message) {
            $type_class = '';
            switch($message['type']) {
                case 'success': $type_class = 'alert-success'; break;
                case 'error': $type_class = 'alert-danger'; break;
                case 'warning': $type_class = 'alert-warning'; break;
                case 'info': $type_class = 'alert-info'; break;
                default: $type_class = 'alert-info';
            }
            return '<div class="alert ' . $type_class . ' alert-dismissible fade show" role="alert">
                        ' . $message['text'] . '
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>';
        }
        return '';
    }
}

if (!function_exists('json_response')) {
    function json_response($status, $message, $data = null) {
        $response = array(
            'status' => $status,
            'message' => $message
        );
        if ($data !== null) {
            $response['data'] = $data;
        }
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
}