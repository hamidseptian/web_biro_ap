<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan_kegiatan extends CI_Controller {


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
		$data['judul'] = 'Data Laporan';


		$data['top_button'] = '<a href="'.base_url('user/admin/laporan_kegiatan/tambah').'" class="btn btn-info btn-xs">Tambah Laporan</a>';
		$this->template->load('template/admin','user/admin/laporan_kegiatan/laporan_kegiatan', $data);

		// $this->load->view('template/admin');
	}

	public function tambah()
	{
		$data['judul'] = 'Tambah Laporan';
		$data['top_button'] = '<a href="'.base_url('user/admin/laporan_kegiatan').'" class="btn btn-info btn-xs">Kembali</a>';
		$this->template->load('template/admin','user/admin/laporan_kegiatan/tambah', $data);

		// $this->load->view('template/admin');
	}

	public function edit($id)
	{
		$id_laporan_kegiatan = bap_crypt($id, 'D');
		$data['judul'] = 'Edit Data laporan kegiatan';
		$data['laporan_kegiatan'] = $this->db->query("SELECT * from laporan_kegiatan where id_laporan_kegiatan='$id_laporan_kegiatan'")->row_array();
		$data['top_button'] = '<a href="'.base_url('user/admin/laporan_kegiatan').'" class="btn btn-info btn-xs">Kembali</a>';
		$this->template->load('template/admin','user/admin/laporan_kegiatan/edit', $data);

		// $this->load->view('template/admin');
	}


    public function download($id)
    {
        $id_laporan_kegiatan = bap_crypt($id, 'D');
        $laporan_kegiatan = $this->db->query("SELECT * from laporan_kegiatan where id_laporan_kegiatan='$id_laporan_kegiatan'")->row_array();
        $file = $laporan_kegiatan['nama_file'];
        $pecah = explode('.', $file);
        $extensi = end($pecah);
        $download =  'file/laporan_kegiatan/'.$file;
        echo $download;
        // force_download($download,NULL);

        force_download($laporan_kegiatan['judul_file'].'.'.$extensi, file_get_contents($download));
        // $this->load->view('template/admin');
    }



    public function simpan_laporan_kegiatan(){
        $config['upload_path']          = './file/laporan_kegiatan';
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
            $redirect = 'user/admin/laporan_kegiatan/tambah';
        }else{
            array('upload_data' => $this->upload->data());
            $error = 0;
            $pesan = "<strong>Upload Success ! </strong>";
            $warna = 'alert alert-success';
            // $this->load->view('v_upload_sukses', $data);
            $redirect = 'user/admin/laporan_kegiatan/';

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
            $this->db->insert('laporan_kegiatan', $data_insert);
        }
        $this->session->set_flashdata('pesan','<div class="alert alert-secondary dark alert-dismissible fade show" role="alert"> '.$pesan.'
                      <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close" data-bs-original-title="" title=""></button>
                    </div>');
            redirect($redirect);

    }



    public function simpanedit_laporan_kegiatan(){
        $config['upload_path']          = './file/laporan_kegiatan';
        $config['allowed_types']        = 'gif|jpg|png|pdf|doc|docx';

        // $config['max_size']             = 100;
        // $config['max_width']            = 1024;
        // $config['max_height']           = 768;
        $new_file_name=date("Ymdhi");
        // $config['file_name']            = $new_file_name;
        $namafile = $_FILES['berkas']['name'] ;
            $config['max_size']         = '20000';
        $id_laporan_kegiatan = $this->input->post('id_laporan_kegiatan');
        $this->load->library('upload', $config);
        $where  = [
            'id_laporan_kegiatan'=>$this->input->post('id_laporan_kegiatan'),
          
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
                $redirect = 'user/admin/laporan_kegiatan/edit/'.$id_laporan_kegiatan;
                # code...
            }else{
                $redirect = 'user/admin/laporan_kegiatan/';

            }
        }else{
            array('upload_data' => $this->upload->data());
            $error = 0;
            $pesan = "<strong>Upload Success ! </strong>";
            $warna = 'alert alert-success';
            // $this->load->view('v_upload_sukses', $data);
            $redirect = 'user/admin/laporan_kegiatan/';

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
            $this->db->update('laporan_kegiatan', $data_insert, $where);
        $this->session->set_flashdata('pesan','<div class="alert alert-secondary dark alert-dismissible fade show" role="alert"> '.$pesan.'
                      <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close" data-bs-original-title="" title=""></button>
                    </div>');
            redirect($redirect);

    }




    public function dt_laporan_kegiatan()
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
            0=>'id_laporan_kegiatan',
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
            $q = $this->db->query("SELECT * from laporan_kegiatan where judul_file like '%$key%' limit $start, $length")->result_array();
         }else{
            $q = $this->db->query("SELECT * from laporan_kegiatan $order_by limit $start, $length ")->result_array();
         }
         $all_data = $this->db->count_all_results('laporan_kegiatan');

        foreach ($q as $k => $v) {
            $no++;
            $row    = [];
            $row[]  = $no;
            $row[]  = $v['tahun'];
            $row[]  = $v['judul_file'];
            $row[]  = bagian($v['bagian']);
            $row[]  = $v['publikasikan'];
             if ($this->session->userdata('hak_akses')=='Bagian') {
                if ($this->session->userdata('bagian')==$v['bagian']) {
                   $row[]  = '<a href="javascript:void(0)" class="btn btn-info btn-xs"  title="Hapus '.$v['judul_file'].'" onclick="hapus_laporan_kegiatan(`'.$v['id_laporan_kegiatan'].'`,`'.$v['judul_file'].'`)"><i class="fa fa-trash"></i> Hapus</a> '.
                        ' <a href="'.base_url('user/admin/laporan_kegiatan/edit/'.bap_crypt($v['id_laporan_kegiatan'])).'" class="btn btn-info btn-xs"  title="Edit '.$v['judul_file'].'"><i class="fa fa-edit"></i> Edit</a>'.
                        ' <a href="'.base_url('user/admin/laporan_kegiatan/download/'.bap_crypt($v['id_laporan_kegiatan'])).'" class="btn btn-info btn-xs"  title="Download '.$v['judul_file'].'"><i class="fa fa-download"></i> Download</a>';
                }else{
                    $row[]  = '';
                }   
            }else{
                $row[]  = '<a href="javascript:void(0)" class="btn btn-info btn-xs"  title="Hapus '.$v['judul_file'].'" onclick="hapus_laporan_kegiatan(`'.$v['id_laporan_kegiatan'].'`,`'.$v['judul_file'].'`)"><i class="fa fa-trash"></i> Hapus</a> '.
                ' <a href="'.base_url('user/admin/laporan_kegiatan/edit/'.bap_crypt($v['id_laporan_kegiatan'])).'" class="btn btn-info btn-xs"  title="Edit '.$v['judul_file'].'"><i class="fa fa-edit"></i> Edit</a>'.
                ' <a href="'.base_url('user/admin/laporan_kegiatan/download/'.bap_crypt($v['id_laporan_kegiatan'])).'" class="btn btn-info btn-xs"  title="Download '.$v['judul_file'].'"><i class="fa fa-download"></i> Download</a>';
               
            }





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



    public function hapus_laporan_kegiatan()
    {
        
            $output = [
                'status'    => false,
                // 'data'      => [],
               
            ];

            $id_laporan_kegiatan = $this->input->post('id_laporan_kegiatan');
            $q = $this->db->query("DELETE from laporan_kegiatan where id_laporan_kegiatan='$id_laporan_kegiatan'");

            $output['status'] = true;


            echo json_encode($output);
        
    }


}
