<div class="container-fluid">
            <div class="row">
              
              <div class="col-xl-12 col-md-12 box-col-12">
                <div class="file-content">
                  <div class="card">
                    <div class="card-body">
                      <?php echo $this->session->flashdata('pesan') ?>
                      <form  method="post" action="<?php echo base_url() ?>user/admin/dokumen_publik/simpanedit_dokumen_publik" enctype="multipart/form-data">
                          <div class="row g-3">
                            <img src="<?php echo base_url() ?>file/berita/<?php echo $berita['gambar_berita'] ?>" width="100px">
                            <div class="-col-lg-12">
                              <?php if ($berita['headline']=='Ya') { ?>
                                <span class="badge badge-dark text-light">Headline</span>
                              <?php } ?>
                                <span class="badge badge-info text-light">Diupload Pada : <?php echo $berita['tgl_berita'] ?></span>
                                <span class="badge badge-primary text-light"><?php echo $berita['kategori'] ?></span>
                                <span class="badge badge-danger text-light"><?php echo $berita['bagian'] == 'Umum' ? 'Umum' :  bagian($berita['bagian']) ?></span>
                                <span class="badge badge-success text-light">Telah Dibaca : <?php echo $berita['hit'] ?> Kali</span>
                             <hr>
                            </div>
                            <?php echo $berita['isi_berita'] ?> <br>
                          </div>
                       
                        </form>
                        <?php if ($hak_akses!='Bagian' && $berita['aktif']=='Menunggu Persetujuan') { ?>
                            <a href="<?php echo base_url() ?>user/admin/berita/validasi_berita/<?php echo bap_crypt($berita['id_berita']) ?>/Ya" class="btn btn-success btn-xs">Publikasikan</a>
                            <a href="<?php echo base_url() ?>user/admin/berita/validasi_berita/<?php echo bap_crypt($berita['id_berita']) ?>/Tidak" class="btn btn-danger btn-xs">Tolak Publikasi</a>
                        <?php }else{ ?>

                        <?php } ?>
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