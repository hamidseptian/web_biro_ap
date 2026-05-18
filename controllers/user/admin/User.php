<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class user extends CI_Controller {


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
		$data['judul'] = 'Data user';
		$data['top_button'] = '<a href="'.base_url('user/admin/user/tambah').'" class="btn btn-info btn-xs">Tambah user</a>';
		$data['user'] = $this->db->query("SELECT u.id_user, u.hak_akses, p.* from user u left join pegawai p on u.id_pegawai = p.id_pegawai")->result_array();
		$this->template->load('template/admin','user/admin/user/user', $data);

		// $this->load->view('template/admin');
	}

	public function tambah()
	{
		$data['judul'] = 'Tambah Data user';
        $data['hak_akses'] = $this->db->query("SELECT * from hak_akses")->result_array();
        $data['pegawai'] = $this->db->query("SELECT * from pegawai where id_pegawai not in (SELECT id_pegawai from user)")->result_array();
		$data['top_button'] = '<a href="'.base_url('user/admin/user').'" class="btn btn-info btn-xs">Kembali</a>';
		$this->template->load('template/admin','user/admin/user/tambah', $data);

		// $this->load->view('template/admin');
	}

	public function edit($id)
	{
		$id_user = bap_crypt($id, 'D');
        $data['hak_akses'] = $this->db->query("SELECT * from hak_akses")->result_array();
		$data['judul'] = 'Edit Data user';
        $user = $this->db->query("SELECT * from user where id_user='$id_user'")->row_array();
		$data['user'] = $user;
        $id_pegawai = $user['id_pegawai'];
        $data['pegawai'] = $this->db->query("SELECT * from pegawai where (id_pegawai not in (SELECT id_pegawai from user)) or id_pegawai='$id_pegawai'")->result_array();
		$data['top_button'] = '<a href="'.base_url('user/admin/user').'" class="btn btn-info btn-xs">Kembali</a>';
		$this->template->load('template/admin','user/admin/user/edit', $data);

		// $this->load->view('template/admin');
	}


	public function simpan_user()
	{
        $username= $this->input->post('username');
        $q_user = $this->db->query("SELECT * from user where username='$username'")->num_rows();
        if ($q_user>0) {
            $this->session->set_flashdata('pesan','<div class="alert alert-secondary dark alert-dismissible fade show" role="alert"> Username telah digunakan. Silahkan gunakan username lain
                      <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close" data-bs-original-title="" title=""></button>
                    </div>');
            redirect('user/admin/user/tambah');
        }else{
    		$data = [
    		'id_pegawai' =>$this->input->post('id_pegawai'),
    		'hak_akses' =>$this->input->post('id_akses'),
            'username' =>$this->input->post('username'),
    		'password' =>password_hash( $this->input->post('password'), PASSWORD_DEFAULT),
    		];
    		$this->db->insert('user', $data);


            $this->session->set_flashdata('pesan','<div class="alert alert-success dark alert-dismissible fade show" role="alert">  User Disimpan
                      <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close" data-bs-original-title="" title=""></button>
                    </div>');
    		redirect('user/admin/user');
        }

		// $this->load->view('template/admin');
	}
    public function simpanedit_user()
    {
        $id_user= $this->input->post('id_user');
        $username= $this->input->post('username');
        $where = ['id_user'=>$id_user];
        $q_user = $this->db->query("SELECT * from user where username='$username' and id_user !='$id_user'")->num_rows();
        if ($q_user>0) {
            $this->session->set_flashdata('pesan','<div class="alert alert-secondary dark alert-dismissible fade show" role="alert"> Username telah digunakan. Silahkan gunakan username lain
                      <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close" data-bs-original-title="" title=""></button>
                    </div>');
            redirect('user/admin/user/edit/'.bap_crypt($id_user));
        }else{
            $data = [
            'id_pegawai' =>$this->input->post('id_pegawai'),
            'username' =>$this->input->post('username'),
            'hak_akses' =>$this->input->post('id_akses'),
            'password' =>password_hash( $this->input->post('password'), PASSWORD_DEFAULT),
            ];
            $this->db->update('user', $data, $where);


            $this->session->set_flashdata('pesan','<div class="alert alert-success dark alert-dismissible fade show" role="alert">  User Disimpan
                      <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close" data-bs-original-title="" title=""></button>
                    </div>');
            redirect('user/admin/user');
        }

        // $this->load->view('template/admin');
    }




    public function dt_user()
    {
        
           
                $tabel = 'user';
                $where          = [];
            
            $column_order   = ['urutan'];
            $column_search  = ['nama','nip'];
            $order          = ['urutan' => 'DESC'];
            $list           = $this->datatables_model->get_datatables($tabel,$column_order,$column_search,$order,$where);
            $data           = [];
            $no             = $_POST['start'];
            $nomor = 1;
            foreach ($list as $lists)
            {
                $row    = [];
                $row[]  = $nomor++;
                $row[]  = $lists->nip;
                $row[]  = $lists->nama;
                $row[]  = $lists->jabatan;
                $row[]  = $lists->pangkat;
                $row[]  = '<a href="#" class="btn btn-info btn-xs"  title="Hapus '.$lists->nama.'" onclick="hapus_user(`'.$lists->id_user.'`,`'.$lists->nama.'`)"><i class="fa fa-trash"></i> Hapus</a> '.
                '<a href="'.base_url('user/admin/user/edit/'.bap_crypt($lists->id_user)).'" class="btn btn-info btn-xs"  title="Edit '.$lists->nama.'"><i class="fa fa-edit"></i> Edit</a>';
                
              

                $data[] = $row;
            }

            $output = [
                        "draw"              => $_POST['draw'],
                        "recordsTotal"      => $this->datatables_model->count_all($tabel,$where),
                        "recordsFiltered"   => $this->datatables_model->count_filtered($tabel,$column_order,$column_search,$order,$where),
                        "data"              => $data,
                      ];

            echo json_encode($output);
        
    }



    public function hapus_user()
    {
        
            $output = [
                'status'    => false,
                // 'data'      => [],
               
            ];

            $id_user = $this->input->post('id_user');
            $q = $this->db->query("DELETE from user where id_user='$id_user'");
            $this->session->set_flashdata('pesan','<div class="alert alert-success dark alert-dismissible fade show" role="alert">  User Dihapus
                      <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close" data-bs-original-title="" title=""></button>
                    </div>');
            $output['status'] = true;


            echo json_encode($output);
        
    }


}
