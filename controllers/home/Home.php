<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
       	$this->load->model('m_data');
        $this->id_tupoksi = 1;
    }
	public function index()
	{
		
		$data['berita_lainnya'] = $this->db->query("SELECT * from berita where id_berita not in (SELECT id_berita from berita where headline='Ya') and aktif='Ya' order by tgl_berita desc limit 3")->result_array();
		$data['galeri'] = $this->db->query("SELECT * from galeri order by id_galeri desc limit 6")->result_array();
		$data['berita'] = $this->db->order_by('tgl_berita','DESC')->limit(5)->get_where('berita', ['headline'=>'Ya','aktif'=>'Ya'])->result_array();
		$this->template->load('template/home','home/home/home', $data);
	}
	public function login()
	{
		$this->template->load('template/home','home/login/login');
	}
	

	public function simpan_ulasan()
	{
		$survei = $this->input->post('survei');
		$masukan = $this->input->post('masukan');
		$isi_masukan = $this->input->post('isi_masukan');
		$nama = $this->input->post('nama');
		$email = $this->input->post('email');
		$jk = $this->input->post('jk');
		$pendidikan = $this->input->post('pendidikan');
		$insert = [
			'nama' => $nama,
			'email' => $email,
			'jk' => $jk,
			'pendidikan' => $pendidikan,
			'survei' => $survei,
			'masukan' => $masukan,
			'isi_masukan'  => $isi_masukan ,
		];
		$this->db->insert('ulasan',$insert);
		$this->session->set_flashdata('pesan','Disimpan');
		$flashdata = $this->session->flashdata('pesan');
		redirect('home/home/ulasan');

		
	}
	public function ulasan()
	{
		
		$this->template->load('template/home','home/home/ulasan');
		
	}
	

	public function struktur_organisasi()
	{
		
		$this->template->load('template/home','home/profile/struktur_organisasi');
	}
	

	public function berita($bagian)
	{
		// $data['berita'] = $this->db->get('berita')->result_array();


		$data['nama_bagian'] = bagian($bagian);
		$where = ['bagian'=>$bagian, 'aktif'=>'Ya'];
		$this->db->order_by('tgl_berita', 'DESC');
		if ($bagian=='semua') {
			$berita	=$this->db->get_where('berita', $where);
		}else{
			$berita	=$this->db->get_where('berita', $where);
		}
		$jumlah_data =$berita->num_rows();
		$this->load->library('pagination');
		$config['base_url'] = base_url().'home/home/berita/'.$bagian;
		$config['total_rows'] = $jumlah_data;
		$config['per_page'] = 12;


			

		$config['full_tag_open'] = '<div class="col-12">
                            <nav aria-label="Page navigation">
                              <ul class="pagination justify-content-center">';
		$config['full_tag_close'] = ' </ul>
                            </nav>
                        </div>';
		$config['first_link'] = '<li class="page-item"><p class="page-link">First</p></li>';
		$config['last_link'] = '<li class="page-item"><p class="page-link">Last</p></li>';
		$config['next_link'] = '<li class="page-item">
                                  <p class="page-link" href="#" aria-label="Next">
                                    <span class="fa fa-angle-double-right" aria-hidden="true"></span>
                                    <span class="sr-only">Next</span>
                                  </p>
                                </li>';
		$config['prev_link'] = '<li class="page-item">
                                  <p class="page-link" href="#" aria-label="Next">
                                    <span class="fa fa-angle-double-left" aria-hidden="true"></span>
                                    <span class="sr-only">Next</span>
                                  </p>
                                </li>';
		$config['num_tag_open'] = '<li class="page-item"><p class="page-link" href="#">';
		$config['num_tag_close'] = '</p></li>';
		$config['cur_tag_open'] = '<li class="page-item active"><p class="page-link" href="#">';
		$config['cur_tag_close'] = '</p></li>';


		$from = $this->uri->segment(4);
		$this->pagination->initialize($config);	

		if ($bagian=='semua') {

		$this->db->order_by('tgl_berita', 'DESC');
			$data['berita'] = $this->db->get('berita',$config['per_page'],$from)->result_array(); 
			# code...
		}else{
			$this->db->order_by('tgl_berita', 'DESC');
			$this->db->where($where);
			$data['berita'] = $this->db->get('berita',$config['per_page'],$from)->result_array(); 

		}
		$this->template->load('template/home','home/berita/berita', $data);
	}
	public function staff()
	{



		$pegawai	=$this->db->get('pegawai');
		$jumlah_data =$pegawai->num_rows();
		$this->load->library('pagination');
		$config['base_url'] = base_url().'home/home/staff';
		$config['total_rows'] = $jumlah_data;
		$config['per_page'] = 15;


			

		$config['full_tag_open'] = '<div class="col-12">
                            <nav aria-label="Page navigation">
                              <ul class="pagination justify-content-center">';
		$config['full_tag_close'] = ' </ul>
                            </nav>
                        </div>';
		$config['first_link'] = '<li class="page-item"><p class="page-link">First</p></li>';
		$config['last_link'] = '<li class="page-item"><p class="page-link">Last</p></li>';
		$config['next_link'] = '<li class="page-item">
                                  <p class="page-link" href="#" aria-label="Next">
                                    <span class="fa fa-angle-double-right" aria-hidden="true"></span>
                                    <span class="sr-only">Next</span>
                                  </p>
                                </li>';
		$config['prev_link'] = '<li class="page-item">
                                  <p class="page-link" href="#" aria-label="Next">
                                    <span class="fa fa-angle-double-left" aria-hidden="true"></span>
                                    <span class="sr-only">Next</span>
                                  </p>
                                </li>';
		$config['num_tag_open'] = '<li class="page-item"><p class="page-link" href="#">';
		$config['num_tag_close'] = '</p></li>';
		$config['cur_tag_open'] = '<li class="page-item active"><p class="page-link" href="#">';
		$config['cur_tag_close'] = '</p></li>';


		$from = $this->uri->segment(4);
		$this->pagination->initialize($config);	






		
		$data['pegawai'] = $this->m_data->data('pegawai',$config['per_page'],$from);
		$this->template->load('template/home','home/pegawai/pegawai', $data);
	}
	public function dokumen_publik()
	{
		$where =  ['publikasikan'=>'Ya'];
		$dokumen_publik	=$this->db->order_by('tgl_upload','DESC')->get_where('dokumen_publik',$where);
		$jumlah_data =$dokumen_publik->num_rows();
		$this->load->library('pagination');
		$config['base_url'] = base_url().'home/home/dokumen_publik';
		$config['total_rows'] = $jumlah_data;
		$config['per_page'] = 12;



		$config['full_tag_open'] = '<div class="col-12">
                            <nav aria-label="Page navigation">
                              <ul class="pagination justify-content-center">';
		$config['full_tag_close'] = ' </ul>
                            </nav>
                        </div>';
		$config['first_link'] = '<li class="page-item"><p class="page-link">First</p></li>';
		$config['last_link'] = '<li class="page-item"><p class="page-link">Last</p></li>';
		$config['next_link'] = '<li class="page-item">
                                  <p class="page-link" href="#" aria-label="Next">
                                    <span class="fa fa-angle-double-right" aria-hidden="true"></span>
                                    <span class="sr-only">Next</span>
                                  </p>
                                </li>';
		$config['prev_link'] = '<li class="page-item">
                                  <p class="page-link" href="#" aria-label="Next">
                                    <span class="fa fa-angle-double-left" aria-hidden="true"></span>
                                    <span class="sr-only">Next</span>
                                  </p>
                                </li>';
		$config['num_tag_open'] = '<li class="page-item"><p class="page-link" href="#">';
		$config['num_tag_close'] = '</p></li>';
		$config['cur_tag_open'] = '<li class="page-item active"><p class="page-link" href="#">';
		$config['cur_tag_close'] = '</p></li>';

		$from = $this->uri->segment(4);
		$this->pagination->initialize($config);		
		// $data['user'] = $this->m_data->data('dokumen_publik',$config['per_page'],$from);




		$order = $this->db->order_by('tgl_upload','DESC');
		$data['dokumen_publik'] = $this->m_data->data('dokumen_publik',$config['per_page'],$from , $where, $order);
		$this->template->load('template/home','home/dokumen_publik/dokumen_publik', $data);
	}
	public function baca_berita($id_berita)
	{
		$id_berita	= bap_crypt($id_berita, 'D');
		$berita = $this->db->get_where('berita', ['id_berita'=>$id_berita])->row_array();
		$hit = $berita['hit'] +1;
		$data['berita'] = $berita ; 
		$data['hit'] = $hit ; 
		$data['berita_lainnya'] = $this->db->query("SELECT * from berita where id_berita !='$id_berita' and aktif='Ya' order by tgl_berita desc limit 5 ")->result_array();
		$this->db->query("UPDATE berita set hit='$hit' where id_berita ='$id_berita'");
		$this->template->load('template/home','home/berita/baca_berita', $data);
	}


    public function download_dokumen_publik($id)
    {
        $id_dokumen_publik = bap_crypt($id, 'D');
        $dokumen_publik = $this->db->query("SELECT * from dokumen_publik where id_dokumen_publik='$id_dokumen_publik'")->row_array();
        $file = $dokumen_publik['nama_file'];
        $pecah = explode('.', $file);
        $extensi = end($pecah);
        $download =  'file/dokumen_publik/'.$file;
        // force_download($download,NULL);

        force_download($dokumen_publik['judul_file'].'.'.$extensi, file_get_contents($download));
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



	public function visimisi_rpjmd()
	{

        $profile = $this->db->query("SELECT * from profile where id_profile='2'")->row_array();
	
        $data['konten'] = $profile;
		$this->template->load('template/home','home/profile/visimisi_rpjmd', $data);

		// $this->load->view('template/admin');
	}



}
