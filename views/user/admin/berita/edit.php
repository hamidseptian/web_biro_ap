<div class="container-fluid">
            <div class="row">
              
              <div class="col-xl-12 col-md-12 box-col-12">
                <div class="file-content">
                  <div class="card">
                    <div class="card-body">
                      <?php echo $this->session->flashdata('pesan') ?>
                      <form  method="post" action="<?php echo base_url() ?>user/admin/berita/simpanedit_berita" enctype="multipart/form-data">
                          <div class="row g-3">
                            <div class="col-12">
                              
                               <div class="form-group mb-3">
                                <label class="form-label">Bagian</label>
                                  <select class="form-control" name="bagian">
                                    <?php 
                                     if ($this->session->userdata('hak_akses')=='Admin' || $this->session->userdata('hak_akses')=='Super Admin') {
                                      $bagian = bagian();
                                      foreach ($bagian as $k => $v) { ?>
                                          <option value="<?php echo $k ?>" <?php if($k==$berita['bagian']){echo "selected";} ?>><?php echo $v ?></option>
                                        <?php } ?>
                                        <option value="Umum" <?php if($berita['bagian']=='Umum'){echo "selected";} ?>>Umum</option>
                                      <?php }else{
                                        if ($this->session->userdata('hak_akses')=='Umum') { ?>
                                          <option value="Umum">Umum</option>
                                        <?php }else{ 
                                          $bagian = bagian($this->session->userdata('bagian')); ?>
                                          <option value="<?php echo $this->session->userdata('bagian') ?>"><?php echo $bagian ?></option>
                                      <?php
                                        }
                                       }
                                   ?>
                                  </select>

                               
                                 
                              </div>
                               <div class="form-group mb-3">
                                <label class="form-label">Kategori</label>
                                <select class="form-control" name="kategori">
                                    <?php foreach ($kategori as $k => $v) { ?>
                                      <option value="<?php echo $v['nama_kategori'] ?>" <?php if($v['nama_kategori']==$berita['kategori']){echo "selected";} ?>><?php echo $v['nama_kategori'] ?></option>
                                    <?php } ?>
                                  </select>
                                 
                              </div>
                              <div class="form-group mb-3 ">
                                <label class="form-label">Judul Berita</label>
                                <input class="form-control" type="text"  name="judul" required value="<?php echo $berita['judul_berita'] ?>">
                                <input class="form-control" type="hidden"  name="id" required value="<?php echo $berita['id_berita'] ?>">
                              
                              </div>
                              <div class="form-group mb-3 ">
                                <label class="form-label">Isi Berita</label>
                                <textarea id="editor1" name="isi" cols="30" rows="20">
                                  <?php echo $berita['isi_berita'] ?>
                                </textarea>
                              </div>
                              
                               <div class="form-group mb-3">
                                <label class="form-label">Tanggal Berita</label>
                                  <input class="form-control" type="date" required name="tgl" value="<?php echo $berita['tgl_berita'] ?>">
                                 
                              </div>
                               <div class="form-group mb-3">
                                <label class="form-label">File</label>
                                  <input class="form-control" type="file" name="berkas">
                                 
                              </div>
                               <div class="form-group mb-3">
                                <label class="form-label">Aktif</label>
                                  <select class="form-control" name="aktif">
                                    <?php if ($this->session->userdata('hak_akses')=='Bagian') { ?>
                                    <option  <?php if($berita['aktif']=='Menunggu Persetujuan'){echo "selected";} ?>>Menunggu Persetujuan</option>
                                    <?php }else{ ?>
                                   
                                    <option  <?php if($berita['aktif']=='Ya'){echo "selected";} ?>>Ya</option>
                                    <option  <?php if($berita['aktif']=='Tidak'){echo "selected";} ?>>Tidak</option>
                                  <?php } ?>
                                  </select>
                              </div>
                               <div class="form-group mb-3">
                                <label class="form-label">Tampilkan pada slide show (Headline)</label>
                                  <select class="form-control" name="carousel">
                                     <option  <?php if($berita['headline']=='Ya'){echo "selected";} ?>>Ya</option>
                                    <option  <?php if($berita['headline']=='Tidak'){echo "selected";} ?>>Tidak</option>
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

    <script src="<?php echo base_url() ?>assets/user_template/assets/js/editor/ckeditor/ckeditor.js"></script>
    <script src="<?php echo base_url() ?>assets/user_template/assets/js/editor/ckeditor/adapters/jquery.js"></script>
    <script src="<?php echo base_url() ?>assets/user_template/assets/js/editor/ckeditor/styles.js"></script>
    <script src="<?php echo base_url() ?>assets/user_template/assets/js/editor/ckeditor/ckeditor.custom.js"></script>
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