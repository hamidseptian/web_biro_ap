<link href="<?php echo base_url() ?>assets/lightbox2/dist/css/lightbox.css" rel="stylesheet" />

<script src="<?php echo base_url() ?>assets/lightbox2/src/js/lightbox.js"></script>
<div class="container-fluid">
        <div class="container">
            <nav class="breadcrumb bg-transparent m-0 p-0">
                <a class="breadcrumb-item" href="#">Home</a>
                <a class="breadcrumb-item" href="#">Galeri</a>
                <a class="breadcrumb-item" href="#">Album</a>
            </nav>
        </div>
    </div>
    


    <div class="container-fluid py-3">
        <div class="container">
            <div class="bg-light py-2 px-4 mb-3">
                <h3 class="m-0"><?php echo $galeri['nama_album'] ?></h3>
                <p><?php echo bagian($galeri['bagian'])?> <br><small>Diupload Pada <?php echo $galeri['tgl'] ?></small></p>
            </div>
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
                <?php foreach ($detail_galeri as $k => $v) { ?>
               <div class="col-lg-4">
                            <div class="position-relative mb-3">
                                <a href="<?php echo base_url() ?>file/galeri/<?php echo $v['foto'] ?>" data-lightbox="image-1" data-title="<?php echo $galeri['nama_album'] ?>">
                                <img class="img-fluid" style="width:100%; height: 200px" src="<?php echo base_url() ?>file/galeri/<?php echo $v['foto'] ?>" style="object-fit: cover;">
                            </a>
                               
                            </div>
                        </div>
                      <?php } ?>
            </div>
        </div>
    </div>




<!-- <script type="text/javascript" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script> -->
          <script type="text/javascript">
            
$(document).ready( function () {
    $('#data_sipedal').DataTable();
} );
</script>