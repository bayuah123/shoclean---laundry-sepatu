<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    // Fungsi untuk memperbarui masa aktif akun dan role_id
    public function update_subscription_date($user_id, $months) {
        // Ambil tanggal akhir saat ini
        $this->db->select('date_end');
        $this->db->where('user_id', $user_id);
        $query = $this->db->get('users');
        $user = $query->row();

        if ($user) {
            $current_end_date = new DateTime($user->date_end);
            $current_end_date->add(new DateInterval('P'.$months.'M')); // Tambah jumlah bulan
            $new_end_date = $current_end_date->format('Y-m-d');

            $data = array(
                'date_end' => $new_end_date,
                'role_id' => 1
            );
            $this->db->where('user_id', $user_id);
            return $this->db->update('users', $data);
        } else {
            return false;
        }
    }
}
