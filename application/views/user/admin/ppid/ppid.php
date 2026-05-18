<div class="container-fluid">
            <div class="row">
              	


                    



              <div class="col-xl-12 col-md-12 box-col-12">
                <div class="file-content">
                  <div class="card">

                    <div class="card-body file-manager">
                      	<div>
                      		<a href="javascript:void(0)" onclick="ppid(1)" class="btn btn-info btn-sm">Informasi Secara Berkala</a>
	                      	<a href="javascript:void(0)" onclick="ppid(2)" class="btn btn-info btn-sm">Informasi Serta Merta</a>
	                      	<a href="javascript:void(0)" onclick="ppid(3)" class="btn btn-info btn-sm">Informasi Setiap Saat</a>
	                      	<a href="javascript:void(0)" onclick="ppid(0)" class="btn btn-info btn-sm">Semua</a>
                      	</div> <br>
                      	<?php echo $this->session->userdata('pesan') ?>
                    	<table class="table" id="ppid">
                        <thead>
                          <tr>
                            <th>No</th>
                            <th>Kategori</th>
                            <th>Judul File</th>
                            <th>Keterangan File</th>
                            <th>Tgl Upload</th>
                        
                            <th>Option</th>
                          </tr>
                        </thead>
                       
                     <!--    <tfoot>
                          <tr>
                            <th>Name</th>
                            <th>Position</th>
                            <th>Office</th>
                            <th>Age</th>
                            <th>Start date</th>
                            <th>Salary</th>
                          </tr>
                        </tfoot> -->
                      </table>



                      <span style="color:red">Catatan <br>
                      	Lengkapi datanya <br>
                      	datatabel ajax reload tidak berfungsi
                      </span>
                     
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>


<script type="text/javascript" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
          <script type="text/javascript">
          	
// $(document).ready( function () {
//     $('#data_sipedal').DataTable();
// } );



ppid(0);
	function ppid(kelompok)
	{
		console.log(kelompok);
		$('#ppid').DataTable(
		{
	        processing	: true,
	        serverSide	: true,
	        bDestroy	: true,
	        responsive	: true,
	        ajax		: {
				          	url 	: '<?php echo base_url() ?>/user/admin/ppid/dt_ppid',
				            type 	: "POST",
				          	data 	: {
				          		kelompok : kelompok
				          	},
	        			  },
	        columnDefs  : [
						  	{
						    	targets	 	: [ 0, -1 ],
						    	orderable 	: false,
						    },
						    {
								width		: "1%",
								targets		: [ 0 ],
							},
							{
								className	: "dt-center",
								targets		: [ -1 ],
							},
	        			  ],

    	});
	}



function hapus_ppid(id_ppid, nama_ppid)
	{
		Swal.fire({
			  title: 'Warning',
			  html: 'Hapus dokumen publik<br> '+nama_ppid+' .?',
			  icon: 'warning',
			  showCancelButton: true,
			  confirmButtonColor: '#3085d6',
			  cancelButtonColor: '#d33',
			  confirmButtonText: 'Hapus',
			  cancelButtonText: 'Batal'
			}).then((result) => {
			  if (result.isConfirmed) {
			  			$.ajax(
						{
							url     : baseUrl('/user/admin/ppid/hapus_ppid'),
							dataType: 'JSON',
							type    : 'POST',
							data    : { 
								id_ppid : id_ppid,
								
							},
							success : function(data)
							{
								if(data.status == true)
								{
									Swal.fire(
								      'Dihapus!',
								      'Data ppid dihapus',
								      'success'
								    );
									// $('#modal_input_solusi_permasalahan').modal('hide');
								}
									$('#ppid').DataTable().ajax.reload();
							},
							error : function(){
								
							}
						});
			

			  
			  }
			});	
	}
          </script>