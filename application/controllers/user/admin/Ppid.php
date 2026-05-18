<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ppid extends CI_Controller {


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
		$data['judul'] = 'Data PPID';
		$data['top_button'] = '<a href="'.base_url('user/admin/ppid/tambah').'" class="btn btn-info btn-xs">Tambah</a>';
		$this->template->load('template/admin','user/admin/ppid/ppid', $data);

		// $this->load->view('template/admin');
	}

	public function tambah()
	{
		$data['judul'] = 'Tambah Data PPID';
		$data['top_button'] = '<a href="'.base_url('user/admin/ppid').'" class="btn btn-info btn-xs">Kembali</a>';
		$this->template->load('template/admin','user/admin/ppid/tambah', $data);

		// $this->load->view('template/admin');
	}

	public function edit($id)
	{
		$id_ppid = bap_crypt($id, 'D');
		$data['judul'] = 'Edit Data ppid';
		$data['ppid'] = $this->db->query("SELECT * from ppid where id_ppid='$id_ppid'")->row_array();
		$data['top_button'] = '<a href="'.base_url('user/admin/ppid').'" class="btn btn-info btn-xs">Kembali</a>';
		$this->template->load('template/admin','user/admin/ppid/edit', $data);

		// $this->load->view('template/admin');
	}


    public function download($id)
    {
        $id_ppid = bap_crypt($id, 'D');
        $ppid = $this->db->query("SELECT * from ppid where id_ppid='$id_ppid'")->row_array();
        $file = $ppid['nama_file'];
        $pecah = explode('.', $file);
        $extensi = end($pecah);
        $download =  'file/ppid/'.$file;
        echo $download;
        // force_download($download,NULL);

        force_download($ppid['judul_file'].'.'.$extensi, file_get_contents($download));
        // $this->load->view('template/admin');
    }



    public function simpan_ppid(){
        $config['upload_path']          = './file/ppid';
        $config['allowed_types']        = '*';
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
            $redirect = 'user/admin/ppid/tambah';
        }else{
            array('upload_data' => $this->upload->data());
            $error = 0;
            $pesan = "<strong>Upload Success ! </strong>";
            $warna = 'alert alert-success';
            // $this->load->view('v_upload_sukses', $data);
            $redirect = 'user/admin/ppid/';

            $data_insert = [
                'kelompok'=>$this->input->post('kategori'),
                'judul_file'=>$this->input->post('judul'),
                'nama_file'=>$new_file_name,
                'keterangan_file'=>$this->input->post('ket'),
                'tgl_upload'=>date('Y-m-d H:i:s'),
                'hit'=>0,
                'input_by'=>id_user(),
            ];
            $this->db->insert('ppid', $data_insert);
        }
        $this->session->set_flashdata('pesan','<div class="'.$warna.' dark alert-dismissible fade show" role="alert"> '.$pesan.'
                      <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close" data-bs-original-title="" title=""></button>
                    </div>');
            redirect($redirect);

    }



    public function simpanedit_ppid(){
        $config['upload_path']          = './file/ppid';
        $config['allowed_types']        = '*';
        // $config['max_size']             = 100;
        // $config['max_width']            = 1024;
        // $config['max_height']           = 768;
        $new_file_name=date("Ymdhi");
        // $config['file_name']            = $new_file_name;
        $namafile = $_FILES['berkas']['name'] ;
            $config['max_size']         = '10000';
        $id_ppid = $this->input->post('id_ppid');
        $this->load->library('upload', $config);
        $where  = [
            'id_ppid'=>$this->input->post('id_ppid'),
          
        ];

    
        if ( ! $this->upload->do_upload('berkas')){
            if ($nama_file=='') {

                    $warna = 'alert alert-success';
                $data_insert = [
                    'judul_file'=>$this->input->post('judul'),
                       'kelompok'=>$this->input->post('kategori'),
                    'keterangan_file'=>$this->input->post('ket'),
                    'tgl_upload'=>date('Y-m-d H:i:s'),
                    // 'hit'=>0,
                    'input_by'=>id_user(),
                ];
                $error = 0;
              $pesan = 'Data diperbaharui';
            }else{
                if ($this->upload->display_errors()) {
                    $pesan_ERROR = $this->upload->display_errors();
                    $error = 1;
                    $warna = 'alert alert-danger';
                    $data_insert = [
                        'judul_file'=>$this->input->post('judul'),
                           'kelompok'=>$this->input->post('kategori'),
                        'keterangan_file'=>$this->input->post('ket'),
                        'tgl_upload'=>date('Y-m-d H:i:s'),
                        // 'hit'=>0,
                        'input_by'=>id_user(),
                    ];
                }else{
                    $pesan_ERROR = '';
                    $error = 0;
                    $warna = 'alert alert-success';
                    $data_insert = [
                        'judul_file'=>$this->input->post('judul'),
                        'nama_file'=>$namafile,
                        'keterangan_file'=>$this->input->post('ket'),
                        'tgl_upload'=>date('Y-m-d H:i:s'),
                        // 'hit'=>0,
                        'input_by'=>id_user(),
                    ];

                }
                $pesan = "<strong>Upload Failed ! </strong><br>".$pesan_ERROR;

            }


            if ($error>0) {
                $redirect = 'user/admin/ppid/edit/'.$id_ppid;
                # code...
            }else{
                $redirect = 'user/admin/ppid/';

            }
        }else{
            array('upload_data' => $this->upload->data());
            $error = 0;
            $pesan = "<strong>Upload Success ! </strong>";
            $warna = 'alert alert-success';
            // $this->load->view('v_upload_sukses', $data);
            $redirect = 'user/admin/ppid/';

            $data_insert = [
                'judul_file'=>$this->input->post('judul'),
                'nama_file'=>$namafile,
                'keterangan_file'=>$this->input->post('ket'),
                'tgl_upload'=>date('Y-m-d H:i:s'),
                // 'hit'=>0,
                'input_by'=>id_user(),
            ];
        }
            $this->db->update('ppid', $data_insert, $where);
        $this->session->set_flashdata('pesan','<div class="'.$warna.' dark alert-dismissible fade show" role="alert"> '.$pesan.'
                      <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close" data-bs-original-title="" title=""></button>
                    </div>');
            redirect($redirect);

    }




    public function dt_ppid()
    {
        
        $kelompok = $this->input->post('kelompok');
           
                $tabel = 'ppid';
                if ($kelompok==1) {
                    $where          = ['kelompok'=>'Informasi Secara Berkala'];
                    # code...
                }
                elseif ($kelompok==2) {
                    $where          = ['kelompok'=>'Informasi Serta Merta'];
                    # code...
                }
                elseif ($kelompok==3) {
                    $where          = ['kelompok'=>'Informasi Setiap Saat'];
                    # code...
                }else{
                    $where          = [];

                }
            
            $column_order   = ['id_ppid'];
            $column_search  = ['judul_file'];
            $order          = ['id_ppid' => 'ASC'];
            $list           = $this->datatables_model->get_datatables($tabel,$column_order,$column_search,$order,$where);
            $data           = [];
            $no             = $_POST['start'];
                $nomor = $no;
            foreach ($list as $lists)
            {
                $nomor++;
                $row    = [];
                $row[]  = $nomor;
                $row[]  = $lists->kelompok;
                $row[]  = $lists->judul_file;
                $row[]  = $lists->keterangan_file;
                $row[]  = $lists->tgl_upload;
                $row[]  = '<a href="javascript:void(0)" class="btn btn-info btn-xs"  title="Hapus '.$lists->judul_file.'" onclick="hapus_ppid(`'.$lists->id_ppid.'`,`'.$lists->judul_file.'`)"><i class="fa fa-trash"></i> Hapus</a> '.
                '<a href="'.base_url('user/admin/ppid/edit/'.bap_crypt($lists->id_ppid)).'" class="btn btn-info btn-xs"  title="Edit '.$lists->judul_file.'"><i class="fa fa-edit"></i> Edit</a> '.
                '<a href="'.base_url('user/admin/ppid/download/'.bap_crypt($lists->id_ppid)).'" class="btn btn-info btn-xs"  title="Download '.$lists->judul_file.'"><i class="fa fa-download"></i> Download</a>';
                
              

                $data[] = $row;
            }

            $output = [
                        "draw"              => $_POST['draw'],
                        "recordsTotal"      => $this->datatables_model->count_all($tabel,$where),
                        "recordsFiltered"   => $this->datatables_model->count_filtered($tabel,$column_order,$column_search,$order,$where),
                        "data"              => $data,
                        "kelompok"              => $kelompok,
                      ];

            echo json_encode($output);
        
    }



    public function hapus_ppid()
    {
        
            $output = [
                'status'    => false,
                // 'data'      => [],
               
            ];

            $id_ppid = $this->input->post('id_ppid');
            $q = $this->db->query("DELETE from ppid where id_ppid='$id_ppid'");

            $output['status'] = true;


            echo json_encode($output);
        
    }


}
