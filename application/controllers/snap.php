<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Snap extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $params = array('server_key' => 'SB-Mid-server-jTb0xSIQ8qTjuWAH2WPg8zeZ', 'production' => false);
        $this->load->library('midtrans');
        $this->midtrans->config($params);
        $this->load->helper('url');    
    }

    public function index()
    {
    	$this->load->view('checkout_snap');
    }

    public function token()
        {
            $transaction_details = array(
                'order_id' => rand(),
                'gross_amount' => 94000, // Jumlah total transaksi
            );

            $item_details = array(
                'id' => 'S0001',
                'price' => 94000,
                'quantity' => 1,
                'name' => "Berlangganan Membership"
            );

            $customer_details = array(
                'first_name' => $this->input->get('name'),
                'last_name' => "",
                'email' => $this->input->get('email'),
                'phone' => $this->input->get('phone')
            );

            $transaction_data = array(
                'transaction_details' => $transaction_details,
                'item_details' => $item_details,
                'customer_details' => $customer_details
            );

            $snapToken = $this->midtrans->getSnapToken($transaction_data);
            echo $snapToken;
        }


		public function notification()
		{
			echo 'test notification handler';
			$json_result = file_get_contents('php://input');
			$result = json_decode($json_result);

			if($result){
			$notif = $this->veritrans->status($result->order_id);
			}

			error_log(print_r($result,TRUE));

			//notification handler sample

			$transaction = $notif->transaction_status;
			$type = $notif->payment_type;
			$order_id = $notif->order_id;
			$fraud = $notif->fraud_status;

			if ($transaction == 'capture') {
			  // For credit card transaction, we need to check whether transaction is challenge by FDS or not
			  if ($type == 'credit_card'){
			    if($fraud == 'challenge'){
			      // TODO set payment status in merchant's database to 'Challenge by FDS'
			      // TODO merchant should decide whether this transaction is authorized or not in MAP
			      echo "Transaction order_id: " . $order_id ." is challenged by FDS";
			      }
			      else {
			      // TODO set payment status in merchant's database to 'Success'
			      echo "Transaction order_id: " . $order_id ." successfully captured using " . $type;
			      }
			    }
			  }
			else if ($transaction == 'settlement'){
			  // TODO set payment status in merchant's database to 'Settlement'
			  echo "Transaction order_id: " . $order_id ." successfully transfered using " . $type;

			  }
			  else if($transaction == 'pending'){
			  // TODO set payment status in merchant's database to 'Pending'
			  echo "Waiting customer to finish transaction order_id: " . $order_id . " using " . $type;
			  }
			  else if ($transaction == 'deny') {
			  // TODO set payment status in merchant's database to 'Denied'
			  echo "Payment using " . $type . " for transaction order_id: " . $order_id . " is denied.";
			}

		}

        public function finish()
        {
            $result = json_decode($this->input->post('result_data'), true);
            echo 'RESULT <br><pre>';
            print_r($result);
            echo '</pre>';
        }

        // Metode untuk mengupdate role_id pengguna
        public function updateUserRole()
        {
            // get user id from ajax
            $user_id = $this->input->post('user_id');

            // echo "USER ID:" . $user_id;

            // die();

            // Load model pengguna jika diperlukan
            $this->load->model('data_user');

            // Panggil metode dalam model Anda untuk memperbarui role_id pengguna
            $this->data_user->change_role_and_date($user_id);

            // Set URL tujuan untuk pengalihan halaman
            $redirect_url = site_url('form_login');

            // Kirimkan URL tujuan sebagai respons AJAX
            echo json_encode(['redirect_url' => $redirect_url]);
        }                               
        
}