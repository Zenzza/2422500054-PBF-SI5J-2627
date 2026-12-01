<?php
class Login_model extends CI_Model {
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function get_data_peserta($email, $password) {
        $query = $this->db->get_where('peserta', array(
            'email' => $email,
            'password' => $password
        ));
        if ($query->num_rows() > 0) {
            return $query->result();
        }
        return false;
    }

    public function generate_nopeserta() {
        $this->db->select_max('nopeserta');
        $this->db->like('nopeserta', 'PS', 'after');
        $data = $this->db->get('peserta')->row_array();

        if (!empty($data['nopeserta'])) {
            $no = (int) substr($data['nopeserta'], 2) + 1;
            return 'PS' . str_pad($no, 3, '0', STR_PAD_LEFT);
        } else {
            return 'PS001';
        }
    }
}
?>