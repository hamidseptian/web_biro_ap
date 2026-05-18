
<div class="container-fluid">
        <div class="container">
            <nav class="breadcrumb bg-transparent m-0 p-0">
                <a class="breadcrumb-item" href="#">Home</a>
                <a class="breadcrumb-item" href="#">Berita</a>
                <a class="breadcrumb-item" href="#"><?php echo $nama_bagian ?></a>
            </nav>
        </div>
    </div>

    <div class="container-fluid py-3">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="row mb-3">
                       
                        <div class="col-lg-12">
                           <?php 	
                           if (count($berita)>0) {
                           foreach ($berita as $k => $v) {  ?>
                            <div class="d-flex mb-3">
                                <img src="<?php echo base_url() ?>file/berita/<?php echo $v['gambar_berita'] ?>" style="width: 120px; height: 150px; object-fit: cover;">
                                <div class="w-100 d-flex flex-column justify-content-center bg-light px-3" style="height: 150px;">
                                    <a class="h6 m-0" href="<?php echo base_url() ?>home/home/baca_berita/<?php echo bap_crypt($v['id_berita']).'/'.$v['slug_berita'] ?>"><?php echo strlen($v['judul_berita']) > 200 ?  substr($v['judul_berita'], 0,200).'...' : $v['judul_berita'];?></a>
                                    <div class="mb-1" style="font-size: 13px;">
                                    	<?php 
                                    	$pecah = explode('-', $v['tgl_berita']);
                                    	$tgl = $pecah[2].' '.nama_bulan($pecah[1]).' '.$pecah[0];
                                    	 ?>
                                        <span><?php echo $tgl ?></span>
                                        <span class="px-1">/</span>
                                        <span><?php echo $v['kategori'] ?></span>
                                        <span class="px-1">/</span>
                                        <a href=""><?php echo bagian($v['bagian']) ?></a>
                                        <br>	
                                        <?php echo 	substr($v['isi_berita'], 0,200) ?>..... <br>	
                                        <a href="<?php echo base_url() ?>home/home/baca_berita/<?php echo bap_crypt($v['id_berita']).'/'.$v['slug_berita'] ?>">Selengkapnya</a>
                                    </div>
                                </div>
                            </div>
                           <?php 	} 
                }else{ ?>
                         <div class="w-100 d-flex flex-column justify-content-center bg-light px-3 " style="height: 100px;">
                            <div class="alert alert-info">
                               Tidak ada data
                            </div>
                        </div>
                       <?php }?>
                        </div>
                        
                    </div>
                    
                <?php 
    echo $this->pagination->create_links();
    ?>
                  
                </div>
                
              
            </div>
        </div>
    </div>
   