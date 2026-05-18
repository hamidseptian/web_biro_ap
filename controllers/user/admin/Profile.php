<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends CI_Controller {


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
        $this->id_tupoksi = 1;
    }



	public function visimisi_rpjmd()
	{

        $id_tupoksi = $this->id_tupoksi;
        $profile = $this->db->query("SELECT * from profile where id_profile='2'")->row_array();
		$data['judul'] = $profile['konten'];
        $data['konten'] = $profile;
        if ($this->session->userdata('hak_akses')!='Bagian') {
    		$data['top_button'] = '<a href="'.base_url('user/admin/profile/edit_visimisi_rpjmd').'" class="btn btn-info btn-xs">Edit Visi Misi RPJMD</a>';
        }else{
            $data['top_button'] = '';

        }
		$this->template->load('template/admin','user/admin/profile/visimisi_rpjmd', $data);

		// $this->load->view('template/admin');
	}

    public function tupoksi()
    {

        $profile = $this->db->query("SELECT * from profile where id_profile='1'")->row_array();
        $data['judul'] = 'Tugas Pokok Dan Fungsi';
        $data['konten'] = $profile;
         if ($this->session->userdata('hak_akses')!='Bagian') {
            $data['top_button'] = '<a href="'.base_url('user/admin/profile/edit_tupoksi').'" class="btn btn-info btn-xs">Edit Tupoksi</a>';
        }else{
            $data['top_button'] = '';

        }

        
        $this->template->load('template/admin','user/admin/profile/tupoksi', $data);

        // $this->load->view('template/admin');
    }

	public function tambah()
	{
		$data['judul'] = 'Tambah profile';
        $data['kategori'] = $this->db->get('kategori')->result_array();
		$data['top_button'] = '<a href="'.base_url('user/admin/profile').'" class="btn btn-info btn-xs">Kembali</a>';
		$this->template->load('template/admin','user/admin/profile/tambah', $data);

		// $this->load->view('template/admin');
	}

	public function edit_tupoksi()
	{
        $id_tupoksi = $this->id_tupoksi;
        $profile = $this->db->query("SELECT * from profile where id_profile='1'")->row_array();
		$data['judul'] = 'Edit Tupoksi';
        $data['konten'] =$profile;
		$data['top_button'] = '<a href="'.base_url('user/admin/profile/tupoksi').'" class="btn btn-info btn-xs">Kembali</a>';
		$this->template->load('template/admin','user/admin/profile/edit_tupoksi', $data);

		// $this->load->view('template/admin');
	}
    public function simpanedit_tupoksi()
    {
        $id_tupoksi = $this->id_tupoksi;
        $konten = $this->input->post('konten');
        $profile = $this->db->query("UPDATE profile set isi_konten='$konten' where id_profile='$id_tupoksi'");
        $redirect = 'user/admin/profile/tupoksi';
         $this->session->set_flashdata('pesan','<div class="alert alert-success dark alert-dismissible fade show" role="alert">Tupoksi Diperbaharui
                      <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close" data-bs-original-title="" title=""></button>
                    </div>');


        redirect($redirect);

        // $this->load->view('template/admin');
    }


    public function struktur_organisasi()
    {
        
        // $data['judul'] = 'Struktur Organisasi pada Biro Administrasi Pembangunan';
        $data['judul'] = 'Profil Singkat Pejabat Struktural';
        $this->template->load('template/admin','user/admin/profile/struktur_organisasi', $data);
    }

    public function pegawai()
    {
        $id_pegawai = $this->input->post('id_pegawai');
        $pid = $this->input->post('pid');
        $id = $this->input->post('id');
        $q_pegawai = $this->db->query("SELECT nama,jabatan, foto  from pegawai where id_pegawai='$id_pegawai'")->row_array();
        $data = [
            'id'=>$id,
            'nama'=>$q_pegawai['nama'],
            'jabatan'=>$q_pegawai['jabatan'],
            'foto'=>base_url().'file/pegawai/'.$q_pegawai['foto'],
            'pid'=>$pid,
        ];
        echo json_encode($data);
    }

    public function edit_visimisi_rpjmd()
    {
        $id_tupoksi = $this->id_tupoksi;
        $profile = $this->db->query("SELECT * from profile where id_profile='2'")->row_array();
        $data['judul'] = 'Edit '.$profile['konten'];
        $data['konten'] =$profile;
        $data['top_button'] = '<a href="'.base_url('user/admin/profile/visimisi_rpjmd').'" class="btn btn-info btn-xs">Kembali</a>';
        $this->template->load('template/admin','user/admin/profile/edit_visimisi_rpjmd', $data);

        // $this->load->view('template/admin');
    }
    public function simpanedit_visimisi_rpjmd()
    {
        $id_visimisi_rpjmd = $this->id_visimisi_rpjmd;
        $konten = $this->input->post('konten');
        $profile = $this->db->query("UPDATE profile set isi_konten='$konten' where id_profile='2'");
        $redirect = 'user/admin/profile/visimisi_rpjmd';
         $this->session->set_flashdata('pesan','<div class="alert alert-success dark alert-dismissible fade show" role="alert">Visi Misi RPJMD Diperbaharui
                      <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close" data-bs-original-title="" title=""></button>
                    </div>');


        redirect($redirect);

        // $this->load->view('template/admin');
    }



}
