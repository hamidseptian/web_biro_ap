<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class file extends CI_Controller {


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
		$data['judul'] = 'Data file';

        $hak_akses =$this->session->userdata('hak_akses');
        if ($hak_akses=='Admin' || $hak_akses=='Super Admin') {
		$data['top_button'] = '<a href="'.base_url('user/admin/file/tambah').'" class="btn btn-info btn-xs">Tambah file</a>';
    }else{
        $data['top_button'] = '';

    }
		// $data['file'] = $this->db->query("SELECT * from file order by tgl_pelaksanaan desc, jam_pelaksanaan desc")->result_array();
		$this->template->load('template/admin','user/admin/file/file', $data);

		// $this->load->view('template/admin');
	}

	public function tambah()
	{
		$data['judul'] = 'Tambah Data file';
        $data['skpd'] = $this->db->query("SELECT nama_instansi from master_instansi where is_active='1'")->result_array();
		$data['top_button'] = '<a href="'.base_url('user/admin/file').'" class="btn btn-info btn-xs">Kembali</a>';
		$this->template->load('template/admin','user/admin/file/tambah', $data);

		// $this->load->view('template/admin');
	}

	public function edit($id)
	{
		$id_file = bap_crypt($id, 'D');
		$data['judul'] = 'Edit Data file';

        $data['skpd'] = $this->db->query("SELECT nama_instansi from master_instansi where is_active='1'")->result_array();
		$data['file'] = $this->db->query("SELECT * from file where id_file='$id_file'")->row_array();
		$data['top_button'] = '<a href="'.base_url('user/admin/file').'" class="btn btn-info btn-xs">Kembali</a>';
		$this->template->load('template/admin','user/admin/file/edit', $data);

		// $this->load->view('template/admin');
	}


	public function simpan_file()
	{
		$data = [
		'nama_kegiatan' =>$this->input->post('nama'),
        'instansi_pelaksana' =>$this->input->post('opd'),
        'tgl_pelaksanaan' =>$this->input->post('tgl'),
        'waktu_pelaksanaan' =>$this->input->post('jam'),
        'dilaksanakan_di' =>$this->input->post('lokasi'),
        'link_file' =>$this->input->post('link'),
        'publikasikan' =>$this->input->post('publish'),
        'created_at' =>timestamp(),
		];
		$this->db->insert('file', $data);
         $this->session->set_flashdata('pesan','<div class="alert alert-secondary dark alert-dismissible fade show" role="alert"> '.$pesan.'
                      <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close" data-bs-original-title="" title=""></button>
                    </div>');
		redirect('user/admin/file');

		// $this->load->view('template/admin');
	}


	public function simpanedit_file()
	{
		$data = [
        'nama_kegiatan' =>$this->input->post('nama'),
        'instansi_pelaksana' =>$this->input->post('opd'),
        'tgl_pelaksanaan' =>$this->input->post('tgl'),
        'waktu_pelaksanaan' =>$this->input->post('jam'),
        'dilaksanakan_di' =>$this->input->post('lokasi'),
        'link_file' =>$this->input->post('link'),
        'publikasikan' =>$this->input->post('publish'),
        'created_at' =>timestamp(),
        ];
		$where = ['id_file'=>$this->input->post('id_file')];
		$this->db->update('file', $data, $where);
		redirect('user/admin/file');

		// $this->load->view('template/admin');
	}





    public function dt_file()
    {
        

        $hak_akses =$this->session->userdata('hak_akses');

           
                $tabel = 'file';
                $where          = [];
            
            $column_order   = ['tgl_pelaksanaan','jam_pelaksanaan'];
            $column_search  = ['nama_kegiatan','instansi_pelaksana'];
            $order          = ['tgl_pelaksanaan' => 'DESC','jam_pelaksanaan' => 'DESC'];
            $list           = $this->datatables_model->get_datatables($tabel,$column_order,$column_search,$order,$where);
            $data           = [];
            $no             = $_POST['start'];
            $nomor = 1;
            foreach ($list as $lists)
            {
                $row    = [];
                $row[]  = $nomor++;
                $row[]  = $lists->nama_kegiatan;
                $row[]  = $lists->instansi_pelaksana;
                $row[]  = $lists->tgl_pelaksanaan.'<br>'.$lists->waktu_pelaksanaan;
                $row[]  = $lists->dilaksanakan_di;
                $row[]  = $lists->publikasikan;
                // $row[]  = $lists->tipe_kegiatan;
                $row[]  = '<a href="'.$lists->link_file.'" target="_blank" title="Lihat File '.$lists->nama_kegiatan.'" >'.$lists->link_file.'</a> ';
                 if ($hak_akses=='Admin' || $hak_akses=='Super Admin') {
                    $row[]  = '<a href="#" class="btn btn-info btn-xs"  title="Hapus '.$lists->nama_kegiatan.'" onclick="hapus_file(`'.$lists->id_file.'`,`'.$lists->nama_kegiatan.'`)"><i class="fa fa-trash"></i> Hapus</a> '.
                    '<a href="'.base_url('user/admin/file/edit/'.bap_crypt($lists->id_file)).'" class="btn btn-info btn-xs"  title="Edit '.$lists->nama_kegiatan.'"><i class="fa fa-edit"></i> Edit</a>';
                }else{
                    $row[] = '';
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



    public function hapus_file()
    {
        
            $output = [
                'status'    => false,
                // 'data'      => [],
               
            ];

            $id_file = $this->input->post('id_file');
            $q = $this->db->query("DELETE from file where id_file='$id_file'");

            $output['status'] = true;


            echo json_encode($output);
        
    }


}
