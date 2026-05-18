
<div class="container-fluid">
        <div class="container">
            <nav class="breadcrumb bg-transparent m-0 p-0">
                <a class="breadcrumb-item" href="#">Home</a>
                <a class="breadcrumb-item" href="#">Profil</a>
                <a class="breadcrumb-item" href="#">Struktur Organisasi</a>
            </nav>
        </div>
    </div>


    <div class="container-fluid py-3">
        <div class="container">
                            <div class="bg-light py-2 px-4 mb-3">
					          <div class="row">
                      <table>
                        <tr>
                          <td>
                            <img src="<?php echo base_url()."assets/ppid/struktur_organisasi.png"; ?>" width="1000">
                          </td>
                        </tr>
                      </table>
                              

<!--                               Kami Aparatur Sipil Negara (ASN) dan Non ASN  pada  Biro Administrasi 
Pembangunan Sekretariat Daerah Provinsi Sumatera Barat, dengan ini 
<b>menyatakan : </b>
“Sanggup untuk melaksanakan pelayanan tugas pekerjaan administrasi 
pembangunan yang berorientasi pelayanan, akuntabel, kompeten, 
harmonis, loyal, adaptif dan kolaboratif.  Apabila kami tidak bisa menepati
 janji, kami siap menerima sanksi sesuai dengan ketentuan peraturan 
perundang-undangan yang berlaku” -->

                            </div>
                        </div>
                       
        </div>
    </div>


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
      $('#tampil_pdf').attr('src', baseUrl('home/laporan/pdf_lrfk_prov?bulan=') + bulan + '&tahun=' + tahun + '&tahap=' +tahap + '&kategori=' +kategori + '#view=FitH');
    }

  }
    </script>