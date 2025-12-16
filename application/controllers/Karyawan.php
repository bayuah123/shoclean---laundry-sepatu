<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Karyawan extends CI_Controller {

	function __construct(){
		parent::__construct();
		$this->load->library('form_validation');
		$this->load->model('data_karyawan');
	}

	public function index()
	{
		$user['email'] = $this->session->userdata('email');
		$data['data_karyawan'] = $this->data_karyawan->get_data()->result();
		$useri = $this->session->userdata('user_id');
		$data['user_posts'] = $this->data_karyawan->getPostsByUser($useri);
		$this->load->view('header');
		$this->load->view('navigation', $user);
		$this->load->view('karyawan', $data);
		$this->load->view('footer');
		$this->load->view('source');
	}

	public function add()
	{
		$info['datatype'] = 'karyawan';
		$info['operation'] = 'Input';

		$user_id = $this->session->userdata('user_id');
        $role_id = $this->session->userdata('role_id'); // Assuming role_id is stored in session

        // Check daily input limit for role_id 2
        if ($role_id == 2) {
            $today = date('Y-m-d');
            $session_key = 'daily_input_count_' . $today;

            // Initialize the daily input count if it doesn't exist
            if (!$this->session->userdata($session_key)) {
                $this->session->set_userdata($session_key, 0);
            }

            $daily_input_count = $this->session->userdata($session_key);

            if ($daily_input_count >= 10) {
                $this->load->view('header');
				$this->load->view('notifications/daily_limit_day', $info);
                $this->load->view('source');
                return;
            }

            // Increment the daily input count
            $this->session->set_userdata($session_key, $daily_input_count + 1);
        }
		
		$nama_karyawan = $this->input->post('nama_karyawan');
		$jeniskelamin = $this->input->post('jeniskelamin');
		$alamat = $this->input->post('alamat');
		$no_hp = $this->input->post('no_hp');
		$gaji_perbulan = $this->input->post('gaji_perbulan');
		$tgl_bergabung = $this->input->post('tgl_bergabung');
		$tgl_berhenti = $this->input->post('tgl_berhenti');
		$karyawan_id = $this->input->post('karyawan_id');
		$user_id = $this->session->userdata('user_id');

		$karyawan_id = date('YmdHis');
		$where = array(
			'karyawan_id' => $karyawan_id
		);
		$records = $this->data_karyawan->get_records($where)->result();

		$aktif = 1;

		if ($tgl_berhenti == null) {
			$aktif = 0;
		}

		$this->load->view('header');

		$records = $this->data_karyawan->get_records($karyawan_id)->result();
		if (count($records) == 0) {
			$data = array(
				'karyawan_id' => $karyawan_id,
				'nama_karyawan' => $nama_karyawan,
				'jeniskelamin' => $jeniskelamin,
				'alamat' => $alamat,
				'no_hp' => $no_hp,
				'gaji_perbulan' => $gaji_perbulan,
				'tgl_bergabung' => $tgl_bergabung,
				'tgl_berhenti' => $tgl_berhenti,
				'aktif' => $aktif,
				'user_id' => $user_id
			);
			$action = $this->data_karyawan->insert_data($data,'karyawan');
			$this->load->view('notifications/insert_success', $info);	
		} else {
			$this->load->view('notifications/insert_failed', $info);
		}
		$this->load->view('source');	
	}

	public function edit()
	{

		
		$info['datatype'] = 'karyawan';
		$info['operation'] = 'Ubah';
		
		$karyawan_id = $this->input->post('karyawan_id');
		$nama_karyawan = $this->input->post('nama_karyawan');
		$jeniskelamin = $this->input->post('jeniskelamin');
		$alamat = $this->input->post('alamat');
		$no_hp = $this->input->post('no_hp');
		$gaji_perbulan = $this->input->post('gaji_perbulan');
		$tgl_bergabung = $this->input->post('tgl_bergabung');
		$tgl_berhenti = $this->input->post('tgl_berhenti');
		$aktif = 0;
		$user_id = $this->session->userdata('user_id');

		if ($tgl_berhenti == null) {
			$aktif = 1;
		}

		$this->load->view('header');

		$where = array(
			'transaksi_id' => $karyawan_id,
			'user_id' => $user_id // Tambahkan kondisi untuk memastikan transaksi yang diedit dimiliki oleh pengguna yang sedang masuk
		);

		$data = array(
			'karyawan_id' => $karyawan_id,
			'nama_karyawan' => $nama_karyawan,
			'jeniskelamin' => $jeniskelamin,
			'alamat' => $alamat,
			'no_hp' => $no_hp,
			'gaji_perbulan' => $gaji_perbulan,
			'tgl_bergabung' => $tgl_bergabung,
			'tgl_berhenti' => $tgl_berhenti,
			'aktif' => $aktif,
			'user_id' => $user_id
			
			
		);
		$action = $this->data_karyawan->update_data($karyawan_id, $data,'karyawan');

		if ($action) {
			$this->load->view('notifications/insert_success', $info);
		} else {
			$this->load->view('notifications/insert_failed', $info);
		}

		$this->load->view('source');	
	}

	public function delete()
	{
		$info['datatype'] = 'karyawan';

		$karyawan_id = $this->uri->segment('3');

		$this->load->view('header');

		$action = $this->data_karyawan->delete_data($karyawan_id, 'karyawan');
		if ($action) {
			$this->load->view('notifications/delete_success', $info);
		} else {
			$this->load->view('notifications/delete_failed', $info);
		}

		$this->load->view('source');
	}

	public function laporan()
	{
		$useri = $this->session->userdata('user_id');
		$user['email'] = $this->session->userdata('email');
		$this->load->view('header');
		$this->load->view('navigation', $user);
		$this->load->view('laporan/laporan_filter_karyawan');
		$this->load->view('footer');
		$this->load->view('source');
	}

	public function laporan_filter()
	{
		$user['email'] = $this->session->userdata('email');
		$useri = $this->session->userdata('user_id');
		$data['user_posts'] = $this->data_karyawan->getPostsByUser($useri);

		$dari = $this->input->post('dari');
		$sampai = $this->input->post('sampai');

		$data['data_karyawan'] = $this->data_karyawan->filter($dari, $sampai)->result();

		$this->load->view('header');
		$this->load->view('navigation', $user);
		$this->load->view('laporan/laporan_karyawan', $data);
		$this->load->view('footer');
		$this->load->view('source');
	}

	function print() {	
		
		$useri = $this->session->userdata('user_id');
		$data['user_posts'] = $this->data_karyawan->getPostsByUser($useri);
		$dari = $this->uri->segment('3');
		$sampai = $this->uri->segment('4');

		$data['dari'] = $dari;
		$data['sampai'] = $sampai;
		$data['data_karyawan'] = $this->data_karyawan->filter($dari, $sampai)->result();
		
		$this->load->view('print/karyawan', $data);
	}

}
