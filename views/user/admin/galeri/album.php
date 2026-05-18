
<link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>assets/user_template/assets/css/vendors/photoswipe.css">



<link href="<?php echo base_url() ?>assets/lightbox2/dist/css/lightbox.css" rel="stylesheet" />

<script src="<?php echo base_url() ?>assets/lightbox2/src/js/lightbox.js"></script>













<div class="container-fluid">
            <div class="row">
              <div class="col-sm-12">
                <div class="card">
                	<?php echo $this->session->flashdata('pesan') ?>
                  <?php 	if (count($detail_galeri)>0) {  ?>
                  <div class="gallery my-gallery card-body row" itemscope="">
                    <?php foreach ($detail_galeri as $k => $v) { ?>
                      <figure class="col-xl-3 col-md-4 col-6" itemprop="associatedMedia" itemscope="" ><a href="<?php echo base_url() ?>file/galeri/<?php echo $v['foto'] ?>" data-lightbox="image-1" data-title="<?php echo $nama_album ?>"><img class="img-thumbnail" src="<?php echo base_url() ?>file/galeri/<?php echo $v['foto'] ?>" itemprop="thumbnail" alt="Image description" style="width:100%; height: 200px;object-fit: cover;"></a>
                      </figure>
                    <?php } ?>
                    
                  </div>
              <?php 	}else{ ?>
              	<div class="card-body">
              		<div class="alert alert-info">Belum ada foto pada album <?php echo $galeri['nama_album'] ?></div>
              	</div>
              <?php } ?>
                  <!-- Root element of PhotoSwipe. Must have class pswp.-->
                  
                </div>
              </div>
            </div>
          </div>

<form action="<?php echo base_url() ?>user/admin/galeri/upload_foto" method="post" enctype="multipart/form-data">
	
    <div class="modal fade" id="upload_foto" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Tambah Foto <br><small><?php echo $nama_album ?></small></h5>
            <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
          	<label>Pilih Foto</label>
          	 <input class="form-control" type="hidden"  name="id_galeri" value="<?php echo $galeri['id_galeri'] ?>">
             <input class="form-control" type="file" required name="berkas[]" multiple>
          </div>
          <div class="modal-footer">
            <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Close</button>
            <button class="btn btn-secondary" type="submit">Upload</button>
          </div>
        </div>
      </div>
    </div>
</form>


    <script src="<?php echo base_url() ?>assets/user_template/assets/js/photoswipe/photoswipe.min.js"></script>
    <script src="<?php echo base_url() ?>assets/user_template/assets/js/photoswipe/photoswipe-ui-default.min.js"></script>
    <script src="<?php echo base_url() ?>assets/user_template/assets/js/photoswipe/photoswipe.js"></script>
    <!-- Plugins JS Ends-->
    <!-- Theme js-->