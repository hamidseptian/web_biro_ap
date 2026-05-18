<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pegawai extends CI_Controller {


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
		$data['judul'] = 'Data Pegawai';

         if ($this->session->userdata('hak_akses')!='Bagian') {
    		$data['top_button'] = '<a href="'.base_url('user/admin/pegawai/tambah').'" class="btn btn-info btn-xs">Tambah Pegawai</a>';
        }else{
            $data['top_button'] = '';

        }
		$data['pegawai'] = $this->db->query("SELECT * from pegawai order by urutan asc")->result_array();
		$this->template->load('template/admin','user/admin/pegawai/pegawai', $data);

		// $this->load->view('template/admin');
	}

	public function tambah()
	{
		$data['judul'] = 'Tambah Data Pegawai';
		$data['top_button'] = '<a href="'.base_url('user/admin/pegawai').'" class="btn btn-info btn-xs">Kembali</a>';
		$this->template->load('template/admin','user/admin/pegawai/tambah', $data);

		// $this->load->view('template/admin');
	}

	public function edit($id)
	{
		$id_pegawai = bap_crypt($id, 'D');
		$data['judul'] = 'Edit Data Pegawai';
		$data['pegawai'] = $this->db->query("SELECT * from pegawai where id_pegawai='$id_pegawai'")->row_array();
		$data['top_button'] = '<a href="'.base_url('user/admin/pegawai').'" class="btn btn-info btn-xs">Kembali</a>';
		$this->template->load('template/admin','user/admin/pegawai/edit', $data);

		// $this->load->view('template/admin');
	}

    public function detail_pegawai($id)
    {
        $data = $this->db->query("SELECT * from pegawai where id_pegawai='$id'")->row_array();

         if ($data['foto']=='') {
                                $foto = base_url()."assets/gambar/user.webp";
                            }else{
                                $foto = base_url()."file/pegawai/".$data['foto'];

                            }




        $show = [
            'nip' =>$data['nip'],
            'nama' =>$data['nama'],
            'jabatan' =>$data['jabatan'],
            'gol' =>$data['golongan'] == '' ? '-' : pangkat($data['golongan']).' ('.$data['golongan'].')',
            'bagian' =>$data['bagian'] == '' ? '-' : bagian($data['bagian']),
            'foto' =>$foto,
        ];
        echo json_encode($show);

        // $this->load->view('template/admin');
    }


	// public function simpan_pegawai()
	// {
	// 	$data = [
	// 	'nip' =>$this->input->post('nip'),
	// 	'nama' =>$this->input->post('nama'),
	// 	'jabatan' =>$this->input->post('jabatan'),
	// 	'pangkat' =>$this->input->post('pangkat'),
	// 	'urutan'  =>$this->input->post('urutan'),
 //        'bagian'  =>$this->input->post('bagian'),
	// 	];
	// 	$this->db->insert('pegawai', $data);
	// 	redirect('user/admin/pegawai');

	// 	// $this->load->view('template/admin');
	// }





    public function simpan_pegawai(){
        $config['upload_path']          = './file/pegawai';
        $config['allowed_types']        = 'gif|jpg|png|pdf';
        // $config['max_size']             = 100;
        // $config['max_width']            = 1024;
        // $config['max_height']           = 768;
        $namafile = $_FILES['berkas']['name'] ;
        $pecah = explode(".", $namafile);
        $extensi = end($pecah);
        $new_file_name=date("Ymdhis").'.'.$extensi;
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
            $redirect = 'user/admin/pegawai/tambah';
        }else{
            array('upload_data' => $this->upload->data());
            $error = 0;
            $pesan = "<strong>Upload Success ! </strong>";
            $warna = 'alert alert-success';
            // $this->load->view('v_upload_sukses', $data);
            $redirect = 'user/admin/pegawai/';

             $data_insert = [
             'nip' =>$this->input->post('nip'),
             'nama' =>$this->input->post('nama'),
             'jabatan' =>$this->input->post('jabatan'),
             'pangkat' =>$this->input->post('pangkat'),
             'urutan'  =>$this->input->post('urutan'),
            'bagian'  =>$this->input->post('bagian'),
            'foto'  =>$new_file_name,
            ];
            $this->db->insert('pegawai', $data_insert);
        }
        $this->session->set_flashdata('pesan','<div class="alert alert-secondary dark alert-dismissible fade show" role="alert"> '.$pesan.'
                      <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close" data-bs-original-title="" title=""></button>
                    </div>');
            redirect($redirect);

    }





	// public function simpanedit_pegawai()
	// {
	// 	$data = [
	// 	'nip' =>$this->input->post('nip'),
	// 	'nama' =>$this->input->post('nama'),
	// 	'jabatan' =>$this->input->post('jabatan'),
	// 	'pangkat' =>$this->input->post('pangkat'),
	// 	'urutan'  =>$this->input->post('urutan'),
	// 	];
	// 	$where = ['id_pegawai'=>$this->input->post('id_pegawai')];
	// 	$this->db->update('pegawai', $data, $where);
	// 	redirect('user/admin/pegawai');

	// 	// $this->load->view('template/admin');
	// }



    public function simpanedit_pegawai(){
        $config['upload_path']          = './file/pegawai';
        $config['allowed_types']        = 'gif|jpg|png|jpeg';
        // $config['max_size']             = 100;
        // $config['max_width']            = 1024;
        // $config['max_height']           = 768;
        
        $namafile = $_FILES['berkas']['name'] ;
        // $config['file_name']            = $new_file_name;
         $pecah = explode(".", $namafile);
        $extensi = end($pecah);
        $new_file_name=date("Ymdhis").'.'.$extensi;
        $config['file_name']            = $new_file_name;
            $config['max_size']         = '10000';
        $id_pegawai = $this->input->post('id_pegawai');
        $this->load->library('upload', $config);
        $where  = [
            'id_pegawai'=>$this->input->post('id_pegawai'),
          
        ];

    
        if ( ! $this->upload->do_upload('berkas')){
            if ($nama_file=='') {
                $data_insert = [
                    'nip' =>$this->input->post('nip'),
                     'nama' =>$this->input->post('nama'),
                     'jabatan' =>$this->input->post('jabatan'),
                     'pangkat' =>$this->input->post('pangkat'),
                     'urutan'  =>$this->input->post('urutan'),
                ];
                $error = 0;
              
            }else{
                if ($this->upload->display_errors()) {
                    $pesan_ERROR = $this->upload->display_errors();
                    $error = 1;
                    $warna = 'alert alert-danger';
                    $data_insert = [
                    'nip' =>$this->input->post('nip'),
                     'nama' =>$this->input->post('nama'),
                     'jabatan' =>$this->input->post('jabatan'),
                     'pangkat' =>$this->input->post('pangkat'),
                     'urutan'  =>$this->input->post('urutan'),
                    ];
                }else{
                    $pesan_ERROR = '';
                    $error = 0;
                    $warna = 'alert alert-success';
                    $data_insert = [
                    'nip' =>$this->input->post('nip'),
                     'nama' =>$this->input->post('nama'),
                     'jabatan' =>$this->input->post('jabatan'),
                     'pangkat' =>$this->input->post('pangkat'),
                     'urutan'  =>$this->input->post('urutan'),
                        'foto'=>$new_file_name,

                    ];

                }
                $pesan = "<strong>Upload Failed ! </strong><br>".$pesan_ERROR;

            }


            if ($error>0) {
                $redirect = 'user/admin/pegawai/edit/'.$id_pegawai;
                # code...
            }else{
                $redirect = 'user/admin/pegawai/';

            }
        }else{
            array('upload_data' => $this->upload->data());
            $error = 0;
            $pesan = "<strong>Upload Success ! </strong>";
            $warna = 'alert alert-success';
            // $this->load->view('v_upload_sukses', $data);
            $redirect = 'user/admin/pegawai/';

            $data_insert = [
                'nip' =>$this->input->post('nip'),
                     'nama' =>$this->input->post('nama'),
                     'jabatan' =>$this->input->post('jabatan'),
                     'pangkat' =>$this->input->post('pangkat'),
                     'urutan'  =>$this->input->post('urutan'),
                        'foto'=>$new_file_name,
            ];
        }
            $this->db->update('pegawai', $data_insert, $where);
        $this->session->set_flashdata('pesan','<div class="alert alert-secondary dark alert-dismissible fade show" role="alert"> '.$pesan.'
                      <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close" data-bs-original-title="" title=""></button>
                    </div>');
            redirect($redirect);

    }





    public function dt_pegawai()
    {
        
           
                $tabel = 'pegawai';
                $where          = [];
            
            $column_order   = ['urutan'];
            $column_search  = ['nama','nip'];
            $order          = ['urutan' => 'DESC'];
            $list           = $this->datatables_model->get_datatables($tabel,$column_order,$column_search,$order,$where);
            $data           = [];
            $no             = $_POST['start'];
            $nomor = 1;
            foreach ($list as $lists)
            {
                $row    = [];
                $row[]  = $nomor++;

                 if ($lists->foto=='') {
                                $foto = base_url()."assets/gambar/user.webp";
                            }else{
                                $foto = base_url()."file/pegawai/".$lists->foto;

                            } 


                $row[]  = '<img src="'.$foto.'" width="100p">';
                $row[]  = $lists->nip;
                $row[]  = $lists->nama;
                $row[]  = $lists->jabatan;
                $row[]  = $lists->bagian == '' ? '' : bagian($lists->bagian);
                $row[]  = $lists->pangkat == '' ? $lists->pangkat : pangkat($lists->pangkat).' ('.$lists->pangkat.')';
                 if ($this->session->userdata('hak_akses')!='Bagian') {
                    $row[]  = '<a href="#" class="btn btn-info btn-xs"  title="Hapus '.$lists->nama.'" onclick="hapus_pegawai(`'.$lists->id_pegawai.'`,`'.$lists->nama.'`)"><i class="fa fa-trash"></i> Hapus</a> '.
                        '<a href="'.base_url('user/admin/pegawai/edit/'.bap_crypt($lists->id_pegawai)).'" class="btn btn-info btn-xs"  title="Edit '.$lists->nama.'"><i class="fa fa-edit"></i> Edit</a>';
                }else{
                    $row[]  = '';

                }
                
              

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



    public function hapus_pegawai()
    {
        
            $output = [
                'status'    => false,
                // 'data'      => [],
               
            ];

            $id_pegawai = $this->input->post('id_pegawai');
            $q = $this->db->query("DELETE from pegawai where id_pegawai='$id_pegawai'");

            $output['status'] = true;


            echo json_encode($output);
        
    }


}
