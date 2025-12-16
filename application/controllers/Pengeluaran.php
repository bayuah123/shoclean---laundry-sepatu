<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengeluaran extends CI_Controller {

	function __construct(){
		parent::__construct();
		$this->load->library('form_validation');
		$this->session->userdata('user_id');
		$this->load->model('data_pengeluaran');
		$this->load->model('data_karyawan');
	}

	public function index()
	{
		$user['email'] = $this->session->userdata('email');
		$useri = $this->session->userdata('user_id');
		$data['user_posts'] = $this->data_pengeluaran->getPengeluaranByUser($useri);
		$data['data_pengeluaran'] = $this->data_pengeluaran->get_data()->result();
		$data['data_karyawan'] = $this->data_karyawan->getKaryawanByUserId($useri);
		$this->load->view('header');
		$this->load->view('navigation', $user);
		$this->load->view('pengeluaran', $data);
		$this->load->view('footer');
		$this->load->view('source');
	}

	public function add()
	{
		$info['datatype'] = 'pengeluaran';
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
		
		$detail = $this->input->post('detail');
		$total = $this->input->post('total');
		$tgl_pengeluaran = $this->input->post('tgl_pengeluaran');
		$karyawan_id = $this->input->post('karyawan_id');
		$user_id = $this->session->userdata('user_id');

		$pengeluaran_id = date('YmdHis');


		$this->load->view('header');

		$where = array(
			'pengeluaran_id' => $pengeluaran_id
		);
		$records = $this->data_pengeluaran->get_records($where)->result();

		

		if (count($records) == 0) {
			$data = array(
				'pengeluaran_id' => $pengeluaran_id,				
				'detail' => $detail,
				'total' => $total,
				'tgl_pengeluaran' => $tgl_pengeluaran,
				'karyawan_id' => $karyawan_id,
				'user_id' => $user_id
			);
			$action = $this->data_pengeluaran->insert_data($data,'pengeluaran');
			$this->load->view('notifications/insert_success', $info);	
		} else {
			$this->load->view('notifications/insert_failed', $info);
		}
		$this->load->view('source');	
	}

	public function bayar_gaji()
	{
		$info['datatype'] = 'pengeluaran';
		$info['operation'] = 'Input';

		$detail = 'Employee Salary Payment '.date('F Y');
		$total = $this->data_pengeluaran->total_gaji();;
		$tgl_pengeluaran = date('Y-m-d');
		$karyawan_id = 'K001'; //Bu Rindu

		$pengeluaran_id = date('YmdHis');
		$user_id = $this->session->userdata('user_id');

		$this->load->view('header');

		$where = array(
			'pengeluaran_id' => $pengeluaran_id
		);
		$records = $this->data_pengeluaran->get_records($where)->result();

		if (count($records) == 0) {
			$data = array(
				'pengeluaran_id' => $pengeluaran_id,				
				'detail' => $detail,
				'total' => $total,
				'tgl_pengeluaran' => $tgl_pengeluaran,
				'karyawan_id' => $karyawan_id,
				'user_id' => $user_id
				
			);
			$action = $this->data_pengeluaran->insert_data($data,'pengeluaran');
			$this->load->view('notifications/insert_success', $info);	
		} else {
			$this->load->view('notifications/insert_failed', $info);
		}
		$this->load->view('source');	
	}

	public function edit()
	{
		$info['datatype'] = 'pengeluaran';
		$info['operation'] = 'Ubah';
		
		$pengeluaran_id = $this->input->post('pengeluaran_id');
		$detail = $this->input->post('detail');
		$total = $this->input->post('total');
		$tgl_pengeluaran = $this->input->post('tgl_pengeluaran');
		$karyawan_id = $this->input->post('karyawan_id');
		$user_id = $this->session->userdata('user_id');

		$this->load->view('header');

		$where = array(
			'pengeluaran_id' => $pengeluaran_id
		);
		$data = array(
			'pengeluaran_id' => $pengeluaran_id,				
			'detail' => $detail,
			'total' => $total,
			'tgl_pengeluaran' => $tgl_pengeluaran,
			'karyawan_id' => $karyawan_id,
			'user_id' => $user_id
		);
		$action = $this->data_pengeluaran->update_data($where, $data,'pengeluaran');

		if ($action) {
			$this->load->view('notifications/insert_success', $info);
		} else {
			$this->load->view('notifications/insert_failed', $info);
		}

			
		$this->load->view('source');	
	}

	public function delete()
	{
		$info['datatype'] = 'pengeluaran';

		$pengeluaran_id = $this->uri->segment('3');

		$where = array(
			'pengeluaran_id' => $pengeluaran_id
		);

		$this->load->view('header');

		$action = $this->data_pengeluaran->delete_data($where, 'pengeluaran');
		if ($action) {
			$this->load->view('notifications/delete_success', $info);
		} else {
			$this->load->view('notifications/delete_failed', $info);
		}

		$this->load->view('source');
	}

	public function laporan()
	{
		$user['email'] = $this->session->userdata('email');
		$this->load->view('header');
		$this->load->view('navigation', $user);
		$this->load->view('laporan/laporan_filter_pengeluaran');
		$this->load->view('footer');
		$this->load->view('source');
	}

	public function laporan_filter()
	{
		$user['email'] = $this->session->userdata('email');
		$useri = $this->session->userdata('user_id');
		$data['user_posts'] = $this->data_pengeluaran->getPostsByUser($useri);
		$dari = $this->input->post('dari');
		$sampai = $this->input->post('sampai');

		$data['data_pengeluaran'] = $this->data_pengeluaran->filter($dari, $sampai)->result();

		$this->load->view('header');
		$this->load->view('navigation', $user);
		$this->load->view('laporan/laporan_pengeluaran', $data);
		$this->load->view('footer');
		$this->load->view('source');
	}

	function print() {	

		$dari = $this->uri->segment('3');
		$sampai = $this->uri->segment('4');

		$useri = $this->session->userdata('user_id');
		$data['user_posts'] = $this->data_pengeluaran->getPostsByUser($useri);
		$data['dari'] = $dari;
		$data['sampai'] = $sampai;
		$data['data_pengeluaran'] = $this->data_pengeluaran->filter($dari, $sampai)->result();
		
		$this->load->view('print/pengeluaran', $data);
	}

	function cetak_pdf() {
		$this->load->library('dompdf_gen');
		$useri = $this->session->userdata('user_id');
		$data['user_posts'] = $this->data_pengeluaran->getPostsByUser($useri);
		
		$dari = $this->uri->segment('3');
		$sampai = $this->uri->segment('4');

		$data['dari'] = $dari;
		$data['sampai'] = $sampai;
		$data['data_pengeluaran'] = $this->data_pengeluaran->filter($dari, $sampai)->result();
		
		$this->load->view('pdf/pengeluaran', $data);
		
		$paper_size = 'A4';
		$orientation = 'landscape';
		$html = $this->output->get_output();
		$this->dompdf->set_paper($paper_size, $orientation);

		$this->dompdf->load_html($html);
		$this->dompdf->render();
		$this->dompdf->stream("Expenditure_Data.pdf", array('Attachment'=>0));
	}
}
