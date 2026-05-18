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
                            <th>Nama Grup</th>
                            <th>Banyak Dokumen</th>
                            <th>Dipublikasikan</th>
                            <th>Option</th>
                          </tr>
                        </thead>
                       <?php foreach ($group as $k => $v): ?>
                       	 <tr>
                            <td><?php echo $k+1 ?></td>
                            <td><?php echo 	$v['nama_group'] ?></td>
                            <td><?php echo 	$v['count'] ?></td>
                            <td><?php echo 	$v['publikasikan'] ?></td>
                            <td>
                            	<a href="#" onclick="hapus_group_dokumen_publik('<?php echo $v['id_group'] ?>', '<?php echo 	$v['nama_group'] ?>')" class="btn btn-info btn-xs">Hapus</a>
                            </td>
                          </tr>
                       	
                       <?php endforeach ?>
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
          	
          	
$(document).ready( function () {
    $('#dokumen_publik').DataTable();
} );

function hapus_group_dokumen_publik(id_group, nama_dokumen_publik)
	{
		Swal.fire({
			  title: 'Warning',
			  html: 'Hapus Group dokumen publik<br> '+nama_dokumen_publik+' .?',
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
							url     : baseUrl('/user/admin/dokumen_publik/hapus_group_dokumen_publik'),
							dataType: 'JSON',
							type    : 'POST',
							data    : { 
								id_group : id_group,
								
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
									$('#dokumen_publik').DataTable().reload();
							},
							error : function(){
								alert('e')
							}
						});
			

			  
			  }
			});	
	}
          </script>