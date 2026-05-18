<?php   
$ip    = $this->input->ip_address(); // Mendapatkan IP user
$date  = date("Y-m-d"); // Mendapatkan tanggal sekarang
$waktu = time(); //
$timeinsert = date("Y-m-d H:i:s");
  // Cek berdasarkan IP, apakah user sudah pernah mengakses hari ini
$s = $this->db->query("SELECT * FROM visitor WHERE ip='".$ip."' AND date='".$date."'")->num_rows();
$ss = isset($s)?($s):0;
// Kalau belum ada, simpan data user tersebut ke database
if($ss == 0){
$this->db->query("INSERT INTO visitor(ip, date, hits, online, time) VALUES('".$ip."','".$date."','1','".$waktu."','".$timeinsert."')");
}
// Jika sudah ada, update
else{
$this->db->query("UPDATE visitor SET hits=hits+1, online='".$waktu."' WHERE ip='".$ip."' AND date='".$date."'");
}
// $pengunjunghariini  = $this->db->query("SELECT * FROM visitor WHERE date='".$date."' GROUP BY ip")->num_rows(); // Hitung jumlah pengunjung [Amin Hide]
$pengunjunghariini  = $this->db->query("SELECT COUNT(DISTINCT ip) as total FROM visitor WHERE date='".$date."'")->row()->total; // [Amin Show]
$dbpengunjung = $this->db->query("SELECT COUNT(hits) as hits FROM visitor")->row(); 
$totalpengunjung = isset($dbpengunjung->hits)?($dbpengunjung->hits):0; // hitung total pengunjung
$bataswaktu = time() - 300;
$pengunjungonline = $this->db->query("SELECT * FROM visitor WHERE online > '".$bataswaktu."'")->num_rows(); // hitung pengunjung online



   ?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Biro Administrasi Pembangunan - Sekretariat Daerah Provinsi Sumatera Barat</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">   

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.0/css/all.min.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="<?php echo base_url() ?>assets/home_template/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="<?php echo base_url() ?>assets/home_template/css/style.css" rel="stylesheet">

    <link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>assets/user_template/css/vendors/bootstrap.css">

    <!-- <link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>assets/user_template/css/style.css"> -->

    <script src="<?php echo base_url() ?>assets/js/jquery.js"></script>

    <!-- <script type="text/javascript" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script> -->
    <link href="<?php echo base_url() ?>assets/layout/styles/layout.css" rel="stylesheet" type="text/css" media="all">



    <script src="<?php echo base_url() ?>assets/sweetalert/dist/sweetalert2.min.js"></script>
<link rel="stylesheet" href="<?php echo base_url() ?>assets/sweetalert/dist/sweetalert2.min.css">




<style>
	a{
		text-decoration: none;
	}
</style>





















</head>

<body>


  <audio autoplay loop>
  <source src="<?php echo base_url() ?>assets/music/music.mp3" type="audio/mp3">
</audio>




    <!-- Topbar Start -->
	<header id="header" class="hoc clear"> 
  
  </header>
    <div class=" sticky-top bg-light"> 

      <div class="container-fluid ">
          
          <div class="row align-items-center py-2 px-lg-5">
              <div class="col-lg-4  text-center text-lg-right">
               
                    <img class="img-fluid" src="<?php echo base_url() ?>assets/gambar/logo_biro.png" alt="">
                  
              </div>
              <div class="col-lg-5">
                  
              </div>
              <div class="col-lg-3 text-center text-lg-right">   
              	<a href="" class="navbar-brand d-none d-lg-block">
                    <img class="img-fluid" src="<?php echo base_url() ?>assets/gambar/berakhlak.png" alt="">
				</a>
              </div>
          </div>
      </div>
      <!-- Topbar End -->


      <!-- Navbar Start -->

      <?php 
      $class = $this->router->fetch_class();
      $method = $this->router->fetch_method();
      if ($class=='home' && $method=='index') {
        $mb = "";
      }else{
        $mb = " mb-3";

      }

       ?>






















       <div class="wrapper row5">
  <nav id="mainav" class="container"> 
    <!-- ################################################################################################ -->
    <ul class="clear">
      <li><a href="<?php echo base_url() ?>home/home">Beranda</a></li>
      <li><a class="drop" href="#">Profil</a>
        <ul>
          <li><a href="<?php echo base_url() ?>home/home/visimisi_rpjmd">Visi Misi RPJMD</a></li>
          <li><a href="<?php echo base_url() ?>home/home/tupoksi">Tugas Pokok dan Fungsi</a></li>
          <li><a href="<?php echo base_url() ?>home/ppid/struktur_perda">Struktur Organisasi</a></li>
          <li><a href="<?php echo base_url() ?>home/home/struktur_organisasi">Profil Singkat Pejabat Struktural</a></li>
          <li><a href="<?php echo base_url() ?>home/home/staff">Data Pegawai</a></li>
        </ul>
      </li>
      <li><a class="drop" href="#">PPID</a>
        <ul>
          <li><a href="<?php echo base_url() ?>home/ppid/tentang">Tentang PPID</a></li>
          <li><a href="<?php echo base_url() ?>home/ppid/tugas_dan_fungsi">Tugas dan Fungsi PPID</a></li>
          <li><a href="<?php echo base_url() ?>home/ppid/struktur_organisasi">Struktur Organisasi PPID</a></li>
          <li><a href="<?php echo base_url() ?>home/ppid/visi_misi">Visi dan Misi PPID</a></li>
          <li><a href="<?php echo base_url() ?>home/ppid/sk">SK PPID</a></li>
          <li><a href="<?php echo base_url() ?>home/ppid/daftar_register_permohonan">Daftar Register Permohonan</a></li>
          <li><a href="<?php echo base_url() ?>home/ppid/jadwal_pelayanan">Jadwal Pelayanan Informasi Publik</a></li>
          <!-- <li><a href="<?php echo base_url() ?>home/ppid/regulasi_kip">Regulasi Keterbukaan Informasi Publik</a></li> -->
          <li><a href="<?php echo base_url() ?>home/ppid/media_sosial">Media Sosial</a></li>
          <li><a href="<?php echo base_url() ?>home/ppid/koordinasi_internal">Koordinasi Internal</a></li>
          <li><a href="<?php echo base_url() ?>home/ppid/kantor">Kantor</a></li>
          <li><a href="<?php echo base_url() ?>home/ppid/lhkpn">LHKPN</a></li>
          <li><a href="<?php echo base_url() ?>home/layanan/maklumat">Maklumat Pelayanan</a></li>
          <li><a href="<?php echo base_url() ?>home/ppid/survey">Survey Website</a></li>
          
        </ul>
      </li>
      <li><a class="drop" href="#">Informasi Publik</a>
        <ul>
          <li><a href="<?php echo base_url() ?>home/ppid/regulasi">Regulasi</a></li>
          <li><a href="<?php echo base_url() ?>home/ppid/dip">Daftar Informasi Publik (DIP)</a></li>
          <li><a href="<?php echo base_url() ?>home/ppid/berkala">Informasi Berkala</a></li>
          <li><a href="<?php echo base_url() ?>home/ppid/tersedia">Informasi Tersedia Setiap Saat</a></li>
          <li><a href="<?php echo base_url() ?>home/ppid/serta_merta">Informasi Serta Merta</a></li>
          <li><a href="<?php echo base_url() ?>home/ppid/dikecualikan">Informasi yang Dikecualikan</a></li>
          <li><a href="<?php echo base_url() ?>home/ppid/permohonan_informasi">Tata Cara Permohonan Informasi</a></li>
          <li><a href="<?php echo base_url() ?>home/ppid/pengajuan_keberatan">Tata Cara Pengajuan Keberatan</a></li>
          <li><a href="<?php echo base_url() ?>home/ppid/permohonan_informasi_online">Permohonan Informasi Online</a></li>
          <li><a href="<?php echo base_url() ?>home/ppid/pengajuan_keberatan_online">Pengajuan Keberatan Online</a></li>
          <li><a href="<?php echo base_url() ?>home/ppid/prosedur_darurat">Prosedur Peringatan Dini dan Evakuasi Keadaan Darurat</a></li>
        </ul>
      </li>
   


        <li><a class="drop" href="#">Berita</a>
            <ul>
                <?php foreach (bagian() as $k => $v) { 
                  if ($k!='Kabiro') { ?>
                   
                  <li><a href="<?php echo base_url() ?>home/home/berita/<?php echo $k ?>"><?php echo $v ?></a></li>
                <?php 
                }
              } ?>
                  <li><a href="<?php echo base_url() ?>home/home/berita/Umum">Umum</a></li>
                  <li><a href="<?php echo base_url() ?>home/galeri">Galeri Foto</a></li>


              <!-- <li><a href="#">Level 3</a></li>
              <li><a href="#">Level 3</a></li>
               <li><a class="drop" href="#">Level 2 + Drop</a>
                <ul>
                  <li><a href="#">Level 3</a></li>
                  <li><a href="#">Level 3</a></li>
                  <li><a href="#">Level 3</a></li>
                   <li><a class="drop" href="#">Level 2 + Drop</a>
                    <ul>
                      <li><a href="#">Level 3</a></li>
                      <li><a href="#">Level 3</a></li>
                      <li><a href="#">Level 3</a></li>
                    </ul>
                  </li>
                </ul>
              </li> -->
            
        </ul>
      </li>



      <!-- <li><a href="<?php echo base_url() ?>home/galeri">Galeri</a></li> -->
      <!-- <li><a href="<?php echo base_url() ?>home/home/dokumen_publik">Dokumen Publik</a></li> -->
        
        <!-- <li><a class="drop" href="#">Layanan</a>
        <ul>
         
                                  

          <li><a href="<?php echo base_url() ?>home/layanan/maklumat">Maklumat</a></li>
          <li><a href="javascript:void(0)" style="color:orange">Motto</a></li>
          <li><a  href="javascript:void(0)"  data-bs-toggle="modal" data-original-title="test" data-bs-target="#modal_survei">Survei Website</a></li>
          <li><a  href="<?php echo base_url() ?>home/layanan/survei">Survei </a></li>
          <li><a  href="<?php echo base_url() ?>home/layanan/hasil_survei" style="color:orange">Hasil Survei Kepuasan</a></li>
                                
         

        </ul>
      </li> -->
       

      <!--  <li><a class="drop" href="#">Informasi</a>
        <ul>
          <li><a href="<?php echo base_url() ?>home/home/visimisi_rpjmd">Permohonan Informasi</a></li>
          <li><a href="<?php echo base_url() ?>home/home/visimisi_rpjmd">pengajuan Keberatan</a></li>
        </ul>
      </li> -->
         <li><a class="drop" href="#">Laporan</a>
        <ul>

          <li><a href="<?php echo base_url() ?>home/laporan/lrfk_prov">Realisasi Fisik Dan Keuangan Provinsi Sumatera Barat</a></li>
          <li><a href="<?php echo base_url() ?>home/laporan/lrfk_kab_kota">Realisasi Fisik Dan Keuangan Kabupaten Kota Pada Provinsi Sumatera Barat</a></li>
          <li><a class="drop" href="#">Laporan Kegiatan</a>
            <ul>
                <?php foreach (bagian() as $k => $v) { 
                  if ($k!='Kabiro') { ?>
                   
                  <li><a href="<?php echo base_url() ?>home/laporan/kegiatan/<?php echo $k ?>"><?php echo $v ?></a></li>
                <?php 
                }
              } ?>


              <!-- <li><a href="#">Level 3</a></li>
              <li><a href="#">Level 3</a></li>
               <li><a class="drop" href="#">Level 2 + Drop</a>
                <ul>
                  <li><a href="#">Level 3</a></li>
                  <li><a href="#">Level 3</a></li>
                  <li><a href="#">Level 3</a></li>
                   <li><a class="drop" href="#">Level 2 + Drop</a>
                    <ul>
                      <li><a href="#">Level 3</a></li>
                      <li><a href="#">Level 3</a></li>
                      <li><a href="#">Level 3</a></li>
                    </ul>
                  </li>
                </ul>
              </li> -->
            </ul>
          </li>
           
        </ul>
      </li>
      <li><a href="https://www.lapor.go.id/" target="_blank">SP4N LAPOR!</a></li>
    </ul>
    <!-- ################################################################################################ -->
  </nav>
</div>















      
    </div>
    <!-- Navbar End -->
<br>


<?php echo $konten ?>
    <!-- News With Sidebar End -->


    <!-- Footer Start -->
    <div class="container-fluid bg-light pt-5 px-sm-3 px-md-5">
        <div class="row">
            <div class="col-lg-3 col-md-6 mb-5">
                <a href="index.html" class="navbar-brand">
                    
                    <img class="img-fluid" src="<?php echo base_url() ?>assets/gambar/logo_biro.png" alt="">
                </a> <br><br>
           
                <p>Jl. Jend. Sudirman No.51, Padang Pasir, Kec. Padang Barat, Kota Padang, Sumatera Barat 25129</p>
                <div class="d-flex justify-content-start mt-4">
                     <a class="btn btn-outline-secondary text-center mr-2 px-0" style="width: 38px; height: 38px;" href="https://biroadmpembangunan.sumbarprov.go.id/"  target="_blank"><i class="fa fa-globe"></i></a>
                    <a class="btn btn-outline-secondary text-center mr-2 px-0" style="width: 38px; height: 38px;" href="https://www.facebook.com/biroadmpembangunan.sumbarprov"  target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-outline-secondary text-center mr-2 px-0" style="width: 38px; height: 38px;" href="mailto:biroadmpembangunan.sumbarprov@gmail.com" target="_blank"><i class="fa fa-envelope"></i></a>
                    <a class="btn btn-outline-secondary text-center mr-2 px-0" style="width: 38px; height: 38px;" href="https://www.instagram.com/bap_sumbar/"  target="_blank"><i class="fab fa-instagram"></i></a>
                    <a class="btn btn-outline-secondary text-center mr-2 px-0" style="width: 38px; height: 38px;" href="#"  target="_blank"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-5">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.2840859990833!2d100.35776527496508!3d-0.9376306990533021!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2fd4b93a131b4c13%3A0x1b0187a6268f2f45!2sKantor%20Gubernur%20Sumatera%20Barat!5e0!3m2!1sid!2sid!4v1692693642229!5m2!1sid!2sid" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <div class="col-lg-3 col-md-6 mb-5">
                <h4 class="font-weight-bold mb-4">Statistika Pengunjung</h4>
                <div class="d-flex flex-wrap m-n1">
                    <table class="table">
                      <tr> 
                         <td>Pengunjung Hari ini</td>
                         <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                         <td><?php echo $pengunjunghariini ?> orang</td>
                      </tr>
                      <tr>
                         <td>Total Pengunjung</td> 
                         <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                         <td><?php echo $totalpengunjung ?> orang</td>
                      </tr>
                      <tr>
                         <td>Pengunjung Online</td>
                         <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                         <td><?php echo $pengunjungonline ?> orang</td>
                      </tr>
                      </table>
                </div>
                  <div class="d-flex flex-column justify-content-start">
	                 
	            </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-5">
                <h4 class="font-weight-bold mb-4">Link Terkait</h4>
                <div class="d-flex flex-column justify-content-start">
                      <a class="text-secondary mb-2" target="_blank" href="https://simbangda.sumbarprov.go.id/"><i class="fa fa-angle-right text-dark mr-2"></i>Simbangda Based Evidence</a>
                    <a class="text-secondary mb-2" target="_blank" href="https://dashboard.sumbarprov.go.id/"><i class="fa fa-angle-right text-dark mr-2"></i>Dashboard Pembangunan</a>
                    <a class="text-secondary mb-2" target="_blank" href="https://sumbarprov.go.id/"><i class="fa fa-angle-right text-dark mr-2"></i>Sumbarprov.go.id</a>
                    <a class="text-secondary mb-2" target="_blank" href="https://ppid.sumbarprov.go.id/"><i class="fa fa-angle-right text-dark mr-2"></i>PPID Sumbar</a>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid py-4 px-sm-3 px-md-5">
        <p class="m-0 text-center">
            &copy; <a class="font-weight-bold" href="#">IT - Biro Administrasi Pembangunan</a>
      
      <!--/*** This template is free as long as you keep the footer author’s credit link/attribution link/backlink. If you'd like to use the template without the footer author’s credit link/attribution link/backlink, you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". Thank you for your support. ***/-->
      Designed by <a class="font-weight-bold" href="https://htmlcodex.com">HTML Codex</a>
      Develop by <a class="font-weight-bold" href="https://www.instagram.com/hamidseptian" target="_blank ">Hamid Septian</a>
        </p>
    </div>
    <!-- Footer End -->


    <!-- Back to Top -->


 <div class="modal fade" id="modal_survei" tabindex="-1" role="dialog" aria-labelledby="modal_survei" aria-hidden="true">
                      <div class="modal-dialog" role="document">
                        <div class="modal-content">
                         <form action="<?php echo base_url() ?>home/home/simpan_ulasan" method="post">
                         	
                          <div class="modal-header">
                          	Survei Kepuasan
                          </div>
                          <div class="modal-body">
                          	<div class="form-group mb-3">
                          		<label style="color:blue">Nama</label> <br>
                          		<input type="text" class="form-control" name="nama" required>
                          	</div>
                          	<div class="form-group mb-3">
                          		<label style="color:blue">Email</label> <br>
                          		<input type="email" class="form-control" name="email" required>
                          	</div>
                          	<div class="form-group mb-3">
                          		<label style="color:blue">Jenis Kelamin</label> <br>
                          		<select class="form-control" name="jk">
                          			<option>Laki-laki</option>
                          			<option>Perempuan</option>
                          		</select>
                          	</div>
                          	<div class="form-group mb-3">
                          		<label style="color:blue">Pendidikan</label> <br>
                          		<select class="form-control" name="pendidikan">
                          			<?php $pendidikan = ['SD','SMP','SMA','Diploma','S1','S2','S3'];
                          			foreach ($pendidikan as $v) { ?>
	                          			<option><?php echo $v ?></option>
                          			 <?php } ?>
                          		</select>
                          	</div>
                          	<div class="form-group mb-3">
                          		<label style="color:blue">Apakah Anda Puas dengan Informasi Yang disajikan Website</label> <br>
                          		<input type="radio" name="survei" value="Sangat Puas" required>  <span  style="margin-right:20px;">Sangat Puas</span>
		                         <input type="radio" name="survei" value="Puas" required>  <span  style="margin-right:20px;">Puas</span>
		                         <input type="radio" name="survei" value="Kurang Puas" required>  <span  style="margin-right:20px;">Kurang Puas</span>
                             <input type="radio" name="survei" value="Tidak Puas" required>  <span  style="margin-right:20px;">Tidak Puas</span>
                          	</div>
                          	<hr>
                          	<div class="form-group mb-3">
                          		<label style="color:blue">Berikan Masukan terkait website kami</label> <br>
                          				<input type="radio" name="masukan" value="Kritik">  <span  style="margin-right:20px;">Kritik</span>
		                          		<input type="radio" name="masukan" value="Saran">  <span  style="margin-right:20px;">Saran</span>
		                          		<textarea class="form-control" placeholder="input masukan anda " name="isi_masukan" style="margin-top:10px;" rows="4"></textarea>
                          		
                          	</div>
                          </div>
                          <div class="modal-footer">
                            <button class="btn btn-primary btn-sm" type="button" data-bs-dismiss="modal">Close</button>
                            <button class="btn btn-secondary btn-sm" type="submit">Simpan</button>
                          </div>
                         </form>
                        </div>
                      </div>
                    </div>

    <!-- JavaScript Libraries -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo base_url() ?>assets/home_template/lib/easing/easing.min.js"></script>
    <script src="<?php echo base_url() ?>assets/home_template/lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Contact Javascript File -->
    <script src="<?php echo base_url() ?>assets/home_template/mail/jqBootstrapValidation.min.js"></script>
    <script src="<?php echo base_url() ?>assets/home_template/mail/contact.js"></script>

    <!-- Template Javascript -->
    <script src="<?php echo base_url() ?>assets/home_template/js/main.js"></script>


    


<script src="<?php echo base_url() ?>assets/layout/scripts/jquery.mobilemenu.js"></script>



    <!-- Bootstrap js-->
    <script src="<?php echo base_url() ?>assets/user_template/assets/js/bootstrap/bootstrap.bundle.min.js"></script>
    







      <script type="text/javascript">
       function baseUrl(link = '') {
            let alamat = "<?php echo base_url(); ?>" + link;
            return alamat;
        }



function start_loading(caption = ''){
    var show_caption = caption =='' ? 'Loading' : caption ; 
    $('#modal_loading').find('#caption_loading').html(show_caption);
    $('#modal_loading').modal({backdrop: 'static', keyboard: false});

    window.setTimeout(titik_loading(), 100);
}



    </script>
</body>

</html>