
<link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>assets/user_template/assets/css/vendors/photoswipe.css">

<div class="container-fluid">
            <div class="row">
              <div class="col-sm-12">
                <div class="card">
                 
                  <div class="my-gallery card-body row gallery-with-description" itemscope="">
                  	<?php foreach ($galeri as $k => $v) { ?>
	                    <figure class="col-xl-3 col-sm-6" itemprop="associatedMedia" itemscope=""><a href="<?php echo base_url('user/admin/galeri/album/'.bap_crypt($v['id_galeri'])) ?>" itemprop="contentUrl" data-size="1600x950"><img src="<?php echo base_url() ?>file/galeri/<?php echo $v['thumbnail'] ?>" itemprop="thumbnail" alt="Image description">
	                        <div class="caption">
	                          <h4><?php echo $v['nama_album'] ?></h4>
	                          <p><?php echo $v['tgl'] ?><br><?php echo bagian($v['bagian']) ?></p>
	                        </div></a>
	                      <figcaption itemprop="caption description">
	                        <h4>Portfolio Title</h4>
	                        <p>is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy.</p>
	                      </figcaption>
	                    </figure>
	                <?php } ?>
                
                  </div>
                  
                </div>
              </div>
            </div>
          </div>

