<div class="container-fluid">
            <div class="row">
              
              <div class="col-xl-12 col-md-12 box-col-12">
                <div class="file-content">
                  <div class="card">

                    <div class="card-body file-manager">
                    	<table class="table" id="dokumen_publik">
                        <thead>
                          <tr>
                            <th>No</th>
                            <th>Judul File</th>
                            <th>Keterangan File</th>
                            <th>Dipublikasikan</th>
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



dokumen_publik();
	function dokumen_publik()
	{
		$('#dokumen_publik').DataTable(
		{
	        processing	: true,
	        serverSide	: true,
	        bDestroy	: true,
	        responsive	: true,
	        ajax		: {
				          	url 	: '<?php echo base_url() ?>/user/admin/dokumen_publik/dt_dokumen_publik',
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



function hapus_dokumen_publik(id_dokumen_publik, nama_dokumen_publik)
	{
		Swal.fire({
			  title: 'Warning',
			  html: 'Hapus dokumen publik<br> '+nama_dokumen_publik+' .?',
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
							url     : baseUrl('/user/admin/dokumen_publik/hapus_dokumen_publik'),
							dataType: 'JSON',
							type    : 'POST',
							data    : { 
								id_dokumen_publik : id_dokumen_publik,
								
							},
							success : function(data)
							{
								if(data.status == true)
								{
									Swal.fire(
								      'Dihapus!',
								      'Data dokumen_publik dihapus',
								      'success'
								    );
									// $('#modal_input_solusi_permasalahan').modal('hide');
								}
									$('#dokumen_publik').DataTable().ajax.reload();
							},
							error : function(){
								
							}
						});
			

			  
			  }
			});	
	}
          </script>