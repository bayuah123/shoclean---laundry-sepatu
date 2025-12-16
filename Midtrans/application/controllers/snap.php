<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Snap extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $params = array('server_key' => 'SB-Mid-server-jTb0xSIQ8qTjuWAH2WPg8zeZ', 'production' => false);
        $this->load->library('midtrans');
        $this->midtrans->config($params);
        $this->load->helper('url');
        $this->load->model('data_transaksi'); // Pastikan nama model sesuai dengan yang Anda buat
    }

    public function index()
    {
        $this->load->view('checkout_snap');
    }

    public function token()
    {
        $transaksi_id = $this->input->post('transaksi_id'); // Dapatkan ID transaksi dari input POST

        // Ambil data transaksi dari database
        $transaksi = $this->data_transaksi->get_transaksi($transaksi_id);

        if (!$transaksi) {
            show_error('Transaksi tidak ditemukan');
        }

        // Buat detail transaksi
        $transaction_details = array(
            'order_id' => $transaksi->transaksi_id,
            'gross_amount' => $transaksi->total,
        );

        // Detail item
        $item_details = array(
            array(
                'id' => $transaksi->paket_id,
                'price' => $transaksi->total,
                'quantity' => 1, $transaksi->berat,
                'name' => "Paket " . $transaksi->nama_paket
            )
        );

        // Detail pelanggan
        $customer_details = array(
            'first_name' => $transaksi->nama_pelanggan,
            'phone' => $transaksi->no_hp,
			'billing_address' => array(
			'first_name' => 'Shoclean',
                'address' => 'Yogyakarta',
                'phone' => '084583468362',
                'country_code' => 'IDN'
            )
        );

        // Data untuk request token
        $credit_card['secure'] = true;
        $time = time();
        $custom_expiry = array(
            'start_time' => date("Y-m-d H:i:s O",$time),
            'unit' => 'minute',
            'duration'  => 60
        );

        $transaction_data = array(
            'transaction_details' => $transaction_details,
            'item_details' => $item_details,
            'customer_details' => $customer_details,
            'credit_card' => $credit_card,
            'expiry' => $custom_expiry
        );

        $snapToken = $this->midtrans->getSnapToken($transaction_data);
        echo json_encode(array('token' => $snapToken));
    }

    public function finish()
    {
        $result = json_decode($this->input->post('result_data'), true);
        echo 'RESULT <br><pre>';
        print_r($result);
        echo '</pre>';
    }
}
