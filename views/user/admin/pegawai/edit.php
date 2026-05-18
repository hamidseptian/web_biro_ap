<div class="container-fluid">
            <div class="row">
              
              <div class="col-xl-12 col-md-12 box-col-12">
                <div class="file-content">
                  <div class="card">
                    <div class="card-body">
                      <form  method="post" action="<?php echo base_url() ?>user/admin/pegawai/simpanedit_pegawai" enctype="multipart/form-data">
                          <div class="row g-3">
                            <div class="col-6">
                              
                              <div class="form-group mb-3 ">
                                <label class="form-label">NIP</label>
                                <input class="form-control" type="hidden" value="<?php echo $pegawai['id_pegawai'] ?>" name="id_pegawai">
                                <input class="form-control" type="text" required value="<?php echo $pegawai['nip'] ?>" name="nip">
                              
                              </div>
                              <div class="form-group mb-3 ">
                                <label class="form-label">Nama</label>
                                <input class="form-control" type="text" required value="<?php echo $pegawai['nama'] ?>" name="nama">
                                
                              </div>
                               <div class="form-group mb-3">
                                <label class="form-label">Jabatan</label>
                                  <input class="form-control" type="text" required value="<?php echo $pegawai['jabatan'] ?>" name="jabatan">
                                 
                              </div>
                                <div class="form-group mb-3">
                                <label class="form-label">Pangkat</label>
                                 <select class="form-control"  name="pangkat" id="pangkat">
                                   <?php 
                                   $pangkat = pangkat();
                                   foreach ($pangkat as $key => $value) { ?>
                                     <option value="<?php echo $key ?>" <?php if($key==$pegawai['pangkat']){echo "selected";} ?>><?php echo $value ?></option>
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
                                     <option value="<?php echo $key ?>" <?php if($key==$pegawai['bagian']){echo "selected";} ?>><?php echo $value ?></option>
                                  <?php  } ?>
                                 </select>
                               
                                 
                              </div>
                            <div class="form-group mb-3">
                                <label class="form-label">Urutan</label>
                                  <input class="form-control" type="text" maxlength="2"  required value="<?php echo $pegawai['urutan'] ?>" name="urutan">
                                 
                              </div>

                            <div class="form-group">
                                <label class="form-label">Foto</label>
                                  <input class="form-control" type="file" name="berkas">
                                 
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

<script type="text/javascript">
  // select2();
  // function select2()
  // {
  //   $('#pangkat').select2(
  //     {
  //       placeholder : "Pilih Pangkat",
  //       allowClear  : false,
  //       width     : 'style',
  //       theme     : 'bootstrap4'
  //     });
  // }

</script>