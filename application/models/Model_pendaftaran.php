<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_pendaftaran extends CI_Model {

    public function view_data_pendaftaran()
    {
        $this->db->select('*');
        $this->db->from('pendaftaran');
        $this->db->join('peserta','peserta.nopeserta = pendaftaran.nopeserta');
        $this->db->join('program_kursus','program_kursus.idprogramkursus = pendaftaran.idprogramkursus');
        return $this->db->get()->result_array();
    }

    public function hapus_pendaftaran($nopendaftaran)
    {
        $this->db->where('nopendaftaran',$nopendaftaran);
        $this->db->delete('pendaftaran');
    }

    public function generate_nopendaftaran()
    {
        $this->db->select_max('nopendaftaran');
        $data = $this->db->get('pendaftaran')->row_array();

        if ($data['nopendaftaran']) {
            $no = (int) substr($data['nopendaftaran'], 2) + 1;
            return 'PD' . str_pad($no, 3, '0', STR_PAD_LEFT);
        } else {
            return 'PD001';
        }
    }

    public function insert_pendaftaran($data)
    {
        return $this->db->insert('pendaftaran', $data);
    }

}
?>
