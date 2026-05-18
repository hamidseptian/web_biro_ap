<div class="container-fluid py-3">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <!-- News Detail Start -->
                    <div class="position-relative mb-3">
                        <img class="img-fluid w-100" src="<?php echo base_url() ?>file/berita/<?php echo $berita['gambar_berita'] ?>" style="object-fit: cover;">
                        <div class="overlay position-relative bg-light">
                                <h3 class="mb-3"><?php echo $berita['judul_berita'] ?></h3>
                            <div class="mb-3" style="font-size:12px">
                                <?php 
                                        $pecah = explode('-', $berita['tgl_berita']);
                                        $tgl = $pecah[2].' '.nama_bulan($pecah[1]).' '.$pecah[0];
                                         ?>
                                        <span><?php echo $tgl ?></span>
                                        <span class="px-1">/</span>
                                        <span><?php echo $berita['kategori'] ?></span>
                                        <span class="px-1">/</span>
                                        <a href=""><?php echo bagian($berita['bagian']) ?></a>
                            </div>
                            <div>
                            <?php echo $berita['isi_berita'] ?>
                                
                            </div> 
                                        <span class="badge badge-secondary mt-2">Telah dibaca <?php echo $hit ?> Kali</span>
                        </div>
                    </div>
                    <!-- News Detail End -->

                    <!-- Comment List End -->

                    <!-- Comment Form Start -->
                  
                </div>

                <div class="col-lg-4 pt-3 pt-lg-0">
                    <!-- Social Follow End -->

                    <!-- Ads Start -->
                  

                    <!-- Popular News Start -->
                    <div class="pb-3">
                        <div class="bg-light py-2 px-4 mb-3">
                            <h3 class="m-0">Berita Lainnya</h3>
                        </div>
                        <?php foreach ($berita_lainnya as $k => $v) { ?>
                        <div class="d-flex mb-3">
                            <img src="<?php echo base_url() ?>file/berita/<?php echo $v['gambar_berita'] ?>" style="width: 100px; height: 100px; object-fit: cover;">
                            <div class="w-100 d-flex flex-column justify-content-center bg-light px-3" style="height: 100px;">
                                <div class="mb-1" style="font-size: 13px;">
                                    <?php 
                                        $pecah = explode('-', $v['tgl_berita']);
                                        $tgl = $pecah[2].' '.nama_bulan($pecah[1]).' '.$pecah[0];
                                         ?>
                                        <span><?php echo $tgl ?></span>
                                        <span class="px-1">/</span>
                                        <span><?php echo $v['kategori'] ?></span>
                                </div>
                                <a class="h6 m-0" href="<?php echo base_url() ?>home/home/baca_berita/<?php echo bap_crypt($v['id_berita']).'/'.$v['slug_berita'] ?>"><?php echo substr($v['judul_berita'], 0,100) ?></a>
                            </div>
                        </div>
                        <?php } ?>
                       
                    </div>
                    <!-- Popular News End -->

                    <!-- Tags Start -->
                    <!-- Tags End -->
                </div>
            </div>
        </div>
    </div>