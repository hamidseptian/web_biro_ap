<div class="container-fluid">
            <div class="row">
              
              <div class="col-xl-12 col-md-12 box-col-12">
                <div class="file-content">
                  <div class="card">
                    <div class="card-body">
                      <?php echo $this->session->flashdata('pesan') ?>
                      <form  method="post" action="<?php echo base_url() ?>user/admin/laporan_kegiatan/simpanedit_laporan_kegiatan" enctype="multipart/form-data">
                          <div class="row g-3">
                            <div class="col-6">
                              
                             <div class="form-group mb-3">
                                <label class="form-label">Bagian </label>
                                <select class="form-control" name="bagian">
                                    <?php 
                                     if ($this->session->userdata('hak_akses')!='Bagian') {
                                      $bagian = bagian();
                                      foreach ($bagian as $k => $v) { 
                                        if ($k!='Kabiro') { ?>
                                        
                                          <option value="<?php echo $k ?>"  <?php if($k==$laporan_kegiatan['bagian']){echo "selected";} ?>><?php echo $v ?></option>
                                        <?php
                                          }
                                        }
                                      }else{
                                      $bagian = bagian($this->session->userdata('bagian')); 
                                      ?>
                                      <option value="<?php echo $this->session->userdata('bagian') ?>"><?php echo $bagian ?></option>
                                      <?php }

                                   ?>
                                  </select>
                                 
                              </div>
                                 <div class="form-group mb-3">
                                <label>Tahun Anggaran</label>
                                <select class="form-control" name="tahun">
                                  <?php for ($i=date('Y'); $i >=2021 ; $i--) { ?>
                                    <option  <?php if($i==$laporan_kegiatan['tahun']){echo "selected";} ?>><?php echo $i ?></option>
                                  <?php } ?>
                                </select>
                              </div>
                              <div class="form-group mb-3 ">
                                <label class="form-label">Judul File</label>
                                <input class="form-control" type="text"  name="judul" required value="<?php echo $laporan_kegiatan['judul_file'] ?>">
                                <input class="form-control" type="hidden"  name="id_laporan_kegiatan" required value="<?php echo $laporan_kegiatan['id_laporan_kegiatan'] ?>">
                              </div>
                            
                               <div class="form-group mb-3">
                                <label class="form-label">File</label>
                                  <input class="form-control" type="file" name="berkas">
                                 
                              </div>
                                <div class="form-group mb-3">
                                  <label class="form-label">Publikasikan</label>
                                    <select class="form-control" name="publikasikan">
                                      <option>Ya</option>
                                      <option>Tidak</option>
                                    </select>
                                   
                                </div>
                            </div>
                            <div class="col-6">
                           
                            
                            </div>
                          </div>
                     
                          <button class="btn btn-primary btn-block" type="submit">Simpan</button>
                          <!-- <a href="<?php echo base_url() ?>/user/admin/laporan_kegiatan/" class="btn btn-primary btn-block" type="submit">Kembali</a> -->
                        </form>
                      </div>
                </div>
                </div>
              </div>
            </div>
          </div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.10/js/select2.min.js"></script>
<script type="text/javascript">
  $('#pangkat').select2(
    {
      placeholder : "Pilih Tahun Anggaran",
      allowClear  : false,
      width     : 'style',
      // theme     : 'bootstrap4'
    });
</script>