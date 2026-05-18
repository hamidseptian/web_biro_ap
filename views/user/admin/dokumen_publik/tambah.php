<div class="container-fluid">
            <div class="row">
              
              <div class="col-xl-12 col-md-12 box-col-12">
                <div class="file-content">
                  <div class="card">
                    <div class="card-body">
                      <?php echo $this->session->flashdata('pesan') ?>
                      <form  method="post" action="<?php echo base_url() ?>user/admin/dokumen_publik/simpan_dokumen_publik" enctype="multipart/form-data">
                          <div class="row g-3">
                            <div class="col-6">
                              
                                <div class="form-group mb-3">
                                  <label class="form-label">Group Dokumen</label>
                                    <select class="form-control" name="group">
                                      <option value="">Tidak ada group (Berdiri Sendiri)</option>
                                      <?php foreach ($group as $k => $v): ?>
                                      <option value="<?php echo $v['id_group'] ?>"><?php echo $v['nama_group'] ?></option>
                                      <?php endforeach ?>
                                    </select>
                                   
                                </div>
                              <div class="form-group mb-3 ">
                                <label class="form-label">Judul File</label>
                                <input class="form-control" type="text"  name="judul" required>
                              
                              </div>
                              <div class="form-group mb-3 ">
                                <label class="form-label">Keterangan File</label>
                                <textarea class="form-control"   name="ket" rows="5" required></textarea>
                              </div>
                               <div class="form-group mb-3">
                                <label class="form-label">File</label>
                                  <input class="form-control" type="file" required name="berkas">
                                 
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