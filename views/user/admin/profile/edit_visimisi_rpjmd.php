<div class="container-fluid">
            <div class="row">
              
              <div class="col-xl-12 col-md-12 box-col-12">
                <div class="file-content">
                  <div class="card">
                    <div class="card-body">
                      <?php echo $this->session->flashdata('pesan') ?>
                      <form  method="post" action="<?php echo base_url() ?>user/admin/profile/simpanedit_visimisi_rpjmd" enctype="multipart/form-data">
                          <div class="row g-3">
                            <div class="col-12">
                              
                              <div class="form-group mb-3 ">
                                <label class="form-label">Isi <?php echo $judul ?></label>
                                <textarea id="editor1" name="konten" cols="30" rows="20">
                                  <?php echo $konten['isi_konten'] ?>
                                </textarea>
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