<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
       
        $this->id_tupoksi = 1;
    }
	public function index()
	{
		
		$this->template->load('template/home','home/login/login');
	}
	
	public function proses_login()
	{
		$username = $this->input->post('username');
		$password = $this->input->post('password');
		$user = $this->db->query("SELECT * from user u left join pegawai p on u.id_pegawai = p.id_pegawai where username='$username'")->row_array();
		if ($user) {
				// if ($user['is_active'] == 1) {
					if (password_verify($password, $user['password']) ) {
						$output['status'] 	= true;
						$output['message']	= 'Success !';
						
						$session = [
							'login' 		=> true,
							'id_user' 		=> $user['id_user'],
							'bagian' 		=> $user['bagian'],
							'hak_akses' 		=> $user['hak_akses'],
							'full_name' 	=> $user['nama'],
							'jabatan' 	=> $user['jabatan'],
							'session_name' 	=> 'BAP_LOGIN',
						
							'is_active'	=> $user['is_active'],
							'id_session' 	=> session_id()
						];
						$this->session->set_userdata($session);
						$this->session->set_flashdata('pesan','<div class="alert alert-secondary dark alert-dismissible fade show" role="alert"> Login Berhasil.!
	                  <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close" data-bs-original-title="" title=""></button>
	                </div>');
						$redirect = '/user/admin/dashboard';
					} else {
						// $this->attempts($post['email']);
						$this->session->set_flashdata('pesan','<div class="alert alert-danger dark alert-dismissible fade show" role="alert"> Password Salah.!
	                      
	                    </div>');
						$redirect = '/home/login';
					}
				// } else {
				// 	$redirect = '/home/login';
				// 	$this->session->set_flashdata('pesan','<div class="alert alert-danger dark alert-dismissible fade show" role="alert"> User tidak aktif.!
                      
    //                 </div>');
				// }
			} else {
				$redirect = '/home/login';
				$this->session->set_flashdata('pesan','<div class="alert alert-danger dark alert-dismissible fade show" role="alert"> Username dan Password Salah.!
                  
                </div>');
			}

			redirect($redirect);
	}
	

	public function logout()
	{
		$this->session->sess_destroy();
		redirect('/');
	}
}
