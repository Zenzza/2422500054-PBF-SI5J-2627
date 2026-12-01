<?php
class Pendaftaran extends CI_Controller {
    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_pendaftaran');
        $this->load->model('model_program_kursus');
        $this->load->library('form_validation');
    }

    // ==========================
    // TAMPIL FORM
    // ==========================
    public function index()
    {
        $nopeserta = $this->session->userdata('nopeserta');
        if (!$nopeserta) {
            redirect('login');
        }

        $data = [
            'isi'               => 'Pendaftaran/pendaftaran_kursus',
            'nopendaftaran'     => $this->model_pendaftaran->generate_nopendaftaran(),
            'get_programkursus' => $this->model_program_kursus->view_data_program_kursus()
        ];

        $this->load->view('Layout/Wrapper', $data);
    }

    // ==========================
    // SIMPAN DATA
    // ==========================
    public function simpan_pendaftaran()
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->index();
        } else {
            $data = [
                'nopendaftaran'   => $this->input->post('nopendaftaran'),
                'tglregistrasi'   => $this->input->post('tglregistrasi'),
                'nopeserta'       => $this->session->userdata('nopeserta'),
                'idprogramkursus' => $this->input->post('idprogramkursus')
            ];

            $this->model_pendaftaran->insert_pendaftaran($data);
            redirect('Home');
        }
    }

    private function _rules()
    {
        $this->form_validation->set_rules('tglregistrasi','Tanggal Registrasi','required');
        $this->form_validation->set_rules('idprogramkursus','Program Kursus','required');
    }
}
?>
