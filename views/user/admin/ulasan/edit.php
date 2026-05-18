<div class="container-fluid">
            <div class="row">
              
              <div class="col-xl-12 col-md-12 box-col-12">
                <div class="file-content">
                  <div class="card">
                    <div class="card-body">
                      <?php echo $this->session->flashdata('pesan') ?>
                      <form  method="post" action="<?php echo base_url() ?>user/admin/user/simpanedit_user">
                          <div class="row g-3">
                            <div class="col-6">
                              
                              <div class="form-group mb-3 ">
                                <label class="form-label">Pegawai</label>
                                <select class="form-control"  name="id_pegawai" id="id_pegawai">
                                  <option></option>
                                   <?php 
                                   $pangkat = pangkat();
                                   foreach ($pegawai as $k => $v) { ?>
                                     <option value="<?php echo $v['id_pegawai'] ?>" <?php if($v['id_pegawai']==$user['id_pegawai']){echo "selected";} ?>><?php echo $v['nama'] ?></option>
                                  <?php  } ?>
                                 </select>
                              
                              </div>
                              <div class="form-group mb-3 ">
                                <label class="form-label">Hak Akses</label>
                                <select class="form-control"  name="id_akses" id="id_akses">
                                  <option></option>
                                   <?php 
                                   $pangkat = pangkat();
                                   foreach ($hak_akses as $k => $v) { ?>
                                     <option value="<?php echo $v['hak_akses'] ?>" <?php if($v['hak_akses']==$user['hak_akses']){echo "selected";} ?>><?php echo $v['hak_akses'] ?></option>
                                  <?php  } ?>
                                 </select>
                              
                              </div>
                              <div class="form-group mb-3 ">
                                <label class="form-label">Username</label>
                                <input class="form-control" type="hidden" required name="id_user" value="<?php echo $user['id_user'] ?>">
                                <input class="form-control" type="text" required name="username" value="<?php echo $user['username'] ?>">
                              </div>
                               <div class="form-group mb-3">
                                <label class="form-label">Password</label>
                                  <input class="form-control" type="password" required name="password" value="<?php echo $user['username'] ?>">
                                 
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
  $('#id_pegawai').select2(
    {
      placeholder : "Pilih Pegawai",
      allowClear  : false,
      width     : 'style',
      // theme     : 'bootstrap4'
    });

    $('#id_akses').select2(
    {
      placeholder : "Pilih akses",
      allowClear  : false,
      width     : 'style',
      // theme     : 'bootstrap4'
    });
</script>