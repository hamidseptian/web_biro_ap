<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Bukutamu extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
       	$this->load->model('m_data');
        $this->id_tupoksi = 1;
    }
	public function index()
	{
		
		// $data['berita_lainnya'] = $this->db->query("SELECT * from berita where id_berita not in (SELECT id_berita from berita where headline='Ya') and aktif='Ya' order by tgl_berita desc limit 3")->result_array();
		// $data['galeri'] = $this->db->query("SELECT * from galeri order by id_galeri desc limit 6")->result_array();
		$data['skpd'] = $this->db->order_by('nama_instansi','ASC')->get_where('master_instansi', ['is_active'=>1,'kategori'=>'OPD'])->result_array();
		$data['prov'] = $this->db->get('provinsi')->result_array();
		$this->template->load('template/home','home/bukutamu/buku_tamu', $data);
	}
	

	public function simpan_tamu()
	{
		$tgl = $this->input->post('tgl');
		$jam = $this->input->post('jam');
		$id_instansi = $this->input->post('id_instansi');
		$id_provinsi = $this->input->post('id_provinsi');
		$dari = $this->input->post('dari');
		$id_kota = $this->input->post('id_kota');
		$instansi = $this->input->post('instansi');
		$bagian = $this->input->post('bagian');
		$tujuan = $this->input->post('tujuan');

		if ($dari=='pemprov') {
			$data_insert = [
				'tgl'=>$tgl,
				'jam'=>$jam,
				'dari'=>$dari,
				'id_instansi'=>$id_instansi,
			
				'bagian_dikunjungi'=>$bagian,
				'tujuan_kunjungan'=>$tujuan,
			];
		}else{
			$data_insert = [
				'tgl'=>$tgl,
				'jam'=>$jam,
				'dari'=>$dari,
				'id_provinsi'=>$id_provinsi,
				'id_kota'=>$id_kota,
				'instansi'=>$instansi,
				'bagian_dikunjungi'=>$bagian,
				'tujuan_kunjungan'=>$tujuan,
			];

		}

		$this->db->insert('kunjungan', $data_insert);
		$id_kunjungan = $this->db->insert_id();

		$nama_tamu = $this->input->post('nama_tamu');
		$jabatan_tamu = $this->input->post('jabatan_tamu');
		$nohp_tamu = $this->input->post('nohp_tamu');
		
		$kumpul_tamu = [];
		for ($i=0; $i < count($nama_tamu) ; $i++) { 
			echo $nama_tamu[$i].' - ';
			echo $nohp_tamu[$i].'<br>';

			$data = [
				'id_kunjungan'=>$id_kunjungan,
				'nama'=>$nama_tamu[$i],
				'jabatan'=>$jabatan_tamu[$i],
				'no_hp'=>$nohp_tamu[$i],
			];
			array_push($kumpul_tamu, $data);
		}

		$this->db->insert_batch('detail_kunjungan', $kumpul_tamu);
		redirect('bukutamu/disimpan/'.bap_crypt($id_kunjungan));
	}
	public function kota()
	{
		$id_prov = $this->input->post('id_provinsi');
		$q = $this->db->query("SELECT id_kota, nama_kota from kota where id_provinsi = '$id_prov'")->result_array();
		echo json_encode($q);
	}
	

	public function disimpan($id_kunjungan)
	{
		$id_kunjungan = bap_crypt($id_kunjungan, 'D');
		$data['kunjungan'] = $this->db->query("SELECT k.*, mi.nama_instansi, p.nama_provinsi, kt.nama_kota 
			from kunjungan k 
			left join master_instansi mi on k.id_instansi = mi.id_instansi
			left join provinsi p on k.id_provinsi = p.id_provinsi
			left join kota kt on k.id_kota = kt.id_kota
			where k.id_kunjungan='$id_kunjungan'")->row_array();
		$data['detail_kunjungan'] = $this->db->get_where('detail_kunjungan', ['id_kunjungan'=>$id_kunjungan])->result_array();
		$this->template->load('template/home','home/bukutamu/disimpan', $data);
	}
	



}
