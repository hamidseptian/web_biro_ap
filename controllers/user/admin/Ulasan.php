<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ulasan extends CI_Controller {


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
		$data['judul'] = 'Data Ulasan Pengunjung';
		$data['ulasan'] = $this->db->query("SELECT 
            COUNT(IF(survei ='Puas', 1, NULL))  as puas,
            COUNT(IF(survei ='Sangat Puas', 1, NULL)) as sangat_puas,
            COUNT(IF(survei ='Tidak Puas', 1, NULL))  as tidak_puas ,
            COUNT(survei)  as total
            from ulasan")->row_array();


        $data['persentasi'] = [
            'sangat_puas'=>($data['ulasan']['sangat_puas'] / $data['ulasan']['total'] * 100),
            'puas'=>($data['ulasan']['puas'] / $data['ulasan']['total'] * 100),
            'tidak_puas'=>($data['ulasan']['tidak_puas'] / $data['ulasan']['total'] * 100),
        ];
        $data['masukan'] = $this->db->query("SELECT masukan, isi_masukan, created_at from ulasan where masukan !=''")->result_array();
		$this->template->load('template/admin','user/admin/ulasan/ulasan', $data);

		// $this->load->view('template/admin');
	}



}
