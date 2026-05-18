<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Galeri extends CI_Controller {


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
		$data['judul'] = 'Galeri';
        $data['galeri'] = $this->db->query("SELECT * from galeri")->result_array();
		$data['top_button'] = '<a href="'.base_url('user/admin/galeri/tambah').'" class="btn btn-info btn-xs">Tambah Galeri</a>';
		$this->template->load('template/admin','user/admin/galeri/galeri', $data);

		// $this->load->view('template/admin');
	}

	public function tambah()
	{
		$data['judul'] = 'Tambah Album Galeri';
		$data['top_button'] = '<a href="'.base_url('user/admin/galeri').'" class="btn btn-info btn-xs">Kembali</a>';
		$this->template->load('template/admin','user/admin/galeri/tambah', $data);

		// $this->load->view('template/admin');
	}

	public function album($id)
	{
		$id_galeri = bap_crypt($id, 'D');
		$data['galeri'] = $galeri = $this->db->query("SELECT * from galeri where id_galeri='$id_galeri'")->row_array();
        $detail_galeri =  $this->db->query("SELECT * from detail_galeri where id_galeri='$id_galeri'")->result_array();
		$data['judul'] = $galeri['nama_album'].'<small>'.bagian($galeri['bagian']).'<br>'.$galeri['keterangan'].'</small>';
        $data['nama_album'] = $galeri['nama_album'];
        $data['detail_galeri'] = $detail_galeri;

        if ($this->session->userdata('hak_akses')=='Bagian') {
            if ($this->session->userdata('bagian')==$galeri['bagian']) {
                $data['top_button'] = '<a class="btn btn-primary btn-xs" type="button" data-bs-toggle="modal" data-original-title="test" data-bs-target="#upload_foto">Tambah Foto</a> <a href="'.base_url('user/admin/galeri/hapus/'.$id).'" class="btn btn-info btn-xs">Hapus Foto</a>';
                $data['top_button'] .= ' <a href="'.base_url('user/admin/galeri/edit/').$id.'" class="btn btn-info btn-xs">Edit</a>';
            }else{
                  $data['top_button'] = '';
            }   
        }
        elseif ($this->session->userdata('hak_akses')=='Umum') {
            if ($galeri['bagian']=='Umum') {
                $data['top_button'] = '<a class="btn btn-primary btn-xs" type="button" data-bs-toggle="modal" data-original-title="test" data-bs-target="#upload_foto">Tambah Foto</a> <a href="'.base_url('user/admin/galeri/hapus/'.$id).'" class="btn btn-info btn-xs">Hapus Foto</a>';
                $data['top_button'] .= ' <a href="'.base_url('user/admin/galeri/edit/').$id.'" class="btn btn-info btn-xs">Edit</a>';
            }else{
                  $data['top_button'] = '';
            }   
        }else{
            $data['top_button'] = '<a class="btn btn-primary btn-xs" type="button" data-bs-toggle="modal" data-original-title="test" data-bs-target="#upload_foto">Tambah Foto</a> <a href="'.base_url('user/admin/galeri/hapus/'.$id).'" class="btn btn-info btn-xs">Hapus Foto</a>';
            $data['top_button'] .= ' <a href="'.base_url('user/admin/galeri/edit/').$id.'" class="btn btn-info btn-xs">Edit</a>';
        }



	
        $data['top_button'] .= ' <a href="'.base_url('user/admin/galeri').'" class="btn btn-info btn-xs">Kembali</a>';
		$this->template->load('template/admin','user/admin/galeri/album', $data); 

		// $this->load->view('template/admin');
	}
    public function edit($id)
    {
        $id_galeri = bap_crypt($id, 'D');
        $data['galeri'] = $galeri = $this->db->query("SELECT * from galeri where id_galeri='$id_galeri'")->row_array();
      
        $data['top_button'] = ' <a href="'.base_url('user/admin/galeri').'" class="btn btn-info btn-xs">Kembali</a>';
        $this->template->load('template/admin','user/admin/galeri/edit', $data); 

        // $this->load->view('template/admin');
    }

    public function hapus($id)
    {
        $id_galeri = bap_crypt($id, 'D');
        $data['galeri'] = $galeri = $this->db->query("SELECT * from galeri where id_galeri='$id_galeri'")->row_array();
        $detail_galeri =  $this->db->query("SELECT * from detail_galeri where id_galeri='$id_galeri'")->result_array();
        $data['judul'] = $galeri['nama_album'];
        $data['id_galeri'] = $galeri['id_galeri'];
        $data['detail_galeri'] = $detail_galeri;
        $data['top_button'] = '<a href="'.base_url('user/admin/galeri/album/'.$id).'" class="btn btn-info btn-xs">Kembali</a>';
        $this->template->load('template/admin','user/admin/galeri/hapus', $data); 

        // $this->load->view('template/admin');
    }

    public function hapus_foto_terpilih($id)
    {
        $id_galeri = bap_crypt($id, 'E');
       $id_gambar = $this->input->post('id_gambar');
       if (count($id_gambar)>0) {
           # code...
           $id_gambar = join(',', $id_gambar);

           $x = $this->db->query("SELECT * from detail_galeri where id_detail_galeri in ($id_gambar)");
           $path = './file/galeri/';
           foreach ($x->result_array() as $k => $v) {
               $gambar_lama = $v['foto'];
               unlink($path.'/'.$gambar_lama);
           }
           $x = $this->db->query("DELETE from detail_galeri where id_detail_galeri in ($id_gambar)");
            
             $this->session->set_flashdata('pesan','<div class="alert alert-secondary dark alert-dismissible fade show" role="alert"> Foto Terpilih Dihapus
                          <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close" data-bs-original-title="" title=""></button>
                        </div>');
       }else{
        $this->session->set_flashdata('pesan','<div class="alert alert-secondary dark alert-dismissible fade show" role="alert"> Tidak ada Foto Dihapus
                          <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close" data-bs-original-title="" title=""></button>
                        </div>');
       }
            redirect('/user/admin/galeri/album/'.$id_galeri);


    }

    public function upload_foto()
    {
           $config['upload_path'] ='./file/galeri'; 
          $config['allowed_types'] = 'jpg|jpeg|png|gif';
          $config['max_size'] = '5000';
        $id_galeri = $this->input->post('id_galeri');
        $count = count($_FILES['berkas']['name']);
             for($i=0;$i<$count;$i++){
                if(!empty($_FILES['berkas']['name'][$i])){

                    $pecah = explode('.', $_FILES['berkas']['name'][$i]);
                    $extensi = end($pecah);
                    $namafile = date('Ymdhi_').$i.'.'.$extensi;
                  $_FILES['file']['name'] = $namafile ;
                  $_FILES['file']['type'] = $_FILES['berkas']['type'][$i];
                  $_FILES['file']['tmp_name'] = $_FILES['berkas']['tmp_name'][$i];
                  $_FILES['file']['error'] = $_FILES['berkas']['error'][$i];
                  $_FILES['file']['size'] = $_FILES['berkas']['size'][$i];

               
                  // $config['file_name'] = $namafile;
                  echo $namafile.'<br>';

                  $this->load->library('upload',$config); 
                  if($this->upload->do_upload('file')){

                    $data_insert = [
                        'id_galeri'=> $id_galeri,
                        'foto'=> $namafile,
                        'tgl_upload' => date('Y-m-d H:i:s'),
                    ];
                    $this->db->insert('detail_galeri', $data_insert);
                    $uploadData = $this->upload->data();
                    // $filename = $uploadData['file_name'];
                    // $data['totalFiles'][] = $filename;
                  }
                }
              }
      
              redirect('/user/admin/galeri/album/'.bap_crypt($id_galeri));
        // $this->load->view('template/admin');
    }




    public function simpan_galeri(){
        $config['upload_path']          = './file/galeri';
        $config['allowed_types']        = 'gif|jpg|png|jpeg';
        // $config['max_size']             = 100;
        // $config['max_width']            = 1024;
        // $config['max_height']           = 768;
        $namafile = $_FILES['berkas']['name'] ;
        $pecah = explode(".", $namafile);
        $extensi = end($pecah);
        $new_file_name=date("Ymdhi").'.'.$extensi;
        $config['file_name']            = $new_file_name;
            $config['max_size']         = '10000';
 
        $this->load->library('upload', $config);
    
        if ( ! $this->upload->do_upload('berkas')){
            if ($this->upload->display_errors()) {
                $pesan_ERROR = $this->upload->display_errors();
            }else{
                $pesan_ERROR = '';

            }
                $error = 1;
            $pesan = "<strong>Upload Failed ! </strong><br>".$pesan_ERROR;
            $warna = 'alert alert-danger';
            $redirect = 'user/admin/galeri/tambah';
        }else{
            array('upload_data' => $this->upload->data());
            $error = 0;
            $pesan = "<strong>Upload Success ! </strong>";
            $warna = 'alert alert-success';
            // $this->load->view('v_upload_sukses', $data);
            $redirect = 'user/admin/galeri/';

            $data_insert = [
                'nama_album'=>$this->input->post('judul'),
                'bagian'=>$this->input->post('bagian'),
                'tgl'=>$this->input->post('tgl'),
                'thumbnail'=>$new_file_name,
                'publish'=>$this->input->post('publish'),
                'keterangan '=>$this->input->post('ket'),
              
            ];
            $this->db->insert('galeri', $data_insert);
        }
        $this->session->set_flashdata('pesan','<div class="alert alert-secondary dark alert-dismissible fade show" role="alert"> '.$pesan.'
                      <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close" data-bs-original-title="" title=""></button>
                    </div>');
            redirect($redirect);

    }



    public function simpanedit_galeri(){
        $config['upload_path']          = './file/galeri';
        $config['allowed_types']        = 'gif|jpg|png|pdf';
        // $config['max_size']             = 100;
        // $config['max_width']            = 1024;
        // $config['max_height']           = 768;
        $new_file_name=date("Ymdhi");
        // $config['file_name']            = $new_file_name;
          $namafile = $_FILES['berkas']['name'] ;
        $pecah = explode(".", $namafile);
        $extensi = end($pecah);
        $new_file_name=date("Ymdhi").'.'.$extensi;
        $config['file_name']            = $new_file_name;

            $config['max_size']         = '10000';
        $this->load->library('upload', $config);
        $where  = [
            'id_galeri'=>$this->input->post('id_galeri'),
          
        ];

    
        if ( ! $this->upload->do_upload('berkas')){
            if ($nama_file=='') {
                $data_insert = [
              'nama_album'=>$this->input->post('judul'),
                'bagian'=>$this->input->post('bagian'),
                'tgl'=>$this->input->post('tgl'),
                'publish'=>$this->input->post('publish'),
                'keterangan '=>$this->input->post('ket'),
                ];
                $error = 0;
              
            }else{
                if ($this->upload->display_errors()) {
                    $pesan_ERROR = $this->upload->display_errors();
                    $error = 1;
                    $warna = 'alert alert-info';
                    $data_insert = [
                        'nama_album'=>$this->input->post('judul'),
                        'bagian'=>$this->input->post('bagian'),
                        'tgl'=>$this->input->post('tgl'),
                        'publish'=>$this->input->post('publish'),
                        'keterangan '=>$this->input->post('ket'),
                    ];
                }else{
                    $pesan_ERROR = '';
                    $error = 0;
                    $warna = 'alert alert-success';
                    $data_insert = [
                         'nama_album'=>$this->input->post('judul'),
                        'bagian'=>$this->input->post('bagian'),
                        'tgl'=>$this->input->post('tgl'),
                        'publish'=>$this->input->post('publish'),
                        'keterangan '=>$this->input->post('ket'),
                        'thumbnail'=>$new_file_name
                    ];

                }
                $pesan = "<strong>Upload Failed ! </strong><br>".$pesan_ERROR;

            }


            if ($error>0) {
                $redirect = 'user/admin/galeri/edit/'.$id_galeri;
                # code...
            }else{
                $redirect = 'user/admin/galeri/';

            }
        }else{
            array('upload_data' => $this->upload->data());
            $error = 0;
            $pesan = "<strong>Upload Success ! </strong>";
            $warna = 'alert alert-success';
            // $this->load->view('v_upload_sukses', $data);
            $redirect = 'user/admin/galeri/';

             $data_insert = [
                         'nama_album'=>$this->input->post('judul'),
                        'bagian'=>$this->input->post('bagian'),
                        'tgl'=>$this->input->post('tgl'),
                        'publish'=>$this->input->post('publish'),
                        'keterangan '=>$this->input->post('ket'),
                        'thumbnail'=>$new_file_name
                    ];
        }
            $this->db->update('galeri', $data_insert, $where);
        $this->session->set_flashdata('pesan','<div class="alert alert-secondary dark alert-dismissible fade show" role="alert"> '.$pesan.'
                      <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close" data-bs-original-title="" title=""></button>
                    </div>');
            redirect($redirect);

    }




    public function dt_galeri()
    {
        
           
                $tabel = 'galeri';
                $where          = [];
            
            $column_order   = ['tgl_upload'];
            $column_search  = ['judul_file'];
            $order          = ['tgl_upload' => 'DESC'];
            $list           = $this->datatables_model->get_datatables($tabel,$column_order,$column_search,$order,$where);
            $data           = [];
            $no             = $_POST['start'];
                $nomor = $no;
            foreach ($list as $lists)
            {
                $nomor++;
                $row    = [];
                $row[]  = $nomor;
                $row[]  = $lists->judul_file;
                $row[]  = $lists->keterangan_file;
                $row[]  = $lists->tgl_upload;
                $row[]  = '<a href="javascript:void(0)" class="btn btn-info btn-xs"  title="Hapus '.$lists->judul_file.'" onclick="hapus_galeri(`'.$lists->id_galeri.'`,`'.$lists->judul_file.'`)"><i class="fa fa-trash"></i> Hapus</a> '.
                '<a href="'.base_url('user/admin/galeri/edit/'.bap_crypt($lists->id_galeri)).'" class="btn btn-info btn-xs"  title="Edit '.$lists->judul_file.'"><i class="fa fa-edit"></i> Edit</a>'.
                '<a href="'.base_url('user/admin/galeri/download/'.bap_crypt($lists->id_galeri)).'" class="btn btn-info btn-xs"  title="Download '.$lists->judul_file.'"><i class="fa fa-download"></i> Download</a>';
                
              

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



    public function hapus_galeri()
    {
        
            $output = [
                'status'    => false,
                // 'data'      => [],
               
            ];

            $id_galeri = $this->input->post('id_galeri');
            $q = $this->db->query("DELETE from galeri where id_galeri='$id_galeri'");

            $output['status'] = true;


            echo json_encode($output);
        
    }


}
