<div class="container-fluid">
            <div class="row">
              
              <div class="col-xl-12 col-md-12 box-col-12">
                <div class="file-content">
                  <div class="card">

                    <div class="card-body file-manager">

                      <?php echo $this->session->flashdata('pesan') ?>
                    	<table class="table" id="user">
                        <thead>
                          <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Jabatan</th>
                            <th>Bagian</th>
                            <th>Hak Akses</th>
                        
                            <th>Option</th>
                          </tr>
                        </thead>
                        <tbody>
                        	<?php foreach ($user as $k => $v) { ?>
                        		  <tr>
		                            <td><?php echo $k+1 ?></td>
		                            <td><?php echo $v['nama'] ?></td>
		                            <td><?php echo $v['jabatan'] ?></td>
		                            <td><?php echo $v['bagian']=='' ? '' : bagian($v['bagian']) ?></td>
		                            <td><?php echo $v['hak_akses'] ?></td>
		                          
		                       
		                        
		                            <td>
		                            	<a href="<?php echo base_url('/user/admin/user/edit/'.bap_crypt($v['id_user'])) ?>" class="btn btn-info btn-xs" >Edit</a>
		                            	<?php if ($this->session->userdata('id_user')!=$v['id_user']) { ?>
			                            	<a href="javascript:void(0)" class="btn btn-info btn-xs" onclick="hapus_user('<?php echo $v['id_user'] ?>','<?php echo $v['nama'] ?>')">Hapus</a>
		                            	<?php } ?>
		                            </td>
		                          </tr>
                        	<?php } ?>
                        </tbody>
                       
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
    $('#user').DataTable();
} );


function hapus_user(id_user, nama_user)
	{
		Swal.fire({
			  title: 'Warning',
			  text: 'Hapus user '+nama_user+' .?',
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
							url     : baseUrl('/user/admin/user/hapus_user'),
							dataType: 'JSON',
							type    : 'POST',
							data    : { 
								id_user : id_user,
								
							},
							success : function(data)
							{
								if(data.status == true)
								{
									// Swal.fire(
								 //      'Dihapus!',
								 //      'Data user dihapus',
								 //      'success'
								 //    );
									// $('#modal_input_solusi_permasalahan').modal('hide');
								}
									window.location.href="<?php echo base_url('user/admin/user') ?>";
							},
							error : function(){
								
							}
						});
			

			  
			  }
			});	
	}

          </script>