<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ppid extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
       
        $this->id_tupoksi = 1;
    }
	public function index()
	{


		$link_api_kategori = 'https://ppid.sumbarprov.go.id/api/category';
		$get_kategori = file_get_contents($link_api_kategori);
		$decode_kategori = json_decode($get_kategori);
		$data['kategori'] = $decode_kategori->result;
		$id_kategori_awal =  $decode_kategori->result[0]->id_category;
		$nama_kategori_awal =  $decode_kategori->result[0]->nama_kategori;
		if ($this->input->get('kategori')) {
			$id_kategori = $this->input->get('kategori');
			$index = $this->input->get('index');
			$nama_kategori = $decode_kategori->result[$index]->nama_kategori;
		}else{
			$id_kategori = $id_kategori_awal;
			$nama_kategori = $nama_kategori_awal;
		}

		$link_api_ppid = 'https://ppid.sumbarprov.go.id/api/cluster-data?id_instansi=107&id_category='.$id_kategori;
		$get_ppid = file_get_contents($link_api_ppid);
		$decode_ppid = json_decode($get_ppid);
		$data['ppid'] = $decode_ppid;

		// echo json_encode($decode_ppid);
		// $kat = $decode_kategori->result
		// if ($this->input->get('kategori')) {
		// 	$id = $this->input->get('kategori');
		// 	if ($id==1) {
		// 		$jenis = 'Informasi Secara Berkala';
		// 		$where = ['kelompok'=>'Informasi Secara Berkala'] ; 
		// 	}
		// 	else if ($id==2) {
		// 		$jenis = 'Informasi Serta Merta';
		// 		$where = ['kelompok'=>'Informasi Serta Merta'] ; 
		// 	}
		// 	else {
		// 		$jenis = 'Informasi Setiap Saat';
		// 		$where = ['kelompok'=>'Informasi Setiap Saat'] ; 
		// 	}
		// }else{
		// 	$jenis = 'Informasi Secara Berkala';
		// 	$where = ['kelompok'=>'Informasi Secara Berkala'] ; 

		// }
		$data['jenis'] = $nama_kategori;
		// $data['ppid'] = $this->db->get_where('ppid', $where)->result_array();
		$this->template->load('template/home','home/ppid/ppid', $data);
	}
	public function berita()
	{
		$data['berita'] = $this->db->get('berita')->result_array();
		$this->template->load('template/home','home/berita/berita', $data);
	}
	public function staff()
	{
		$data['pegawai'] = $this->db->query("SELECT * from pegawai")->result_array();
		$this->template->load('template/home','home/pegawai/pegawai', $data);
	}
	public function dokumen_publik()
	{
		$data['dokumen_publik'] = $this->db->get('dokumen_publik')->result_array();
		$this->template->load('template/home','home/dokumen_publik/dokumen_publik', $data);
	}
	public function baca_berita($id_berita)
	{
		$id_berita	= bap_crypt($id_berita, 'D');
		$berita = $this->db->get_where('berita', ['id_berita'=>$id_berita])->row_array();
		$hit = $berita['hit'] +1;
		$data['berita'] = $berita ; 
		$data['hit'] = $hit ; 
		$data['berita_lainnya'] = $this->db->query("SELECT * from berita where id_berita !='$id_berita' order by tgl_berita desc limit 5")->result_array();
		$this->db->query("UPDATE berita set hit='$hit' where id_berita ='$id_berita'");
		$this->template->load('template/home','home/berita/baca_berita', $data);
	}


    public function download($id)
    {
        $id_ppid = bap_crypt($id, 'D');
        $ppid = $this->db->query("SELECT * from ppid where id_ppid='$id_ppid'")->row_array();
        $file = $ppid['nama_file'];
        $pecah = explode('.', $file);
        $extensi = end($pecah);
        $download =  'file/ppid/'.$file;
        // force_download($download,NULL);
        // echo $id_ppid;
        force_download($ppid['judul_file'].'.'.$extensi, file_get_contents($download));
        // $this->load->view('template/admin');
    }




	public function tupoksi()
	{

        $id_tupoksi = $this->id_tupoksi;
        $profile = $this->db->query("SELECT * from profile where id_profile='1'")->row_array();
	
        $data['konten'] = $profile;
		$this->template->load('template/home','home/profile/tupoksi', $data);

		// $this->load->view('template/admin');
	}

	public function tentang()
	{
		$this->template->load('template/home','home/ppid/tentang');
	}

	public function tugas_dan_fungsi()
	{
		$this->template->load('template/home','home/ppid/tugas_dan_fungsi');
	}

	public function struktur_organisasi()
	{
		$this->template->load('template/home','home/ppid/struktur_organisasi');
	}

	public function visi_misi()
	{
		$this->template->load('template/home','home/ppid/visi_misi');
	}

	public function sk()
	{
		$this->template->load('template/home','home/ppid/sk');
	}

	public function dip()
	{
		$this->template->load('template/home','home/ppid/dip');
	}
	
	public function jadwal_pelayanan()
	{
		$this->template->load('template/home','home/ppid/jadwal_pelayanan');
	}

	public function prosedur_darurat()
	{
		$this->template->load('template/home','home/ppid/prosedur_darurat');
	}

	public function koordinasi_internal()
	{
		$this->template->load('template/home','home/ppid/koordinasi_internal');
	}

	public function daftar_register_permohonan()
	{
		$this->template->load('template/home','home/ppid/daftar_register_permohonan');
	}

	public function permohonan_informasi()
	{
		$this->template->load('template/home','home/ppid/permohonan_informasi');
	}

	public function pengajuan_keberatan()
	{
		$this->template->load('template/home','home/ppid/pengajuan_keberatan');
	}

	public function permohonan_informasi_online()
	{
		$this->template->load('template/home','home/ppid/permohonan_informasi_online');
	}

	public function pengajuan_keberatan_online()
	{
		$this->template->load('template/home','home/ppid/pengajuan_keberatan_online');
	}

	public function regulasi_kip()
	{
		$this->template->load('template/home','home/ppid/regulasi_kip');
	}

	public function media_sosial()
	{
		$this->template->load('template/home','home/ppid/media_sosial');
	}

	public function kantor()
	{
		$this->template->load('template/home','home/ppid/kantor');
	}

	public function lhkpn()
	{
		$this->template->load('template/home','home/ppid/lhkpn');
	}

	public function survey()
	{
		$this->template->load('template/home','home/ppid/survey');
	}

	public function regulasi()
	{
		$this->template->load('template/home','home/ppid/regulasi');
	}

	public function berkala()
	{
		$this->template->load('template/home','home/ppid/berkala');
	}

	public function tersedia()
	{
		$this->template->load('template/home','home/ppid/tersedia');
	}

	public function serta_merta()
	{
		$this->template->load('template/home','home/ppid/serta_merta');
	}

	public function dikecualikan()
	{
		$this->template->load('template/home','home/ppid/dikecualikan');
	}

	public function struktur_perda()
	{
		$this->template->load('template/home','home/ppid/struktur_perda');
	}



}
