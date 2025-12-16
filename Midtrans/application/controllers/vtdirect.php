<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Vtdirect extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $params = array('server_key' => 'your_server_key', 'production' => false);
        $this->load->library('veritrans');
        $this->veritrans->config($params);
        $this->load->helper('url');
        $this->load->model('Transaksi_model'); // Load model transaksi
    }

    public function index()
    {
        $this->load->view('checkout_with_3ds');
    }

    public function vtdirect_cc_charge()
    {
        $transaksi_id = $this->input->post('transaksi_id'); // Ambil ID transaksi dari input
        $token_id = $this->input->post('token_id'); // Ambil token dari input

        // Ambil data transaksi dari database
        $transaksi = $this->Transaksi_model->get_transaksi($transaksi_id);

        if (!$transaksi) {
            show_error('Transaksi tidak ditemukan');
        }

        // Buat detail transaksi
        $transaction_details = array(
            'order_id' => $transaksi->transaksi_id,
            'gross_amount' => $transaksi->total // Total amount from database
        );

        // Detail item
        $items = [
            array(
                'id' => $transaksi->paket_id,
                'price' => $transaksi->total / $transaksi->berat, // Assuming total is the sum of all items
                'quantity' => $transaksi->berat, // Quantity from database
                'name' => "Paket " . $transaksi->nama_paket // Name of the package
            )
        ];

        // Alamat penagihan
        $billing_address = array(
            'first_name' => 'Shoclean',
            'address' => 'Sleman',
            'city' =>'Yogyarta', // Assuming you have city field
            'phone' => '084765834583',
            'country_code' => 'IDN'
        );

        // Detail pelanggan
        $customer_details = array(
            'first_name' => $transaksi->nama_pelanggan,
            'phone' => $transaksi->no_hp,
            'billing_address' => $billing_address,
        );

        // Data transaksi
        $transaction_data = array(
            'payment_type' => 'credit_card', 
            'credit_card' => array(
                'token_id' => $token_id,
                'bank' => 'bni'
            ),
            'transaction_details' => $transaction_details,
            'item_details' => $items,
            'customer_details' => $customer_details
        );

        try {
            $response = $this->veritrans->vtdirect_charge($transaction_data);
        } catch (Exception $e) {
            echo $e->getMessage();
            return;
        }

        if ($response) {
            if ($response->transaction_status == "capture") {
                echo "Transaksi berhasil. <br />";
                echo "Status transaksi untuk order id ".$response->order_id.": ".$response->transaction_status;
            } else if ($response->transaction_status == "deny") {
                echo "Transaksi ditolak. <br />";
                echo "Status transaksi untuk order id ".$response->order_id.": ".$response->transaction_status;
            } else if ($response->transaction_status == "challenge") {
                echo "Transaksi dalam challenge. <br />";
                echo "Status transaksi untuk order id ".$response->order_id.": ".$response->transaction_status;
            } else {
                echo "Terjadi kesalahan pada data transaksi yang dikirim.<br />";
                echo "Status message: [".$response->status_code."] ".$response->status_message;
            }

            echo "<h3>Detail transaksi:</h3>";
            echo "<pre>";
            print_r($response);
            echo "</pre>";
        }
    }
}
