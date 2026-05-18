<div class="container-fluid">
            <div class="row">
              
              <div class="col-xl-12 col-md-12 box-col-12">
                <div class="file-content">
                  <div class="card">
                    <div class="card-body">
                      <form  method="post" action="<?php echo base_url() ?>user/admin/pegawai/simpan_pegawai" enctype="multipart/form-data">
                          <div class="row g-3">
                            <div class="col-6">
                              
                              <div class="form-group mb-3 ">
                                <label class="form-label">NIP</label>
                                <input class="form-control" type="text" required name="nip">
                              
                              </div>
                              <div class="form-group mb-3 ">
                                <label class="form-label">Nama</label>
                                <input class="form-control" type="text" required name="nama">
                              </div>
                               <div class="form-group mb-3">
                                <label class="form-label">Jabatan</label>
                                  <input class="form-control" type="text" required name="jabatan">
                                 
                              </div>
                               <div class="form-group mb-3">
                                <label class="form-label">Pangkat</label>
                                 <select class="form-control"  name="pangkat" id="pangkat">
                                  <option></option>
                                   <?php 
                                   $pangkat = pangkat();
                                   foreach ($pangkat as $key => $value) { ?>
                                     <option value="<?php echo $key ?>"><?php echo $value.' - '.$key ?></option>
                                  <?php  } ?>
                                 </select>
                               
                                 
                              </div>
                            </div>
                            <div class="col-6">
                           
                             
                              <div class="form-group mb-3">
                                <label class="form-label">Bagian</label>
                                 <select class="form-control"  name="bagian" id="bagian">
                                  <option value="">--Pilih Bagian--</option>
                                   <?php 
                                   $pangkat = bagian();
                                   foreach ($pangkat as $key => $value) { ?>
                                     <option value="<?php echo $key ?>"><?php echo $value ?></option>
                                  <?php  } ?>
                                 </select>
                               
                                 
                              </div>
                            <div class="form-group mb-3">
                                <label class="form-label">Urutan</label>
                                  <input class="form-control" type="text" maxlength="2"  required name="urutan">
                                 
                              </div>
                            <div class="form-group">
                                <label class="form-label">Foto</label>
                                  <input class="form-control" type="file"  required name="berkas">
                                 
                              </div>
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
      placeholder : "Pilih Pangkat",
      allowClear  : false,
      width     : 'style',
      // theme     : 'bootstrap4'
    });
</script>