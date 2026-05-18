<div class="container-fluid">
            <div class="row">
              
              <div class="col-xl-12 col-md-12 box-col-12">
                <div class="file-content">
                  <div class="card">

                    <div class="card-body file-manager">
                    	<table class="table" id="berita">
                        <thead>
                          <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Judul Berita</th>
                            <th>Kategori</th>
                            <th>Bagian</th>
                            <th>Tgl Upload</th>
                            <th>Dibaca / Dipublikasikan</th>
                        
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


<?php if ($show=='semua') { ?>
	berita('<?php echo $show ?>');

<?php }else{ ?>
	berita('<?php echo $show_berita ?>');
<?php } ?>
	function berita(lihat)
	{
		$('#berita').DataTable(
		{
	        processing	: true,
	        serverSide	: true,
	        bDestroy	: true,
	        responsive	: true,
	        ajax		: {
				          	url 	: '<?php echo base_url() ?>/user/admin/berita/dt_berita/'+ lihat,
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



function hapus_berita(id_berita, nama_berita)
	{
		Swal.fire({
			  title: 'Warning',
			  html: 'Hapus berita<br> '+nama_berita+' .?',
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
							url     : baseUrl('/user/admin/berita/hapus_berita'),
							dataType: 'JSON',
							type    : 'POST',
							data    : { 
								id_berita : id_berita,
								
							},
							success : function(data)
							{
								if(data.status == true)
								{
									Swal.fire(
								      'Dihapus!',
								      'Data berita dihapus',
								      'success'
								    );
									// $('#modal_input_solusi_permasalahan').modal('hide');
								}
									$('#berita').DataTable().ajax.reload();
							},
							error : function(){
								
							}
						});
			

			  
			  }
			});	
	}
          </script>