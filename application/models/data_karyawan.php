<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Data_karyawan extends CI_Model {

    public function get_data() {
        return $this->db->get('karyawan');
    }

    public function getPostsByUser($user_id) {
        $this->db->where('user_id', $user_id);
        return $this->db->get('karyawan')->result();
    }

    public function count_rows() {
        return $this->db->count_all('karyawan');
    }

    public function get_records($where) {
        $this->db->where($where);
        return $this->db->get('karyawan');
    }

    public function filter($dari, $sampai) {
        $this->db->where("(tgl_berhenti >= '$dari' AND tgl_berhenti <= '$sampai') OR (tgl_bergabung <= '$sampai' AND tgl_berhenti = '0000-00-00')");
        $this->db->where('aktif <=', 1);
        return $this->db->get('karyawan')->result();
    }

    public function insert_data($data, $table) {
        $this->db->insert($table, $data);
    }

    public function update_data($where, $data, $table) {
        $this->db->where($where);
        return $this->db->update($table, $data);
    }

    public function delete_data($where, $table) {
        $this->db->where($where);
        return $this->db->delete($table);
    }

    public function getKaryawanByUserId($user_id) {
        $this->db->where('user_id', $user_id);
        return $this->db->get('karyawan')->result_array();
    }

}
