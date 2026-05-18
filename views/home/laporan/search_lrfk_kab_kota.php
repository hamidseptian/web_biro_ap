
<div class="container-fluid">
        <div class="container">
            <nav class="breadcrumb bg-transparent m-0 p-0">
                <a class="breadcrumb-item" href="#">Home</a>
                <a class="breadcrumb-item" href="#">Laporan</a>
                <a class="breadcrumb-item" href="#">Laporan LRFK Provinsi</a>
            </nav>
        </div>
    </div>


    <div class="container-fluid py-3">
        <div class="container">
                            <div class="bg-light py-2 px-4 mb-3">
					          <div class="row">
                                  <div class="col-md-4">
					                    <div class="form-group">
					                    	<label>Tahun Anggaran</label>
					                    	<select class="form-control" id="tahun">
					                    		<?php for ($i=2023; $i >=2021 ; $i--) { ?>
					                    			<option><?php echo $i ?></option>
					                    		<?php } ?>
					                    	</select>
					                    </div>
					                </div>
					                <div class="col-md-4">
					                    <div class="form-group">
					                    	<label>Tahapan APBD</label>
					                    	<select class="form-control" id="tahap">
					                    		<?php foreach (tahapan_apbd() as $k =>$v) { ?>
					                    			<option value="<?php echo $k ?>"><?php echo $v ?></option>
					                    		<?php } ?>
					                    	</select>
					                    </div>
					                </div>
					               
					                <div class="col-md-4">
					                    <div class="form-group">
					                    	<label>Bulan</label>
					                    	<select class="form-control" id="bulan">
					                    		<?php foreach (pilihan_bulan() as $k =>$v) { ?>
					                    			<option value="<?php echo $k ?>"><?php echo $v ?></option>
					                    		<?php } ?>
					                    	</select>
					                    </div>
					                </div>
					             







                                <div class="col-md-12">
					                    <div class="form-group"> 
					                    	<button class="btn btn-info btn-block" onclick="show_laporan()">Cari</button>
					                    </div>
					                </div>


					                 <iframe id="tampil_pdf" style="display: none;" src="" width="100%" height="768px"></iframe>





                            </div>
                        </div>
                       
        </div>
    </div>


    <script type="text/javascript">
   
  function show_laporan() {
    var bulan = $('#bulan').val();
    var tahun = $('#tahun').val();
    var tahap = $('#tahap').val();
    var kategori = 'Akumulasi';
    



   if (tahun=='') {
      Swal.fire('Error','Harap Pilih Tahun Anggaran','error');
      return false;
    }
    else if (tahap=='') {
      Swal.fire('Error','Harap Pilih Tahapan APBD','error');
      return false;
    }
    else if (bulan=='') {
      Swal.fire('Error','Harap Pilih Bulan','error');
      return false;
    }
 
  
    else{
      $('#tampil_pdf').show();
      $('#tampil_pdf').attr('src', baseUrl('home/laporan/pdf_lrfk_kab_kota?bulan=') + bulan + '&tahun=' + tahun + '&tahap=' +tahap + '&kategori=' +kategori + '#view=FitH');
    }

  }
    </script>