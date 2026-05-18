<div class="container-fluid">
            <div class="row">
              
              <div class="col-xl-12 col-md-12 box-col-12">
                <div class="file-content">
                  <div class="card">
                    <div class="card-body">
                      <form  method="post" action="<?php echo base_url() ?>user/admin/file/simpanedit_file">
                          <div class="row g-3">
                            <div class="col-6">
                              
                              <div class="form-group mb-3 ">
                                <label class="form-label">Nama Kegiatan</label>
                                <input class="form-control" type="hidden" required name="id_file" value="<?php echo $file['id_file'] ?>">
                                <input class="form-control" type="text" required name="nama" value="<?php echo $file['nama_kegiatan'] ?>">
                              </div>
                              <div class="form-group mb-3 ">
                                <label class="form-label">OPD Pelaksana</label>
                                <select class="form-control" name="opd" id="opd">
                                  <?php foreach ($skpd as $k => $v) { ?>
                                    <option <?php if($v['nama_instansi']==$file['instansi_pelaksana']){echo "selected";} ?>><?php echo $v['nama_instansi'] ?></option>
                                  <?php } ?>
                                </select>
                              
                              </div>
                               <div class="form-group mb-3">
                                <label class="form-label">Jadwal Pelaksanaan</label>
                                 <div class="row">
                                   <div class="col-6">
                                     <input type="date" name="tgl" class="form-control"  value="<?php echo $file['tgl_pelaksanaan'] ?>">
                                   </div>
                                   <div class="col-6">
                                     
                                     <input type="time" name="jam" class="form-control"  value="<?php echo $file['waktu_pelaksanaan'] ?>">
                                   </div>
                                 </div>
                                 
                              </div>
                                <div class="form-group mb-3">
                                <label class="form-label">Lokasi Pelaksanaan</label>
                                  <input class="form-control" type="text"  required name="lokasi"  value="<?php echo $file['dilaksanakan_di'] ?>">
                                 
                              </div>
                            </div>
                            <div class="col-6">
                           
                          
                            <div class="form-group mb-4">
                                <label class="form-label">Link File</label>
                                  <textarea class="form-control" rows="4" required name="link"><?php echo $file['link_file'] ?></textarea>
                                 
                              </div>
                            <div class="form-group mb-4">
                                <label class="form-label">Publikasikan</label>
                                <select name="publish" class="form-control">
                                  <option <?php if($file['publikasikan']=='Ya'){echo "selected";} ?>>Ya</option>
                                  <option <?php if($file['publikasikan']=='Tidak'){echo "selected";} ?>>Tidak</option>
                                </select>
                                 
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
  $('#opd').select2(
    {
      placeholder : "Pilih Tahun Anggaran",
      allowClear  : false,
      width     : 'style',
      // theme     : 'bootstrap4'
    });
</script>