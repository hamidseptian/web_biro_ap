
    <link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>assets/home_template/css/datatables.css">
<div class="container-fluid">
        <div class="container">
            <nav class="breadcrumb bg-transparent m-0 p-0">
                <a class="breadcrumb-item" href="#">Home</a>
                <a class="breadcrumb-item" href="#">Laporan</a>
                <a class="breadcrumb-item" href="#">Kegiatan</a>
                <a class="breadcrumb-item" href="#"><?php echo $nama_bagian ?></a>
            </nav>
        </div>
    </div>


       <div class="container-fluid py-3">
        <div class="container">
                             
            <div class="row">
                <div class="col-lg-9">

                    <div class="bg-light py-2 px-4 mb-3">
                         <table class="table" id="data_sipedal" width="100%">
                               <thead>
                                   <tr>
                                       <td>No</td>
                                       <td>Laporan</td>
                                       <td>Option</td>
                                   </tr>
                               </thead>
                               <tbody>
                                   <?php foreach ($kegiatan as $k => $v): ?>
                                       <tr>
                                           <td><?php echo $k+1 ?></td>
                                           <td><?php echo $v['judul_file']; ?></td>
                                           <td>
                                             <a href="<?php echo base_url('home/laporan/download_kegiatan/'.bap_crypt($v['id_laporan_kegiatan'])) ?>" class="btn btn-info btn-sm" >Lihat File</a>
                                           </td>
                                          
                                       </tr>
                                   <?php endforeach ?>
                               </tbody>
                           </table>
                    </div>
                   
                   
                </div>
                <div class="col-lg-3">
                  <form method="get" action="<?php echo base_url('home/laporan/kegiatan/'.$bagian) ?>">
                    
                    <div class="bg-light py-2 px-4 mb-3">
                        <div class="form-group">
                                <label>Tahun Anggaran</label>
                                <select class="form-control" name="tahun">
                                  <?php for ($i=2023; $i >=2021 ; $i--) { ?>
                                    <option><?php echo $i ?></option>
                                  <?php } ?>
                                </select>
                              </div>
                        <div class="form-group">
                               <button class="btn btn-info btn-sm btn-block">Filter</button>
                              </div>
                    </div>
                  </form>
                   
                   
                </div>
            </div>
        </div>
    </div>



<script type="text/javascript" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
          <script type="text/javascript">
            
$(document).ready( function () {
    $('#data_sipedal').DataTable();
} );
</script>
    <script type="text/javascript">
   
  function show_laporan() {
    var bulan = $('#bulan').val();
    var tahun = $('#tahun').val();
    var tahap = $('#tahap').val();
    var kategori = 'Akumulasi';
    



   if (tahun=='') {
      Swal.fire('Error','Harap Pilih Tahun Anggaran','error');
      return false;
    }
    else if (tahap=='') {
      Swal.fire('Error','Harap Pilih Tahapan APBD','error');
      return false;
    }
    else if (bulan=='') {
      Swal.fire('Error','Harap Pilih Bulan','error');
      return false;
    }
 
  
    else{
      $('#tampil_pdf').show();
      $('#tampil_pdf').attr('src', baseUrl('home/laporan/pdf_lrfk_kab_kota?bulan=') + bulan + '&tahun=' + tahun + '&tahap=' +tahap + '&kategori=' +kategori + '#view=FitH');
    }

  }
    </script>