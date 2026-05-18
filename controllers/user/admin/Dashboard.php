<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {


    public function __construct()
    {
        parent::__construct();
        // $this->form_validation->CI = &$this;
        $this->load->model([
            'datatables_model'                         => 'datatables_model',
    //         'paket_pekerjaan/master_paket_model'      => 'master_paket_model',
    //         'data_apbd/data_apbd_model'      => 'data_apbd_model',
    //         'data_apbd/master_data_apbd_model' => 'master_data_apbd_model',

    // 'Laporan/realisasi_akumulasi_model'     => 'realisasi_akumulasi_model',
        ]);
    }



	public function index()
	{
		$data['judul'] = 'Dashboard';
        $id_user = $this->session->userdata('id_user');
		$data['user'] = $this->db->query("SELECT u.id_user, p.* from user u left join pegawai p on u.id_pegawai = p.id_pegawai where u.id_user = '$id_user'")->row_array();
		$this->template->load('template/admin','user/admin/dashboard/dashboard', $data);

		// $this->load->view('template/admin');
	}


    public function edit_password()
    {
        $data['judul'] = 'Dashboard';
        $id_user = $this->session->userdata('id_user');
        $data['user'] = $this->db->query("SELECT u.id_user, u.username, p.* from user u left join pegawai p on u.id_pegawai = p.id_pegawai where u.id_user = '$id_user'")->row_array();
        $this->template->load('template/admin','user/admin/dashboard/edit_password', $data);

        // $this->load->view('template/admin');
    }

    public function simpanedit_password()
    {
        $id_user = $this->input->post('id_user');
        $username = $this->input->post('username');
        $password_lama = $this->input->post('password_lama');
        $password_baru = $this->input->post('password_baru');

        $cek_username = $this->db->query("SELECT username from user where username='$username' and id_user !='$id_user'");
        if ($cek_username->num_rows()>0) {
            $this->session->set_flashdata('pesan','<div class="alert alert-secondary dark alert-dismissible fade show" role="alert"> Gagal mengubah password <br>Username sudah dgunakan <br>Silahkan gunakan username lain.!
                      <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close" data-bs-original-title="" title=""></button>
                    </div>');
            redirect('user/admin/dashboard/edit_password');
        }else{
            $cek_passwod = $this->db->query("SELECT * from user where id_user='$id_user'")->row_array();
            if (password_verify($password_lama, $cek_passwod['password']) ) {
                 $this->session->set_flashdata('pesan','<div class="alert alert-success dark alert-dismissible fade show" role="alert"> Username dan password diubah
                      <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close" data-bs-original-title="" title=""></button>
                    </div>');
                 $data = [
                    'username'=>$username,
                    'password'=>password_hash($password_baru, PASSWORD_DEFAULT),
                 ];
                 $where = ['id_user'=>$id_user];
                 $this->db->update('user', $data, $where);
                    redirect('user/admin/dashboard');
            }else{
                 $this->session->set_flashdata('pesan','<div class="alert alert-secondary dark alert-dismissible fade show" role="alert"> Gagal mengubah password <br>Password lama tidak cocok.!
                      <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close" data-bs-original-title="" title=""></button>
                    </div>');
                    redirect('user/admin/dashboard/edit_password');

            }

        }
        // $this->load->view('template/admin');
    }

	
}
