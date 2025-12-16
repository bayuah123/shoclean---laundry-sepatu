<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Data_user extends CI_Model {
	
	public function get_data() {
		return $this->db->get('user');
	}

    public function get_data_by_id($user_id) {
        $this->db->where('user_id', $user_id);
        return $this->db->get('user')->row();
    }

    
    public function register($namauser, $alamat, $notel, $email, $password, $role_id, $is_active, $date_end){
            // Proses pendaftaran
            $data = array(
                'namauser' => $namauser,
                'alamat' => $alamat,
                'notel' => $notel,
                'email' => $email,
                'password' => $password,
                'role_id' => $role_id,
                'is_active' => $is_active,
                'date_created' => date('Y-m-d'),
                'date_end' => $date_end,
            );
    
            $this->db->insert('user', $data);
            return $this->db->insert();
    }
    
    public function activateAccount($user_id)
    {
        // Aktivasi akun
        $data = array(
            'is_active' => 1,
        );

        $this->db->where('id_user', $user_id);
        $this->db->update('user', $data);
    }

    public function change_role_and_date($user_id) {
        // Ambil tanggal sekarang
        $current_date = date('Y-m-d');

        // Tambahkan 6 bulan ke tanggal sekarang
        $date_end = date('Y-m-d', strtotime('+6 months', strtotime($current_date)));

        // Lakukan update ke database
        $data = array(
            'role_id' => 1,
            'date_end' => $date_end
        );

        // Gantikan 'table_name' dengan nama tabel Anda
        $this->db->where('user_id', $user_id);
        $this->db->update('user', $data);
    }

    public function update_data($user_id, $data, $table){
		$where = array('user_id' => $user_id);
		$this->db->where($where);
		return $this->db->update($table, $data);
	}
}

