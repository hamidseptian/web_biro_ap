<div class="container-fluid">
            <div class="row">
              
              <div class="col-xl-12 col-md-12 box-col-12">
                <div class="file-content">
                  <div class="card">
                    <div class="card-body">
                      <?php echo $this->session->flashdata('pesan') ?>
                      <form  method="post" action="<?php echo base_url() ?>user/admin/dokumen_publik/simpanedit_dokumen_publik" enctype="multipart/form-data">
                          <div class="row g-3">
                            <div class="col-6">
                              
                              <div class="form-group mb-3 ">
                                <label class="form-label">Judul File</label>
                                <input class="form-control" type="hidden"  name="id_dokumen_publik" required value="<?php echo $dokumen_publik['id_dokumen_publik'] ?>">
                                <input class="form-control" type="text"  name="judul" required value="<?php echo $dokumen_publik['judul_file'] ?>">
                              
                              </div>
                              <div class="form-group mb-3 ">
                                <label class="form-label">Keterangan File</label>
                                <textarea class="form-control"   name="ket" rows="5" required><?php echo $dokumen_publik['keterangan_file'] ?></textarea>
                              </div>
                               <div class="form-group mb-3">
                                <label class="form-label">File</label>
                                  <input class="form-control" type="file" name="berkas">
                                 
                              </div>
                                 <div class="form-group mb-3">
                                  <label class="form-label">Publikasikan</label>
                                    <select class="form-control" name="publikasikan">
                                      <option <?php if($dokumen_publik['publikasikan']=='Ya'){echo "selected" ; } ?>>Ya</option>
                                      <option <?php if($dokumen_publik['publikasikan']=='Tidak'){echo "selected" ; } ?>>Tidak</option>
                                    </select>
                                   
                                </div>
                            </div>
                            <div class="col-6">
                           
                            
                            </div>
                          </div>
                     
                          <button class="btn btn-primary btn-block" type="submit">Simpan</button>
                          <a href="<?php echo base_url() ?>/user/admin/dokumen_publik/" class="btn btn-primary btn-block" type="submit">Kembali</a>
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