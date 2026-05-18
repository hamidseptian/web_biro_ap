<div class="container-fluid">
            <div class="row">
              
              <div class="col-xl-12 col-md-12 box-col-12">
                <div class="file-content">
                  <div class="card">
                    <div class="card-body">
                      <?php echo $this->session->flashdata('pesan') ?>
                      <form  method="post" action="<?php echo base_url() ?>user/admin/dokumen_publik/simpanedit_dokumen_publik" enctype="multipart/form-data">
                          <div class="row g-3">
                            
                            <?php echo $konten['isi_konten'] ?> <br>
                          </div>
                       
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