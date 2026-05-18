


<div class="container-fluid">
        <div class="container">
            <nav class="breadcrumb bg-transparent m-0 p-0">
                <a class="breadcrumb-item" href="#">Home</a>
                <a class="breadcrumb-item" href="#">PPID</a>
                <a class="breadcrumb-item" href="#">Media Sosial</a>
            </nav>
        </div>
    </div>
    <div class="container-fluid py-3">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- News Detail Start -->
                    <div class="position-relative mb-3">
                        <div class="overlay position-relative bg-light">
                             <h2>Media Sosial</h2>
<form action="<?php echo base_url() ?>home/home/simpan_ulasan" method="post">
                         	
                          <div class="modal-header">
                          	Survei Kepuasan
                          </div>
                          <div class="modal-body">
                          	<div class="form-group mb-3">
                          		<label style="color:blue">Nama</label> <br>
                          		<input type="text" class="form-control" name="nama" required>
                          	</div>
                          	<div class="form-group mb-3">
                          		<label style="color:blue">Email</label> <br>
                          		<input type="email" class="form-control" name="email" required>
                          	</div>
                          	<div class="form-group mb-3">
                          		<label style="color:blue">Jenis Kelamin</label> <br>
                          		<select class="form-control" name="jk">
                          			<option>Laki-laki</option>
                          			<option>Perempuan</option>
                          		</select>
                          	</div>
                          	<div class="form-group mb-3">
                          		<label style="color:blue">Pendidikan</label> <br>
                          		<select class="form-control" name="pendidikan">
                          			<?php $pendidikan = ['SD','SMP','SMA','Diploma','S1','S2','S3'];
                          			foreach ($pendidikan as $v) { ?>
	                          			<option><?php echo $v ?></option>
                          			 <?php } ?>
                          		</select>
                          	</div>
                          	<div class="form-group mb-3">
                          		<label style="color:blue">Apakah Anda Puas dengan Informasi Yang disajikan Website</label> <br>
                          		<input type="radio" name="survei" value="Sangat Puas" required>  <span  style="margin-right:20px;">Sangat Puas</span>
		                         <input type="radio" name="survei" value="Puas" required>  <span  style="margin-right:20px;">Puas</span>
		                         <input type="radio" name="survei" value="Kurang Puas" required>  <span  style="margin-right:20px;">Kurang Puas</span>
                             <input type="radio" name="survei" value="Tidak Puas" required>  <span  style="margin-right:20px;">Tidak Puas</span>
                          	</div>
                          	<hr>
                          	<div class="form-group mb-3">
                          		<label style="color:blue">Berikan Masukan terkait website kami</label> <br>
                          				<input type="radio" name="masukan" value="Kritik">  <span  style="margin-right:20px;">Kritik</span>
		                          		<input type="radio" name="masukan" value="Saran">  <span  style="margin-right:20px;">Saran</span>
		                          		<textarea class="form-control" placeholder="input masukan anda " name="isi_masukan" style="margin-top:10px;" rows="4"></textarea>
                          		
                          	</div>
                          </div>
                          <div class="modal-footer">
                            <button class="btn btn-primary btn-sm" type="button" data-bs-dismiss="modal">Close</button>
                            <button class="btn btn-secondary btn-sm" type="submit">Simpan</button>
                          </div>
                         </form>

                                
                            
                        </div>
                    </div>
                    <!-- News Detail End -->

                    <!-- Comment List End -->

                    <!-- Comment Form Start -->
                  
                </div>
                <div class="clearfix"></div>

            </div>
        </div>
    </div>