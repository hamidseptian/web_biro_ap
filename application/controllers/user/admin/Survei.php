<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Survei extends CI_Controller {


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
		$data['judul'] = 'Data Survei';


		$data['top_button'] = '<a href="'.base_url('user/admin/survei/tambah').'" class="btn btn-info btn-xs">Tambah Laporan</a>';
		$this->template->load('template/admin','user/admin/survei/survei', $data);

		// $this->load->view('template/admin');
	}

	public function tambah()
	{
		$data['judul'] = 'Tambah Laporan';
		$data['top_button'] = '<a href="'.base_url('user/admin/survei').'" class="btn btn-info btn-xs">Kembali</a>';
		$this->template->load('template/admin','user/admin/survei/tambah', $data);

		// $this->load->view('template/admin');
	}

	public function edit($id)
	{
		$id_survei = bap_crypt($id, 'D');
		$data['judul'] = 'Edit Data laporan kegiatan';
		$data['survei'] = $this->db->query("SELECT * from survei where id_survei='$id_survei'")->row_array();
		$data['top_button'] = '<a href="'.base_url('user/admin/survei').'" class="btn btn-info btn-xs">Kembali</a>';
		$this->template->load('template/admin','user/admin/survei/edit', $data);

		// $this->load->view('template/admin');
	}


    public function download($id)
    {
        $id_survei = bap_crypt($id, 'D');
        $survei = $this->db->query("SELECT * from survei where id_survei='$id_survei'")->row_array();
        $file = $survei['nama_file'];
        $pecah = explode('.', $file);
        $extensi = end($pecah);
        $download =  'file/survei/'.$file;
        echo $download;
        // force_download($download,NULL);

        force_download($survei['judul_file'].'.'.$extensi, file_get_contents($download));
        // $this->load->view('template/admin');
    }



    public function simpan_survei(){
        $config['upload_path']          = './file/survei';
        $config['allowed_types']        = 'gif|jpg|png|pdf|doc|docx';
        // $config['max_size']             = 100;
        // $config['max_width']            = 1024;
        // $config['max_height']           = 768;
        $namafile = $_FILES['berkas']['name'] ;
        $pecah = explode(".", $namafile);
        $extensi = end($pecah);
        $new_file_name=date("Ymdhi").'.'.$extensi;
        $config['file_name']            = $new_file_name;
            $config['max_size']         = '20000';
 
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
            $redirect = 'user/admin/survei/tambah';
        }else{
            array('upload_data' => $this->upload->data());
            $error = 0;
            $pesan = "<strong>Upload Success ! </strong>";
            $warna = 'alert alert-success';
            // $this->load->view('v_upload_sukses', $data);
            $redirect = 'user/admin/survei/';

            $data_insert = [
                'judul_file'=>$this->input->post('judul'),
                'nama_file'=>$new_file_name,
                'publikasikan'=>$this->input->post('publikasikan'),
                'bagian'=>$this->input->post('bagian'),
                'tgl_upload'=>date('Y-m-d H:i:s'),
                'hit'=>0,

                    'tahun'=>$this->input->post('tahun'),
                'input_by'=>id_user(),
            ];
            $this->db->insert('survei', $data_insert);
        }
        $this->session->set_flashdata('pesan','<div class="alert alert-secondary dark alert-dismissible fade show" role="alert"> '.$pesan.'
                      <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close" data-bs-original-title="" title=""></button>
                    </div>');
            redirect($redirect);

    }



    public function simpanedit_survei(){
        $config['upload_path']          = './file/survei';
        $config['allowed_types']        = 'gif|jpg|png|pdf|doc|docx';

        // $config['max_size']             = 100;
        // $config['max_width']            = 1024;
        // $config['max_height']           = 768;
        $new_file_name=date("Ymdhi");
        // $config['file_name']            = $new_file_name;
        $namafile = $_FILES['berkas']['name'] ;
            $config['max_size']         = '20000';
        $id_survei = $this->input->post('id_survei');
        $this->load->library('upload', $config);
        $where  = [
            'id_survei'=>$this->input->post('id_survei'),
          
        ];

    
        if ( ! $this->upload->do_upload('berkas')){
            if ($nama_file=='') {
                  $data_insert = [
                'judul_file'=>$this->input->post('judul'),
                'publikasikan'=>$this->input->post('publikasikan'),
                'bagian'=>$this->input->post('bagian'),
                'tgl_upload'=>date('Y-m-d H:i:s'),

                    'tahun'=>$this->input->post('tahun'),
                'input_by'=>id_user(),
            ];
                $error = 0;
              
            }else{
                if ($this->upload->display_errors()) {
                    $pesan_ERROR = $this->upload->display_errors();
                    $error = 1;
                    $warna = 'alert alert-danger';
                    $data_insert = [
                        'judul_file'=>$this->input->post('judul'),
                        'keterangan_file'=>$this->input->post('ket'),
                    'publikasikan'=>$this->input->post('publikasikan'),
                    'tahun'=>$this->input->post('tahun'),
                        'tgl_edit'=>date('Y-m-d H:i:s'),
                        'input_by'=>id_user(),
                    ];
                }else{
                    $pesan_ERROR = '';
                    $error = 0;
                    $warna = 'alert alert-success';
                     $data_insert = [
                        'judul_file'=>$this->input->post('judul'),
                        'publikasikan'=>$this->input->post('publikasikan'),
                        'bagian'=>$this->input->post('bagian'),
                        'tgl_upload'=>date('Y-m-d H:i:s'),

                        'tahun'=>$this->input->post('tahun'),
                        'input_by'=>id_user(),
                    ];

                }
                $pesan = "<strong>Upload Failed ! </strong><br>".$pesan_ERROR;

            }


            if ($error>0) {
                $redirect = 'user/admin/survei/edit/'.$id_survei;
                # code...
            }else{
                $redirect = 'user/admin/survei/';

            }
        }else{
            array('upload_data' => $this->upload->data());
            $error = 0;
            $pesan = "<strong>Upload Success ! </strong>";
            $warna = 'alert alert-success';
            // $this->load->view('v_upload_sukses', $data);
            $redirect = 'user/admin/survei/';

             $data_insert = [
                'judul_file'=>$this->input->post('judul'),
                'nama_file'=>$new_file_name,
                'publikasikan'=>$this->input->post('publikasikan'),
                'bagian'=>$this->input->post('bagian'),
                'tgl_upload'=>date('Y-m-d H:i:s'),
                'hit'=>0,
                'input_by'=>id_user(),
            ];
        }
            $this->db->update('survei', $data_insert, $where);
        $this->session->set_flashdata('pesan','<div class="alert alert-secondary dark alert-dismissible fade show" role="alert"> '.$pesan.'
                      <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close" data-bs-original-title="" title=""></button>
                    </div>');
            redirect($redirect);

    }




    public function dt_survei()
    {
        $data = [];
         $no             = $_POST['start'];
         $start = $no;
         $length             = $_POST['length'];
         $key = $_POST['search']['value'];
         // untuk order by
         $order = $_POST['order'];
         $col =0; 
         $dir = "";
         if (!empty($order)) {
             foreach ($order as $o) {
                 $col = $o['column'];
                 $dir = $o['dir'];
             }
         }

         if ($dir!='asc' && $dir!='desc') {
             $dir='desc';
         }
         $valid_columns = [
            0=>'id_survei',
            'tahun',
            'judul_file',
            'bagian',
            'publikasikan'
         ];

         if (!isset($valid_columns[$col])) {
             $order= null;
         }else{
            $order = $valid_columns[$col];
         }

         if ($order!=null) {
             $order_by = "order by $order $dir";
             # code...
         }else{
             $order_by = "";

         }
         // untuk order by
         if ($key) {
            $q = $this->db->query("SELECT * from survei where nama_survei like '%$key%' limit $start, $length")->result_array();
         }else{
            $q = $this->db->query("SELECT * from survei $order_by limit $start, $length ")->result_array();
         }
         $all_data = $this->db->count_all_results('survei');

        foreach ($q as $k => $v) {
            $no++;
            $row    = [];
            $row[]  = $no;
            $row[]  = $v['nama_survei'];
            $row[]  = $v['keterangan_survei'];
             $row[]  = '<a href="javascript:void(0)" class="btn btn-info btn-xs"  title="Hapus '.$v['nama_survei'].'" onclick="hapus_survei(`'.$v['id_survei'].'`,`'.$v['nama_survei'].'`)"><i class="fa fa-trash"></i> Hapus</a> '.
                        ' <a href="'.base_url('user/admin/survei/edit/'.bap_crypt($v['id_survei'])).'" class="btn btn-info btn-xs"  title="Edit '.$v['nama_survei'].'"><i class="fa fa-edit"></i> Edit</a>'.
                        ' <a href="'.base_url('user/admin/survei/detail/'.bap_crypt($v['id_survei'])).'" class="btn btn-info btn-xs"  title="detail '.$v['nama_survei'].'"><i class="fa fa-folder-open"></i> Detail </a>';





                $data[] = $row;
            # code...
        }
           
           
            $output = [
                        "draw"              => $_POST['draw'],
                        "recordsTotal"      => $all_data,
                        "recordsFiltered"   => $all_data,
                        "data"              => $data,
                      ];

            echo json_encode($output);
        
    }



    public function hapus_survei()
    {
        
            $output = [
                'status'    => false,
                // 'data'      => [],
               
            ];

            $id_survei = $this->input->post('id_survei');
            $q = $this->db->query("DELETE from survei where id_survei='$id_survei'");

            $output['status'] = true;


            echo json_encode($output);
        
    }


}
