<div class="container-fluid">
            <div class="row">
              
              <div class="col-xl-12 col-md-12 box-col-12">
                <div class="file-content">
                  <div class="card">
                    <div class="card-body">

                        <div class="email-app-sidebar">
                          <div class="media">
                            <div class="media-size-email"><img class="me-3 rounded-circle" src="../assets/images/user/user.png" alt=""></div>
                              <div class="media-body">
                                                <h6>Edit Password</h6>
                                                <h5><?php echo $user['nama'] ?></h5>
                                                <p><?php echo $user['jabatan'] ?></p>
                                              </div>
                          </div>










                          <hr>




                          
                        </div>
                      <?php echo $this->session->flashdata('pesan') ?>
                      <form  method="post" action="<?php echo base_url() ?>user/admin/dashboard/simpanedit_password">
                          <div class="row g-3">
                            <div class="col-6">
                        
                              <div class="form-group mb-3 ">
                                <label class="form-label">Username</label>
                                <input class="form-control" type="hidden" required name="id_user" value="<?php echo $user['id_user'] ?>">
                                <input class="form-control" type="text" required name="username" value="<?php echo $user['username'] ?>">
                              </div>
                               <div class="form-group mb-3">
                                <label class="form-label">Password Lama</label>
                                  <input class="form-control" type="password" required name="password_lama">
                                 
                              </div>
                               <div class="form-group mb-3">
                                <label class="form-label">Password Baru</label>
                                  <input class="form-control" type="password" required name="password_baru">
                                 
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
</script>