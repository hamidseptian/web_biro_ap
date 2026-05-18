
<div class="container-fluid">
        <div class="container">
            <nav class="breadcrumb bg-transparent m-0 p-0">
                <a class="breadcrumb-item" href="#">Home</a>
                <a class="breadcrumb-item" href="#">Dokumen Publik</a>
            </nav>
        </div>
    </div>

    <div class="container-fluid py-3">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="row mb-3">
                       
                        <div class="col-lg-12">

                            <div class="d-flex mb-3">
                                <div class="w-100 d-flex flex-column justify-content-center bg-light px-3" style="height: 100px;">
                                <a class="h6 m-0" href="<?php echo base_url() ?>home/home/download_dokumen_publik/">Laporan Kinerja 2024</a>
                                    <div class="mb-1" style="font-size: 13px;">
                                    	
                                        <span>Laporan Kinerja 2024</span>
                                        <br>	
                                        <a href="<?php echo base_url() ?>assets/ppid/laporan_kinerja_2024.pdf">Download</a>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="w-100 d-flex flex-column justify-content-center bg-light px-3" style="height: 100px;">
                                <a class="h6 m-0" href="<?php echo base_url() ?>home/home/download_dokumen_publik/">Laporan Keuangan 2024 </a>
                                    <div class="mb-1" style="font-size: 13px;">
                                    	
                                        <span>Laporan Keuangan 2024 (telah di audit)</span>
                                        <br>	
                                        <!-- <a href="<?php echo base_url() ?>assets/ppid/renja_2024.pdf">Download</a> -->
                                    </div>
                                </div>
                            </div>

                           <?php 
                           if (count($dokumen_publik) > 0 ) {
                             
                           	foreach ($dokumen_publik as $k => $v) {  ?>
                            <div class="d-flex mb-3">
                                <div class="w-100 d-flex flex-column justify-content-center bg-light px-3" style="height: 100px;">
                                <a class="h6 m-0" href="<?php echo base_url() ?>home/home/download_dokumen_publik/<?php echo bap_crypt($v['id_dokumen_publik']) ?>"><?php echo $v['judul_file'] ?></a>
                                    <div class="mb-1" style="font-size: 13px;">
                                    	
                                        <span><?php echo $v['keterangan_file'] ?></span>
                                        <br>	
                                        <a href="<?php echo base_url() ?>home/home/download_dokumen_publik/<?php echo bap_crypt($v['id_dokumen_publik']) ?>">Download</a>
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
   