<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller{

	function __construct() {
		parent::__construct();
		$this->load->library('form_validation');

	}
	
	function index() {
		$this->load->view('header');  
		$this->load->view('home');
		$this->load->view('source');
	}

	public function login() //method default
    {
        //kondisi agar saat sudah login tidak bisa mengakses halaman login lewat url
        if ($this->session->userdata('email')) {
            redirect('dashboard');
        }

        //set rules login
        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'trim|required');

        //kondisi
        if ($this->form_validation->run() == false) {
            //true
			$this->load->view('header');
			$this->load->view('login');
			$this->load->view('source');
        } else {
            //validasi success
            $this->_login(); // _login method private ditandai dengan _

        }
    }

      private function _login()
    {
        $email = $this->input->post('email');
        $password = $this->input->post('password');
    
        $user = $this->db->get_where('user', ['email' => $email])->row_array();
    
        // Jika user ada
        if ($user) {
            // Jika user aktif
            if ($user['is_active'] == 1) {
                // Jika masa aktif belum berakhir
                $current_date = strtotime(date('Y-m-d'));
                $end_date = strtotime($user['date_end']);
    
                if ($end_date >= $current_date) {
                    // Cek password
                    if (password_verify($password, $user['password'])) {
                        // Set session
                        $data = [
                            'user_id' => $user['user_id'],
                            'email' => $user['email'],
                            'role_id' => $user['role_id']
                        ];
                        $this->session->set_userdata($data);
                        $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
                        Success Login!
                    </div>');
                        redirect('dashboard');
                    } else {
                        // Password salah
                        $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
                            Wrong password!
                        </div>');
                        redirect('form_login');
                    }
                } else {
                    // Masa aktif berakhir
                    $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
                        Your account has expired. Please Subscribe.
                    </div>');
                    redirect('subcribe');
                }
            } else {
                // User belum aktif
                $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
                    This email has not been activated!
                </div>');
                redirect('form_login');
            }
        } else {
            // User tidak ada
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
                Email is not registered!
            </div>');
            redirect('form_login');
        }
    }
    

    public function register()
    {
        //set rules registration
        $this->form_validation->set_rules('namauser', 'Namauser', 'required|trim', [
            'required' => 'Nama Wajib di isi'
        ]);
        $this->form_validation->set_rules('alamat', 'Alamat', 'required|trim', [        
            'required' => 'Alamat Wajib di isi'
        ]);
        $this->form_validation->set_rules('notel', 'Notel', 'required|trim', [ 
            'required' => 'No Telephone Wajib di isi'
        ]);
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|is_unique[user.email]', [
            'is_unique' => 'Email belum terregistrasi!'
        ]);
        $this->form_validation->set_rules('password1', 'Password', 'required|trim|min_length[3]|matches[password2]', [
            'required' => 'Password Wajib di isi',
            'matches' => 'Password dont match!',
            'min_length' => 'Password to short!'
        ]);
        $this->form_validation->set_rules('password2', 'Password', 'required|trim|matches[password1]');

        //kondisi
        if ($this->form_validation->run() == false) {
			$this->load->view('header');
			$this->load->view('register');
			$this->load->view('source');
        } else {
            $data = [
                'namauser' => htmlspecialchars($this->input->post('namauser', true)),
                'alamat' => htmlspecialchars($this->input->post('alamat', true)),
                'notel' => htmlspecialchars($this->input->post('notel', true)),
                'email' => htmlspecialchars($this->input->post('email', true)),
                'password' => password_hash($this->input->post('password1'), PASSWORD_DEFAULT),
                'role_id' => 2, 
                'is_active' => 1,
                'date_created' => date( 'Y-m-d'),
                'date_end' =>  date( 'Y-m-d', strtotime( '+1 month' ) )
            ];
            $this->db->insert('user', $data); 
            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
            Congratulation! your account has been created. Please login
          </div>');
            redirect('form_login'); 
        }
    }

	function logout(){
		$this->session->sess_destroy();
		$this->load->view('header');
		$this->load->view('notifications/logout_success');
		$this->load->view('source');
	}
}
