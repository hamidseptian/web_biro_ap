<div class="container-fluid">
            <div class="row">
              
              <div class="col-xl-12 col-md-12 box-col-12">
                <div class="file-content">
                  <div class="card">
                    <div class="card-body">
                      <?php echo $this->session->flashdata('pesan') ?>
                      <form  method="post" action="<?php echo base_url() ?>user/admin/galeri/simpanedit_galeri" enctype="multipart/form-data">
                          <div class="row g-3">
                            <div class="col-6">
                              <div class="form-group mb-3">
                                <label class="form-label">Bagian </label>
                                <select class="form-control" name="bagian">
                                    <?php 
                                     if ($this->session->userdata('hak_akses')!='Bagian') {
                                      $bagian = bagian();
                                      foreach ($bagian as $k => $v) { ?>
                                          <option value="<?php echo $k ?>"><?php echo $v ?></option>
                                        <?php }
                                      }else{
                                      $bagian = bagian($this->session->userdata('bagian')); 
                                      ?>
                                      <option value="<?php echo $this->session->userdata('bagian') ?>"><?php echo $bagian ?></option>
                                      <?php }

                                   ?>
                                  </select>
                                 
                              </div>
                              <div class="form-group mb-3 ">
                                <label class="form-label">Nama Album</label>
                                <input class="form-control" type="hidden"  name="id_galeri" required value="<?php echo $galeri['id_galeri'] ?>">
                                <input class="form-control" type="text"  name="judul" required value="<?php echo $galeri['nama_album'] ?>">
                              </div>
                              <div class="form-group mb-3 ">
                                <label class="form-label">Keterangan</label>
                                <textarea class="form-control"  name="ket"><?php echo $galeri['keterangan'] ?></textarea>
                              </div>
                              <div class="form-group mb-3 ">
                                <label class="form-label">Tanggal </label>
                                <input class="form-control" type="date"  name="tgl" required value="<?php echo $galeri['tgl'] ?>">
                              </div>
                               <div class="form-group mb-3">
                                <label class="form-label">Cover</label>
                                  <input class="form-control" type="file" name="berkas">
                                 
                              </div>
                              <div class="form-group mb-3 ">
                                <label class="form-label">Publikasikan </label>
                                <select class="form-control" name="publish">
                                  <option <?php if($galeri['publish']=='Ya'){echo "selected";} ?>>Ya</option>
                                  <option <?php if($galeri['publish']=='Tidak'){echo "selected";} ?>>Tidak</option>
                                </select>
                              </div>
                            </div>
                            <div class="col-6">
                           
                            
                            </div>
                          </div>
                     
                          <button class="btn btn-primary btn-block" type="submit">Simpan</button>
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