
<div class="container-fluid">
        <div class="container">
            <nav class="breadcrumb bg-transparent m-0 p-0">
                <a class="breadcrumb-item" href="#">Home</a>
                <a class="breadcrumb-item" href="#">Galeri</a>
            </nav>
        </div>
    </div>
    


    <div class="container-fluid py-3">
        <div class="container">
           
            <div class="row">
                <!-- <div class="col-md-5">
                    <div class="bg-light mb-3" style="padding: 30px;">
                        <h6 class="font-weight-bold">Get in touch</h6>
                        <p>Silahkan masukan username dan password</p>
                        <div class="d-flex align-items-center mb-3">
                            <i class="fa fa-2x fa-map-marker-alt text-primary mr-3"></i>
                            <div class="d-flex flex-column">
                                <h6 class="font-weight-bold">Our Office</h6>
                                <p class="m-0">123 Street, New York, USA</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <i class="fa fa-2x fa-envelope-open text-primary mr-3"></i>
                            <div class="d-flex flex-column">
                                <h6 class="font-weight-bold">Email Us</h6>
                                <p class="m-0">info@example.com</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="fas fa-2x fa-phone-alt text-primary mr-3"></i>
                            <div class="d-flex flex-column">
                                <h6 class="font-weight-bold">Call Us</h6>
                                <p class="m-0">+012 345 6789</p>
                            </div>
                        </div>
                    </div>
                </div> -->
                <?php 
                if (count($galeri)>0) {
                foreach ($galeri as $k => $v) { ?>
               <div class="col-lg-4">
                            <div class="position-relative mb-3">
                                <img class="img-fluid" style="width:100%; height: 200px" src="<?php echo base_url() ?>file/galeri/<?php echo $v['thumbnail'] ?>" style="object-fit: cover;">
                                <div class="overlay position-relative bg-light">
                                    <p class="m-0"><a href="<?php echo base_url('home/galeri/album/'.bap_crypt($v['id_galeri'])) ?>"><?php echo $v['nama_album'] ?></a></p>
                                    <div class="mb-2" style="font-size: 14px;">
                                        <!-- <a href="">Sekian Foto</a> -->
                                        <!-- <span class="px-1">/</span> -->
                                        <span><?php echo $v['tgl'] ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                      <?php } 
                  
                }else{ ?>
                         <div class="w-100 d-flex flex-column justify-content-center bg-light px-3 " style="height: 100px;">
                            <div class="alert alert-info">
                               Tidak ada data
                            </div>
                        </div>
                       <?php }?>
                 
            </div>
                <?php 
    echo $this->pagination->create_links();
    ?>
        </div>
    </div>



