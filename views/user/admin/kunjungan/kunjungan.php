
                    <div class="main-card mb-3 card">
                        <div class="card-body">
                            <table style="width: 100%;" id="example" class="table table-hover table-striped table-bordered">
                                <thead>
	                                <tr>
	                                    <th>No</th>
	                                    <th>Tanggal Kunjungan</th>
	                                    <th>Kunjungan Dari</th>
	                                    <th>Asal</th>
	                                    <th>Bagian yang dikunjungi</th>
	                                    <th>Maksud Kunjungan</th>
	                                    <th>Jumlah Personil</th>
	                                </tr>
                                </thead>
                                <tbody>
                               <?php foreach ($kunjungan as $k => $v) { ?>

	                                <tr>
	                                    <td><?php echo $k+1 ?></td>
	                                    <td><?php echo $v['tgl'].' '.$v['jam'] ?></td>
	                                    <td><?php echo @$dari[$v['dari']] ?></td>
	                                    <td>
	                                    <?php if ($v['dari']=='pemprov') { ?>
										<?php echo $v['nama_instansi']; ?>
										<?php }else{ ?>
										<?php echo $v['nama_provinsi'].'<br>'.$v['nama_kota'].'<br>'.$v['instansi']; ?>
										<?php } ?>
										</td>
	                                    <td><?php echo $v['bagian_dikunjungi'] =='Semua Bagian' ? 'Semua Bagian' : bagian($v['bagian_dikunjungi']); ?></td>
	                                    <td><?php echo $v['tujuan_kunjungan']; ?></td>
	                                    <td><a href="javascript:void(0)" onclick="personil('<?php echo $v['id_kunjungan'] ?>')" data-toggle="modal" data-target="#detail_kunjungan"><?php echo $v['personil'] ?></a></td>
	                                </tr>
                               <?php } ?>
                          		</tbody>
                                
                            </table>
                        </div>
                    </div>





<div class="modal fade" id="detail_kunjungan" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Detail Kunjungan</h5>
                            <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                </button>
            </div>
            <div class="modal-body">
                <div id="kunjungan"></div>
                <div id="personil_kunjungan"></div>
             
            </div>
            <div class="modal-footer">
                            <button class="btn btn-info btn-sm" type="button" data-bs-dismiss="modal" aria-label="Close">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
<script type="text/javascript">


  $(document).ready( function () {
    $('#example').DataTable();
} );
	function personil(id_kunjungan){
		$('#detail_kunjungan').modal('show');
		$('#personil_kunjungan').html(``);
		  $.ajax(
            {
              url     : baseUrl('user/admin/kunjungan/detail_kunjungan'),
              dataType: 'JSON',
              type    : 'POST',
              data    : { 
                id_kunjungan : id_kunjungan,
                
              },
              success : function(data)
              {
              	console.log(data.detail_kunjungan);
              	var dari = data.kunjungan.dari; 
              	if (dari=='pemprov') {
              		var asal = `  <tr>
                   <td>SKPD</td>
                   <td>:</td>
                   <td>` + data.kunjungan.nama_instansi + `</td>
                 </tr>`;
              	}else{
              		var asal = ` <tr>
                   <td>Asal</td>
                   <td>:</td>
                   <td>` + data.kunjungan.nama_provinsi + "<br>" + data.kunjungan.nama_kota + `</td>
                 </tr>
                 <tr>
                   <td>Instansi</td>
                   <td>:</td>
                   <td>` + data.kunjungan.instansi + `</td>
                 </tr>`;

              	}

              	$('#kunjungan').html(`
              		  <table class="table">
                 <tr>
                   <td>Waktu Kunjungan</td>
                   <td>:</td>
                   <td>` + data.kunjungan.tgl + "<br>" + data.kunjungan.jam + `</td>
                 </tr>
                 <tr>
                   <td>Kunjungan Dari</td>
                   <td>:</td>
                   <td>` + data.kunjungan.caption_dari + `</td>
                 </tr>
               `+asal+`
                
                 <tr>
                   <td>Bagian Yang Dikunjungi</td>
                   <td>:</td>
                   <td>` + data.kunjungan.bagian_dikunjungi + `</td>
                 </tr>
                 <tr>
                   <td>Tujuan Kunjungan</td>
                   <td>:</td>
                   <td>` + data.kunjungan.tujuan_kunjungan + `</td>
                 </tr>
               </table>
              		`);



		$('#personil_kunjungan').append(`
			 						<table class="table" style="font-size:12px">
                                        <thead style="background:aqua">
                                          <tr>
                                            <td>No</td>
                                            <td>Nama</td>
                                            <td>Jabatan</td>
                                            <td>No HP</td>
                                          </tr>
                                        </thead>
                                        <tbody id="cccc">
                                        </tbody>
                                    </table>
                                        `);
		$.each(data.detail_kunjungan, function(k,v){
		$('#cccc').append(`
			<tr>
                                            <td>` + (k+1) + `</td>
                                            <td>` + v.nama + `</td>
                                            <td>` + v.jabatan + `</td>
                                            <td>` + v.no_hp + `</td>
                                          </tr>


                                          `);

		});
	
              },
              error : function(){
              	console.log('e');
                
              }
            });
	}
</script>