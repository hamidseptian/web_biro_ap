<?php 
date_default_timezone_set("Asia/Jakarta");
 ?>





<div class="container-fluid">
        <div class="container">
            <nav class="breadcrumb bg-transparent m-0 p-0">
                <a class="breadcrumb-item" href="#">Home</a>
                <!-- <a class="breadcrumb-item" href="#">Profile</a> -->
                <a class="breadcrumb-item" href="#">Kunjungan Tamu</a>
            </nav>
        </div>
    </div>
    <div class="container-fluid py-3">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                   







                   <form action="<?php echo base_url('bukutamu/simpan_tamu') ?>" method="post">
                             
                                    
                                    <h5 style="text-align: center;">Kunjungan Tamu</h5>
                                     <div class="form-group">
                                      <label>Tanggal Kunjungan</label>
                                      <div class="row">
                                        <div class="col-md-8">
                                          <input type="date" class="form-control" value="<?php echo date('Y-m-d') ?>" name="tgl" required>
                                        </div>
                                        <div class="col-md-4">
                                          <input type="time" class="form-control" value="<?php echo date('H:i') ?>"  name="jam" required>
                                          
                                        </div>
                                      </div>
                                    </div>
                                    <div class="form-group">
                                      <label>Kunjungan Dari</label>
                                      <select class="form-control" id="kunjungan_dari" name="dari">
                                        <option value="">--Pilih--</option>
                                        <option value="pemprov">Pemerintah Provinsi Sumatera Barat</option>
                                        <option value="lainnya">Lembaga Lainnya</option>
                                      </select>
                                    </div>
                                    <div id="pemprov" style="display:none">
                                      <div class="form-group">
                                        <label>SKPD</label>
                                           <select class="form-control" name="id_instansi" id="id_instansi">
                                          <?php foreach ($skpd as $k => $v) { ?>
                                            <option value="<?php echo $v['id_instansi'] ?>"?><?php echo $v['nama_instansi'] ?></option>
                                          <?php } ?>
                                      </select>
                                      </div>
                                    </div>

                                    <div id="pemda" style="display:none">
                                      <div class="form-group">
                                        <label>Provinsi</label>
                                         <select class="form-control" id="provinsi" name="id_provinsi">
                                          <?php foreach ($prov as $k => $v) { ?>
                                            <option value="<?php echo $v['id_provinsi'] ?>" <?php if($v['id_provinsi']==13){echo "selected";} ?>><?php echo $v['nama_provinsi'] ?></option>
                                          <?php } ?>
                                      </select>
                                      </div>
                                      <div class="form-group">
                                        <label>Kab / Kota</label>
                                         <select class="form-control" id="kota" name="id_kota">
                                        
                                      </select>
                                      </div>
                                      <div class="form-group">
                                        <label>Instansi</label>
                                         <input type="text" class="form-control" name="instansi">
                                      </div>
                                    </div>



                                    <div class="form-group">
                                      <label>Bagian Yang Dikunjungi</label>
                                      <select class="form-control" name="bagian">
                                       <?php foreach (bagian() as $k => $v) { ?>
                                        <option value="<?php echo $k ?>"><?php echo $v ?></option>
                                       <?php } ?>
                                        <option value="Semua Bagian">Semua Bagian</option>
                                      </select>
                                    </div>
                                     <div class="form-group">
                                      <label>Maksud Kunjungan</label>
                                      <textarea class="form-control" name="tujuan" required rows="5"></textarea>
                                    </div>
                                    <div class="form-group" >
                                      <label>Identitas Pengunjung</label>
                                      <button class="btn btn-info btn-sm float-right" onclick="tambah_tamu()" type="button"><i class="fa fa-plus"></i></button>
                                      <div style="overflow-x:scroll; width: 100%">
                                      
                                      <table class="table table-bordered" id="tablelist">
                                        <thead>
                                          <tr>
                                            <td>Nama</td>
                                            <td>Jabatan</td>
                                            <td>No HP</td>
                                            <td>Action</td>
                                          </tr>
                                        </thead>
                                        <tbody id="form_tamu">
                                          <tr>
                                            <td><input type="text"  name="nama_tamu[]" required></td>
                                            <td><input type="text"  name="jabatan_tamu[]" required></td>
                                            <td><input type="text"  name="nohp_tamu[]"></td>
                                            <td align="center"> - </td>
                                          </tr>
                                        </tbody>

                                      </table>
                                      </div>
                                    </div>
                                 
                                 
                                    <button class="btn-block  btn-shadow btn-hover-shine btn btn-primary btn-sm" id="simpan_kunjungan">Simpan Kunjungan</button>
                               
                                </form>
                </div>
                <div class="clearfix"></div>

            </div>
        </div>
    </div>

<script src="<?php echo base_url() ?>assets/js/jquery.js"></script>
                    <script type="text/javascript">



  kota(13);
  function baseUrl(link = ''){
    return "<?php echo base_url() ?>" + link;
  }
  function tambah_tamu(){
    $('#form_tamu').append(`
       <tr class="form_tamu_baru">
                                            <td><input type="text" name="nama_tamu[]" required></td>
                                            <td><input type="text" name="jabatan_tamu[]" required></td>
                                            <td><input type="text" name="nohp_tamu[]"></td>
                                            <td align="center">
                                              <button class="btn btn-danger btn-sm  hapus_form_tamu" onclick="hapus_form_tamu(this)" type="button"><i class="fa fa-times"></i></button>
                                            </td>
                                          </tr>`);

  }

 function hapus_form_tamu(x){
 $(x).parents("tr").remove();
 };



  $('#simpan_kunjungan').click(function(){ 
    var kunjungan_dari = $('#kunjungan_dari').val();
    var tgl = $('#tgl').val();
    var jam = $('#jam').val();
    var id_instansi = $('#id_instansi').val();
    var id_provinsi = $('#id_provinsi').val();
    var id_kota = $('#id_kota').val();
    var instansi = $('#instansi').val();
    var bagian = $('#bagian').val();
    // var tujuan = $('#tujuan').val();

    // console.log(kunjungan_dari);
    // return false;

    if (kunjungan_dari=='') {
      Swal.fire('Error','Anda belum memilih kunjungan dari','error');
      return false;
    }else{
      if (kunjungan_dari=='pemprov') {
        if (id_instansi=='') {
          Swal.fire('Error','Anda belum memilih SKPD','error');
          return false;

        }

      }else{
        if (id_kota=='') {
           Swal.fire('Error','Anda belum memilih Kab/Kota','error');
          return false;
        }
        if (instansi=='') {
           Swal.fire('Error','Anda belum mengisi instansi','error');
          return false;
        }

      }


      if (bagian=='') {
         Swal.fire('Error','Anda belum bagian yang akan dikunjungi','error');
          return false;
      }

    }
  });



  $('#kunjungan_dari').change(function(){
    var dari = $('#kunjungan_dari').val();
    if (dari=='pemprov') {
      $('#pemprov').show();
      $('#pemda').hide();
    }else{
      $('#pemda').show();
      $('#pemprov').hide();

    }
    // kota(id_prov);
  });


  $('#provinsi').change(function(){
    var id_prov = $('#provinsi').val();
    kota(id_prov);
  });
  function kota(id_provinsi){
    $('#kota').html('');
        $.ajax(
            {
              url     : baseUrl('bukutamu/kota'),
              dataType: 'JSON',
              type    : 'POST',
              data    : { 
                id_provinsi : id_provinsi,
                
              },
              success : function(data)
              {
                $.each(data, function(k,v){
                $('#kota').append(`<option value="`+v.id_kota+`">`+v.nama_kota+`</option>`)
                  console.log(v.id_kota)
                })
              },
              error : function(){
                
              }
            });
  }
</script>