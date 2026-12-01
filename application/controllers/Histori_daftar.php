<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Histori_daftar extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('model_peserta');
        $this->load->model('model_pendaftaran');
        $this->load->model('model_program_kursus');
    }

    public function index()
    {
        //$data['data_pendaftaran']=$this->model_pendaftaran->view_data_pendaftaran();

        $data = array('title' => 'Halaman Dashboard Administrator - E-commerce',
            'isi' => 'Pendaftaran/histori_daftar',
            'data_pendaftaran' => $this->model_pendaftaran->view_data_pendaftaran()
            );

        //$this->model_pendaftaran->view_data_pendaftaran();
        $this->load->view('Layout/Wrapper', $data);
    }

    public function hapus($nopendaftaran)
    {
        $this->model_pendaftaran->hapus_pendaftaran($nopendaftaran);
        $this->session->set_flashdata('pesan','<div class="alert alert-success" role="alert">Data Berhasil Dihapus</div>');
        redirect('histori_daftar');
    }
}
?>
