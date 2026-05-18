<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Layanan extends CI_Controller {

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


	public function maklumat()
	{
		
		$this->template->load('template/home','home/layanan/maklumat');
	}
	public function hasil_survei()
	{
		$nilai = ['Sangat Puas'=> 4 ,'Puas'=> 3 ,'Kurang Puas'=> 2 ,'Tidak Puas'=> 1];
		$ulasan = $this->db->get('ulasan');
		$this->template->load('template/home','home/layanan/hasil_survei');
	}


}
