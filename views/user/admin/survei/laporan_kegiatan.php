<div class="container-fluid">
            <div class="row">
              
              <div class="col-xl-12 col-md-12 box-col-12">
                <div class="file-content">
                  <div class="card">

                    <div class="card-body file-manager">
                    	<table class="table" id="survei">
                        <thead>
                          <tr>
                            <th>No</th>
                            <th>Nama Survei</th>
                            <th>Keterangan Survei</th>
                        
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



survei();
	function survei()
	{
		$('#survei').DataTable(
		{
	        processing	: test(),
	        serverSide	: true,
	        bDestroy	: true,
	        responsive	: true,
	        ajax		: {
				          	url 	: '<?php echo base_url() ?>/user/admin/survei/dt_survei',
				            type 	: "POST",
				          	data 	: {},
	        			  },
	     
    	});
	}


function test(){
	return 1321;
}
function hapus_survei(id_survei, nama_survei)
	{
		Swal.fire({
			  title: 'Warning',
			  html: 'Hapus Laporan<br> '+nama_survei+' .?',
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
							url     : baseUrl('/user/admin/survei/hapus_survei'),
							dataType: 'JSON',
							type    : 'POST',
							data    : { 
								id_survei : id_survei,
								
							},
							success : function(data)
							{
								if(data.status == true)
								{
									Swal.fire(
								      'Dihapus!',
								      'Data survei dihapus',
								      'success'
								    );
									// $('#modal_input_solusi_permasalahan').modal('hide');
								}
									$('#survei').DataTable().ajax.reload(null, false);
							},
							error : function(){
								
							}
						});
			

			  
			  }
			});	
	}
          </script>