<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class History_pembayaran extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('model_kwitansi');
        $this->load->model('model_pendaftaran');
        $this->load->model('model_program_kursus');
    }

    public function index()
    {
        $data = array(
            'title'         => 'History Pembayaran - Rumah Belajar Kursus',
            'isi'           => 'Pendaftaran/history_pembayaran',
            'data_kwitansi' => $this->model_kwitansi->view_data_kwitansi()
        );

        $this->load->view('Layout/Wrapper', $data);
    }
}
?>
