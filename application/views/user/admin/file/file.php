<div class="container-fluid">
            <div class="row">
              
              <div class="col-xl-12 col-md-12 box-col-12">
                <div class="file-content">
                  <div class="card">

                    <div class="card-body file-manager">
                    	<table class="table" id="file">
                        <thead>
                          <tr>
                            <th>No</th>
                            <th>Kegiatan</th>
                            <th>OPD Pelaksana</th>
                            <th>Jadwal Pelakanaan</th>
                            <th>Dilaksanakan Di</th>
                            <th>Publikasikan</th>
                            <!-- <th>Jenis Kegiatan</th> -->
                            <th>Link file</th>
                        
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



file();
	function file()
	{
		$('#file').DataTable(
		{
	        processing	: true,
	        serverSide	: true,
	        bDestroy	: true,
	        responsive	: true,
	        ajax		: {
				          	url 	: '<?php echo base_url() ?>/user/admin/file/dt_file',
				            type 	: "POST",
				          	data 	: {},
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



function hapus_file(id_file, nama_file)
	{
		Swal.fire({
			  title: 'Warning',
			  text: 'Hapus file '+nama_file+' .?',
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
							url     : baseUrl('/user/admin/file/hapus_file'),
							dataType: 'JSON',
							type    : 'POST',
							data    : { 
								id_file : id_file,
								
							},
							success : function(data)
							{
								if(data.status == true)
								{
									Swal.fire(
								      'Dihapus!',
								      'Data file dihapus',
								      'success'
								    );
									// $('#modal_input_solusi_permasalahan').modal('hide');
								}
									$('#file').DataTable().ajax.reload();
							},
							error : function(){
								
							}
						});
			

			  
			  }
			});	
	}
          </script>