<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
       	$this->bulan_ini = intval(date('m'));
		$this->tahun_ini = date('Y');
		


		// $curl = curl_init();

		// $link_tahap_apbd ="https://simbangda.sumbarprov.go.id/integrated/api/dashboard_pembangunan/tahapan_apbd_aktif";
		// curl_setopt($curl, CURLOPT_URL, $link_tahap_apbd	);
		// curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
		// $response = curl_exec($curl);
		// $data = json_decode($response);
		// $this->tahap_ini = $data->kode_tahap;

		// curl_close($curl);




    }



	public function cek(){
		


	}


	public function lrfk_prov()
	{
		
		$this->template->load('template/home','home/laporan/search_lrfk_prov');
	}

	public function lrfk_kab_kota()
	{
		
		$this->template->load('template/home','home/laporan/search_lrfk_kab_kota');
	}
	public function kegiatan($bagian)
	{
		if ($this->input->get('tahun')) {
			$data['tahun'] =$this->input->get('tahun');
			$data['kegiatan'] = $this->db->get_where('laporan_kegiatan', ['bagian'=>$bagian,'tahun'=>$this->input->get('tahun')])->result_array();
			
		}else{
			$data['kegiatan'] = $this->db->get_where('laporan_kegiatan', ['bagian'=>$bagian])->result_array();

		}
		$data['bagian'] =$bagian;
		$data['nama_bagian'] =bagian($bagian);
		$this->template->load('template/home','home/laporan/kegiatan', $data);
	}



    public function download_kegiatan($id)
    {
        $id_laporan_kegiatan = bap_crypt($id, 'D');
        $laporan_kegiatan = $this->db->query("SELECT * from laporan_kegiatan where id_laporan_kegiatan='$id_laporan_kegiatan'")->row_array();
        $file = $laporan_kegiatan['nama_file'];
        $pecah = explode('.', $file);
        $extensi = end($pecah);
        $download =  'file/laporan_kegiatan/'.$file;
        // force_download($download,NULL);
        force_download($laporan_kegiatan['judul_file'].'.'.$extensi, file_get_contents($download));

        // $this->load->view('template/admin');
    }


	public function pdf_lrfk_prov()
	{
		// $link = 'https://simbangda.sumbarprov.go.id/integrated/api/dashboard_pembangunan/data_opd';
		// $get = file_get_contents($link);
		// $to_array = json_decode($get);
		// $data = $to_array->data;
		// // echo json_encode($data);

		// $kumpul_asisten_1 = [];
		// $kumpul_asisten_2 = [];
		// $kumpul_asisten_3 = [];
		// foreach ($data as $k => $v) {
		// 	// echo json_encode($v).'<hr>';

		// 	$asisten = $v->id_parent;
		// 	$data_baru = [
		// 		'skpd' =>$v->skpd,
		// 		'tf' =>$v->target_fisik_akumulasi,
		// 		'rf' =>$v->realisasi_fisik_akumulasi,
		// 		'df' =>$v->deviasi_fisik_akumulasi,
		// 		'tk' =>$v->persen_target_keuangan,
		// 		'rk' =>$v->persen_realisasi_keuangan,
		// 		'dk' =>$v->deviasi_realisasi_keuangan,
		// 	];

		// 	if ($asisten==204) {
		// 		array_push($kumpul_asisten_1, $data_baru);
		// 	}
		// 	elseif ($asisten==205) {
		// 		array_push($kumpul_asisten_2, $data_baru);
		// 	}
		// 	else{
		// 		array_push($kumpul_asisten_3, $data_baru);
		// 	}
		// }



		// $laporan = [
		// 	// 'bulan' =>$kumpul_asisten_1,
		// 	'asisten_1' =>$kumpul_asisten_1,
		// 	'asisten_2' =>$kumpul_asisten_2,
		// 	'asisten_3' =>$kumpul_asisten_3,
		// ];
		// $show['laporan'] = $laporan	;
		$bulan_ini = $this->input->get('bulan');
		$tahun_ini = $this->input->get('tahun');
		$tahap_ini = $this->input->get('tahap');
		$show['link'] = "https://simbangda.sumbarprov.go.id/laporan_public/pdf_laporan_rekap_asisten?bulan=".$bulan_ini."&tahun=".$tahun_ini."&tahap=".$tahap_ini."&kategori=Akumulasi&perhitungan=undefined#page=1&zoom=auto,-155,612";
		$this->load->view('home/laporan/lrfk_prov', $show);
	}

	public function pdf_lrfk_kab_kota()
	{

		$bulan_ini = $this->input->get('bulan');
		$tahun_ini = $this->input->get('tahun');
		$tahap_ini = $this->input->get('tahap');
		$show['link'] = "https://simbangda.sumbarprov.go.id/laporan_public/pdf_laporan_gabungan_realisasi_per_kab_kota?kategori=akumulasi&tahun=".$tahun_ini."&tahap=".$tahap_ini."&wilayah=semua&bulan=".$bulan_ini."#page=1&zoom=auto,-174,595";
		$this->load->view('home/laporan/lrfk_kab_kota', $show);
	}
	
}
