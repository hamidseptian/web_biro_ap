<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class galeri extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
       	
       	$this->load->model('m_data');
        $this->id_tupoksi = 1;
    }
	public function index()
	{
		
		// $data['jenis'] = $jenis;


		$galeri	=$this->db->order_by('id_galeri','DESC')->get('galeri');
		$jumlah_data =$galeri->num_rows();
		$this->load->library('pagination');
		$config['base_url'] = base_url().'home/galeri/index';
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


		// $data['galeri'] = $this->m_data->data('galeri',$config['per_page'],$from);
			$this->db->order_by('id_galeri', 'DESC');
			$data['galeri'] = $this->db->get('galeri',$config['per_page'],$from)->result_array(); 





		// $data['galeri'] = $this->db->get_where('galeri', ['publish'=>'Ya'])->result_array();
		$this->template->load('template/home','home/galeri/galeri', $data);
	}
	
	public function album($id)
	{
		$id_galeri = bap_crypt($id, 'D');
		$data['galeri'] = $galeri = $this->db->query("SELECT * from galeri where id_galeri='$id_galeri'")->row_array();
        $detail_galeri =  $this->db->query("SELECT * from detail_galeri where id_galeri='$id_galeri'")->result_array();
		$data['judul'] = $galeri['nama_album'];
        $data['detail_galeri'] = $detail_galeri;
		$data['top_button'] = '<a class="btn btn-primary btn-xs" type="button" data-bs-toggle="modal" data-original-title="test" data-bs-target="#upload_foto">Tambah Foto</a> <a href="'.base_url('user/admin/galeri').'" class="btn btn-info btn-xs">Kembali</a>';
		$this->template->load('template/home','home/galeri/album', $data);

		// $this->load->view('template/admin');
	}

}
