<?php 
date_default_timezone_set("Asia/Jakarta");
 ?>
 <div class="mx-auto app-login-box col-md-8">
                        <div class="app-logo-inverse mx-auto mb-3"></div>
                        <div class="modal-dialog w-100">
                            <div class="modal-content">
                              <form action="<?php echo base_url('home/home/simpan_tamu') ?>" method="post">
                              <div class="modal-header">
                                <img src="<?php echo base_url('assets/gambar/logo_biro.png') ?>" width="100%" style="margin-bottom:10px">  <br>
                                    <div class="divider row"></div>
                              </div>
                                <div class="modal-body"  style="overflow-y: scroll; height: 500px">
                                    
                                    <h5 style="text-align: center;">Survei</h5>
                                   
                                    <div class="form-group">
                                      <label>Pengunjung Kunjungan</label>
                                      <select class="form-control" id="kunjungan_dari" name="dari">
                                        <option value="">Tanpa identitas</option>
                                        <?php foreach ($pengunjung as $k => $v) { ?>
                                            <option value="<?php echo $v['id_provinsi'] ?>"><?php echo $v['nama_provinsi'] ?></option>
                                          <?php } ?>
                                      </select>
                                    </div>
                                   
                                     <div class="form-group">
                                      <label>Pertanyaan 1</label>
                                      <textarea class="form-control" name="tujuan" required rows="5">Jawaban menyesuaikan</textarea>
                                    </div>
                                     <div class="form-group">
                                      <label>Pertanyaan 2</label>
                                      <textarea class="form-control" name="tujuan" required rows="5">Jawaban menyesuaikan</textarea>
                                    </div>
                                     <div class="form-group">
                                      <label>Pertanyaan Dst</label>
                                      <textarea class="form-control" name="tujuan" required rows="5">Jawaban menyesuaikan</textarea>
                                    </div>
                                     <div class="form-group">
                                      <label>Saran Dan masukan</label>
                                      <textarea class="form-control" name="tujuan" required rows="5">Jawaban menyesuaikan</textarea>
                                    </div>
                                   
                                 
                                 
                                   </div>
                                <div class="modal-footer d-block text-center">
                                    <button class="btn-block  btn-shadow btn-hover-shine btn btn-primary btn-lg" id="simpan_kunjungan">Simpan Survei</button>
                                </div>
                                </form>
                            </div>
                        </div>
                        <div class="text-center text-white opacity-8 mt-3">Copyright © ArchitectUI 2019</div>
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
                                            <td><input type="text" name="nohp_tamu[]" required></td>
                                            <td align="center">
                                              <button class="btn btn-danger btn-xs  hapus_form_tamu" onclick="hapus_form_tamu(this)" type="button"><i class="fa fa-times"></i></button>
                                            </td>
                                          </tr>`);

  }

 function hapus_form_tamu(x){
 $(x).parents("tr").remove();
 };

  $('#kunjungan_dari').click(function(){

  });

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
              url     : baseUrl('home/home/kota'),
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