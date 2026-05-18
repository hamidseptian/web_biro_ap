
    <link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>assets/home_template/css/datatables.css">
<div class="container-fluid">
        <div class="container">
            <nav class="breadcrumb bg-transparent m-0 p-0">
                <a class="breadcrumb-item" href="#">Home</a>
                <a class="breadcrumb-item" href="#">PPID</a>
            </nav>
        </div>
    </div>
    


    <div class="container-fluid py-3">
        <div class="container">
            <div class="bg-light py-2 px-4 mb-3">
               <div style="float:left">
                  <h3 class="m-0">PPID</h3>
                  <?php echo $jenis ?>
               </div>
               <div style="display:none">
                   <div class="bg-light py-2 px-4 mb-3">
                     <div class="nav-item dropdown">
                              <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">Kategori PPID</a>
                              <div class="dropdown-menu rounded-0 m-0">
                                 <?php foreach ($kategori as $k => $v) { ?>
                           <a href="<?php echo base_url() ?>home/ppid/?kategori=<?php echo $v->id_category.'&index='.$k ?>"class="dropdown-item"><?php echo $v->nama_kategori ?></a>
                          <?php } ?>


                                
                              </div>
                          </div>
                    </div>
               </div>
               <div class="clearfix"></div>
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
                <div class="col-md-12">
                    <div class="contact-form bg-light mb-3" style="padding: 15px;">
                    <?php echo $this->session->flashdata('pesan') ?>
                    <?php if (count($ppid)==0) { ?>
                        <div class="alert alert-info">Data dan informasi yang dikeluarkan oleh Biro Administrasi Pembangunan sudah terhimpun dalam aplikasi PPID Provinsi Sumatera Barat yang dapat diakses pada <a href="http://ppid.sumbarprov.go.id" target="_blank">ppid.sumbarprov.go.id</a></div>
                    <?php }
                    else{ ?>
                           <table class="table" id="data_sipedal">
                               <thead>
                                   <tr>
                                       <td>No</td>
                                       <td>Nama File</td>
                                       <td>Option</td>
                                   </tr>
                               </thead>
                               <tbody>
                                   <?php foreach ($ppid as $k => $v): ?>
                                       <tr>
                                           <td><?php echo $k+1 ?></td>
                                           <td><?php echo $v->title_content; ?></td>
                                           <td>
                                             <a href="<?php echo $v->downloads ?>" target="_blank" class="btn btn-info btn-sm" >Lihat File</a>
                                           </td>
                                          
                                       </tr>
                                   <?php endforeach ?>
                               </tbody>
                           </table>
                   <?php } ?>
                      
                    </div>

                </div>
              
            </div>
        </div>
    </div>




<script type="text/javascript" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
          <script type="text/javascript">
            
$(document).ready( function () {
    $('#data_sipedal').DataTable();
} );
</script>