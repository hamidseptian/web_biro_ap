<?php 
$dari = ['pemprov'=>'Pemerintah Provinsi Sumatera Barat', 'lainnya'=>'Lembaga Lainnya'];
?>





<div class="container-fluid">
        <div class="container">
            <nav class="breadcrumb bg-transparent m-0 p-0">
                <a class="breadcrumb-item" href="#">Home</a>
                <a class="breadcrumb-item" href="#">Kunjungan Tamu</a>
            </nav>
        </div>
    </div>
    <div class="container-fluid py-3">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    




                              <form action="<?php echo base_url('home/home/simpan_tamu') ?>" method="post">
                             
                                    
                                    <h5 style="text-align: center;">Kunjungan anda disimpan</h5>
                                     <div class="form-group">
                                       <table class="table">
                                         <tr>
                                           <td>Waktu Kunjungan</td>
                                           <td>:</td>
                                           <td><?php echo $kunjungan['tgl'].'<br>'.$kunjungan['jam'] ?></td>
                                         </tr>
                                         <tr>
                                           <td>Kunjungan Dari</td>
                                           <td>:</td>
                                           <td><?php echo $dari[$kunjungan['dari']]; ?></td>
                                         </tr>
                                         <?php if ($kunjungan['dari']=='pemprov') { ?>
                                         <tr>
                                           <td>SKPD</td>
                                           <td>:</td>
                                           <td><?php echo $kunjungan['nama_instansi']; ?></td>
                                         </tr>
                                       <?php }else{ ?>
                                         <tr>
                                           <td>Asal</td>
                                           <td>:</td>
                                           <td><?php echo $kunjungan['nama_provinsi'].'<br>'.$kunjungan['nama_kota']; ?></td>
                                         </tr>
                                         <tr>
                                           <td>Instansi</td>
                                           <td>:</td>
                                           <td><?php echo $kunjungan['instansi']; ?></td>
                                         </tr>
                                       <?php } ?>
                                         <tr>
                                           <td>Bagian Yang Dikunjungi</td>
                                           <td>:</td>
                                           <td><?php echo $kunjungan['bagian_dikunjungi']=='Semua Bagian' ? "Semua Bagian" : bagian($kunjungan['bagian_dikunjungi']); ?></td>
                                         </tr>
                                         <tr>
                                           <td>Tujuan Kunjungan</td>
                                           <td>:</td>
                                           <td><?php echo $kunjungan['tujuan_kunjungan']; ?></td>
                                         </tr>
                                       </table>
                                    </div>
                                    <hr>

                                    <div class="form-group" >
                                     Identitas Pengunjung
                                    <br>
                                      <div style="overflow-x:scroll; margin-top:10px">
                                        
                                      <table class="table" style="font-size:12px">
                                        <thead>
                                          <tr>
                                            <td>No</td>
                                            <td>Nama</td>
                                            <td>Jabatan</td>
                                            <td>No HP</td>
                                          </tr>
                                        </thead>
                                        <tbody id="form_tamu">
                                          <?php foreach ($detail_kunjungan as $k => $v) { ?>
                                          <tr>
                                            <td><?php echo $k+1 ?></td>
                                            <td><?php echo $v['nama'] ?></td>
                                            <td><?php echo $v['jabatan'] ?></td>
                                            <td><?php echo $v['no_hp'] ?></td>
                                          </tr>
                                        <?php } ?>
                                        </tbody>

                                      </table>
                                      </div>
                                    </div>
                                 
                                 
                                <div class="modal-footer d-block text-center">
                                  <a href="<?php echo base_url() ?>">Kembali</a>
                                </div>
                                </form>



                  
                </div>
                <div class="clearfix"></div>

            </div>
        </div>
    </div>

