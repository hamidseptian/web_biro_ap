<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kunjungan extends CI_Controller {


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
		$data['judul'] = 'Data Kunjungan Tamu';
        $data['kunjungan'] = $this->db->query("SELECT k.*, mi.nama_instansi, p.nama_provinsi, kt.nama_kota , (SELECT count(id_detail_kunjungan) from detail_kunjungan dk where dk.id_kunjungan = k.id_kunjungan) as personil from kunjungan k

            left join master_instansi mi on k.id_instansi = mi.id_instansi
            left join provinsi p on k.id_provinsi = p.id_provinsi
            left join kota kt on k.id_kota = kt.id_kota
            order by k.tgl desc, k.jam desc


             ")->result_array();
        $data['dari'] = ['pemprov'=>'Pemerintah Provinsi Sumatera Barat','lainnya'=>'Lembaga Lainnya'];

		$data['top_button'] = '';

        // $data['modal']      = $this->load->view('user/admin/kunjungan/modal', $data, true);
		$this->template->load('template/admin','user/admin/kunjungan/kunjungan', $data);

		// $this->load->view('template/admin');
	}

    public function detail_kunjungan()
    {
        $dari = ['pemprov'=>'Pemerintah Provinsi Sumatera Barat','lainnya'=>'Lembaga Lainnya'];
        $id_kunjungan = $this->input->post('id_kunjungan');
        $kunjungan = $this->db->query("SELECT k.*, mi.nama_instansi, p.nama_provinsi, kt.nama_kota 
            from kunjungan k 
            left join master_instansi mi on k.id_instansi = mi.id_instansi
            left join provinsi p on k.id_provinsi = p.id_provinsi
            left join kota kt on k.id_kota = kt.id_kota
            where k.id_kunjungan='$id_kunjungan'")->row_array();
        $detail_kunjungan = $this->db->get_where('detail_kunjungan', ['id_kunjungan'=>$id_kunjungan])->result_array();  

        $data_kunjungan = [
            'dari'=> $kunjungan['dari'],
            'caption_dari'=> $dari[$kunjungan['dari']],
            'nama_instansi'=> $kunjungan['nama_instansi'],
            'nama_provinsi'=> $kunjungan['nama_provinsi'],
            'nama_kota'=> $kunjungan['nama_kota'],
            'instansi'=> $kunjungan['instansi'],
            'tgl'=> $kunjungan['tgl'],
            'jam'=> $kunjungan['jam'],
            'bagian_dikunjungi'=> bagian($kunjungan['bagian_dikunjungi']),
            'tujuan_kunjungan'=> $kunjungan['tujuan_kunjungan'],

        ];

        $output = [
            'kunjungan'=>$data_kunjungan,
            'detail_kunjungan'=>$detail_kunjungan,
        ];
        echo json_encode($output);
    }
    
}
