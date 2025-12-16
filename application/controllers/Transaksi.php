<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaksi extends CI_Controller {

    function __construct(){
        parent::__construct();
        $this->load->library('form_validation');
        $this->load->model('data_transaksi');
        $this->load->model('data_pelanggan');
        $this->load->model('data_karyawan');
        $this->load->model('data_paket');
    }

    public function index() {
        $useri = $this->session->userdata('user_id');
        $data['user_posts'] = $this->data_transaksi->getTransaksiByUser($useri);
        $data['data_karyawan'] = $this->data_karyawan->getKaryawanByUserId($useri);
        $user['email'] = $this->session->userdata('email');
        $data['data_paket'] = $this->data_paket->getPaketByUserId($useri);
        $data['data_transaksi'] = $this->data_transaksi->get_data()->result();
        $data['data_pelanggan'] = $this->data_pelanggan->getPelangganByUserId($useri);
        
        $this->load->view('header');
        $this->load->view('navigation', $user);
        $this->load->view('transaksi', $data);
        $this->load->view('footer');
        $this->load->view('source');
    }

    public function add() {
        $info['datatype'] = 'transaksi';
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

        $transaksi_id = $this->input->post('transaksi_id');
        $pelanggan_id = $this->input->post('pelanggan_id');
        $karyawan_id = $this->input->post('karyawan_id');
        $paket_id = $this->input->post('paket_id');
        $berat = $this->input->post('berat');
        $tgl_order = $this->input->post('tgl_order');
        $tgl_selesai = $this->input->post('tgl_selesai');

        date_default_timezone_set("Asia/Jakarta");
        $transaksi_id = date('YmdHis');

        $this->load->view('header');

        $where = array(
            'transaksi_id' => $transaksi_id
        );

        $data_paket = $this->data_paket->getPaketById($paket_id)->row();
        $records = $this->data_transaksi->get_records($where)->result();

        if (count($records) == 0) {
            $data = array(
                'transaksi_id' => $transaksi_id,
                'pelanggan_id' => $pelanggan_id,
                'karyawan_id' => $karyawan_id,
                'paket_id' => $paket_id,
                'berat' => $berat,
                'total' => $berat * $data_paket->harga,
                'tgl_order' => $tgl_order,
                'tgl_selesai' => $tgl_selesai,
                'user_id' => $user_id
            );
            $action = $this->data_transaksi->insert_data($data, 'transaksi');
            $this->load->view('notifications/insert_success', $info);
                
        } else {
            $this->load->view('notifications/insert_failed', $info);
        }
        $this->load->view('source');    
    }

    public function edit() {
        $info['datatype'] = 'transaksi';
        $info['operation'] = 'Ubah';
        
        $transaksi_id = $this->input->post('transaksi_id');
        $pelanggan_id = $this->input->post('pelanggan_id');
        $karyawan_id = $this->input->post('karyawan_id');
        $paket_id = $this->input->post('paket_id');
        $berat = $this->input->post('berat');
        $tgl_order = $this->input->post('tgl_order');
        $tgl_selesai = $this->input->post('tgl_selesai');
        $user_id = $this->session->userdata('user_id');
    
        $this->load->view('header');

        $data_paket = $this->data_paket->getPaketById($paket_id)->row();
        
        $data = array(
            'transaksi_id' => $transaksi_id,
            'pelanggan_id' => $pelanggan_id,
            'karyawan_id' => $karyawan_id,
            'paket_id' => $paket_id,
            'berat' => $berat,
            'total' => $berat * $data_paket->harga,
            'tgl_order' => $tgl_order,
            'tgl_selesai' => $tgl_selesai,
            'user_id' => $user_id
        );

        $action = $this->data_transaksi->update_data($transaksi_id, $data, 'transaksi');

        if ($action) {
            $this->load->view('notifications/update_success', $info);
        } else {
            $this->load->view('notifications/update_failed', $info);
        }

        $this->load->view('source');    
    }

    public function done() {
        $info['datatype'] = 'transaksi';
        $info['operation'] = 'Ubah';
        
        $transaksi_id = $this->uri->segment('3');
        $tgl_selesai = date('Y-m-d'); // Tambahkan tgl selesai order

        $action = $this->db->query("UPDATE transaksi SET tgl_selesai = '$tgl_selesai' WHERE transaksi_id = '$transaksi_id'");

        $this->load->view('header');
        if ($action) {
            $this->load->view('notifications/insert_success', $info);
        } else {
            $this->load->view('notifications/insert_failed', $info);
        }    
        $this->load->view('source');    
    }

    public function delete() {
        $info['datatype'] = 'transaksi';

        $transaksi_id = $this->uri->segment('3');

        $where = array(
            'transaksi_id' => $transaksi_id
        );

        $this->load->view('header');

        $action = $this->data_transaksi->delete_data($where, 'transaksi');
        if ($action) {
            $this->load->view('notifications/delete_success', $info);
        } else {
            $this->load->view('notifications/delete_failed', $info);
        }

        $this->load->view('source');
    }

    public function laporan() {
        $user['email'] = $this->session->userdata('email');
        $this->load->view('header');
        $this->load->view('navigation', $user);
        $this->load->view('laporan/laporan_filter_transaksi');
        $this->load->view('footer');
        $this->load->view('source');
    }

    public function laporan_filter() {
        $user['email'] = $this->session->userdata('email');
        $useri = $this->session->userdata('user_id');
        $data['user_posts'] = $this->data_transaksi->getPostsByUser($useri);
        $dari = $this->input->post('dari');
        $sampai = $this->input->post('sampai');

        $data['data_transaksi'] = $this->data_transaksi->filter($dari, $sampai)->result();

        $this->load->view('header');
        $this->load->view('navigation', $user);
        $this->load->view('laporan/laporan_transaksi', $data);
        $this->load->view('footer');
        $this->load->view('source');
    }

    function print() {    
        $dari = $this->uri->segment('3');
        $sampai = $this->uri->segment('4');

        $useri = $this->session->userdata('user_id');
        $data['user_posts'] = $this->data_transaksi->getPostsByUser($useri);
        $data['dari'] = $dari;
        $data['sampai'] = $sampai;
        $data['data_transaksi'] = $this->data_transaksi->filter($dari, $sampai)->result();
        
        $this->load->view('print/transaksi', $data);
    }

    function print_nota() {    
        $transaksi_id = $this->uri->segment('3');
        $useri = $this->session->userdata('user_id');
        $data['user_posts'] = $this->data_transaksi->getPostsByUser($useri);

        $where = array(
            'transaksi_id' => $transaksi_id
        );
        $data['data_transaksi'] = $this->data_transaksi->get_full_records($where)->result();
        
        $this->load->view('print/nota_transaksi', $data);
    }

    function cetak_pdf() {
        $this->load->library('dompdf_gen');
        $useri = $this->session->userdata('user_id');
        $data['user_posts'] = $this->data_transaksi->getPostsByUser($useri);
        
        $dari = $this->uri->segment('3');
        $sampai = $this->uri->segment('4');

        $data['dari'] = $dari;
        $data['sampai'] = $sampai;
        $data['data_transaksi'] = $this->data_transaksi->filter($dari, $sampai)->result();
        
        $this->load->view('pdf/transaksi', $data);
        
        $paper_size = 'A4';
        $orientation = 'landscape';
        $html = $this->output->get_output();
        $this->dompdf->set_paper($paper_size, $orientation);

        $this->dompdf->load_html($html);
        $this->dompdf->render();
        $this->dompdf->stream("Transaction_Detail.pdf", array('Attachment'=>0));
    }
}

