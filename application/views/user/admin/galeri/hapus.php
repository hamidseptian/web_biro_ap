
<link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>assets/user_template/assets/css/vendors/photoswipe.css">



<link href="<?php echo base_url() ?>assets/lightbox2/dist/css/lightbox.css" rel="stylesheet" />

<script src="<?php echo base_url() ?>assets/lightbox2/src/js/lightbox.js"></script>













<div class="container-fluid">
            <div class="row">
              <div class="col-sm-12">
                <div class="card">
                  <div class="card-header">
                    Pilih foto yang akan dihapus
                  </div>
                    <form action="<?php echo base_url() ?>user/admin/galeri/hapus_foto_terpilih/<?php echo $id_galeri ?>" method="post">
                  <div class="card-body row" itemscope="">
                      
                    <?php foreach ($detail_galeri as $k => $v) { ?>
                      <div class="col-md-3" style="margin-bottom:10px">
                        <a href="<?php echo base_url() ?>file/galeri/<?php echo $v['foto'] ?>" data-lightbox="image-1" data-title="<?php echo $judul ?>">
                        <img class="img-thumbnail" src="<?php echo base_url() ?>file/galeri/<?php echo $v['foto'] ?>"  alt="Image description"  style="width:100%; height: 200px;object-fit: cover;">
                        </a> <br>  
                        <input type="checkbox"  class="checkbox" name="id_gambar[]" value="<?php echo  $v['id_detail_galeri'] ?>" />
                      </div>
                    <?php } ?>
                    <button class="btn btn-info btn-block">Hapus gambar terpilih</button>
                  </div>
                    </form>
                  <!-- Root element of PhotoSwipe. Must have class pswp.-->
                
                </div>
              </div>
            </div>
          </div>