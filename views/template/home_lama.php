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
$pengunjunghariini  = $this->db->query("SELECT * FROM visitor WHERE date='".$date."' GROUP BY ip")->num_rows(); // Hitung jumlah pengunjung
$dbpengunjung = $this->db->query("SELECT COUNT(hits) as hits FROM visitor")->row(); 
$totalpengunjung = isset($dbpengunjung->hits)?($dbpengunjung->hits):0; // hitung total pengunjung
$bataswaktu = time() - 300;
$pengunjungonline  = $this->db->query("SELECT * FROM visitor WHERE online > '".$bataswaktu."'")->num_rows(); // hitung pengunjung online
  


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

 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">


    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">   

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.0/css/all.min.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="<?php echo base_url() ?>assets/home_template/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="<?php echo base_url() ?>assets/home_template/css/style.css" rel="stylesheet">

    <script src="<?php echo base_url() ?>assets/js/jquery.js"></script>

    <!-- <script type="text/javascript" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script> -->
</head>

<body>
    <!-- Topbar Start -->
    <div class=" sticky-top bg-light"> 

      <div class="container-fluid ">
          
          <div class="row align-items-center py-2 px-lg-5">
              <div class="col-lg-4">
                  <a href="" class="navbar-brand d-none d-lg-block">
                    <img class="img-fluid" src="<?php echo base_url() ?>assets/gambar/logo_biro.png" alt="">
                  </a>
              </div>
              <div class="col-lg-5">
                  
              </div>
              <div class="col-lg-3 text-center text-lg-right">
                    <img class="img-fluid" src="<?php echo base_url() ?>assets/gambar/berakhlak.png" alt="">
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
      <div class="container-fluid p-0 <?php echo $mb ?>">
          <nav class="navbar navbar-expand-lg navbar-light py-2 py-lg-0 px-lg-5" style="background-color:rgba(444,555,0, 0.2);">
              <a href="" class="navbar-brand d-block d-lg-none">
                  <h1 class="m-0 display-5 text-uppercase"><span class="text-primary">Biro Adm</span>Pembangunan</h1>
              </a>
              <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                  <span class="navbar-toggler-icon"></span>
              </button>
              <div class="collapse navbar-collapse justify-content-between px-0 px-lg-3" id="navbarCollapse" >
                  <div class="navbar-nav mr-auto py-0">
                      <a href="<?php echo base_url() ?>home/home" class="nav-item nav-link" style="color:red">Beranda</a>
                      <div class="nav-item dropdown">
                          <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">Profile</a>
                          <div class="dropdown-menu rounded-0 m-0">
                              <a href="<?php echo base_url() ?>home/home/visimisi_rpjmd" class="dropdown-item">Visi Misi RPJMD</a>
                              <a href="<?php echo base_url() ?>home/home/tupoksi" class="dropdown-item" style="color:orange">Tugas Pokok dan Fungsi</a>
                              <a href="<?php echo base_url() ?>home/home/struktur_organisasi" class="dropdown-item"  style="color:orange">Struktur Organisasi</a>
                              <a href="<?php echo base_url() ?>home/home/staff" class="dropdown-item"  style="color:orange">Data ASN</a>
                          </div>
                      </div>
                        <!--  <div class="nav-item dropdown">
                          <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">Bagian</a>
                          <div class="dropdown-menu rounded-0 m-0">
                            <?php foreach (bagian() as $k => $v) { ?>
                              <a href="#" class="dropdown-item"><?php echo $v ?></a>
                            <?php } ?>
                            
                          </div>
                      </div> -->
                      <a href="<?php echo base_url() ?>home/home/berita" class="nav-item nav-link" >Berita</a>
                      <!-- <a href="index.html" class="nav-item nav-link">Artikel</a> -->
                      <a href="<?php echo base_url() ?>home/galeri" class="nav-item nav-link">Galeri</a>
                      <a href="<?php echo base_url() ?>home/home/dokumen_publik" class="nav-item nav-link">Dokumen Publik</a>
                      <div class="nav-item dropdown">
                          <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown" >PPID</a>
                          <div class="dropdown-menu rounded-0 m-0">


                            <?php 
                                $link_api_kategori = 'https://ppid.sumbarprov.go.id/api/category';
                                $get_kategori = file_get_contents($link_api_kategori);
                                $decode_kategori = json_decode($get_kategori);
                                $kategori= $decode_kategori->result;
                                foreach ($kategori as $k => $v) { ?>



                             <a href="<?php echo base_url() ?>home/ppid/?kategori=<?php echo $v->id_category.'&index='.$k ?>"class="dropdown-item" ><?php echo $v->nama_kategori ?></a>
                            <?php } ?>
                             
                          </div>
                      </div>
                      <div class="nav-item dropdown">
                          <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown" >Laporan</a>
                          <div class="dropdown-menu rounded-0 m-0">
                              <a href="<?php echo base_url() ?>home/laporan/lrfk_prov" class="dropdown-item">Realisasi Fisik Dan Keuangan Provinsi Sumatera Barat</a>
                              <a href="<?php echo base_url() ?>home/laporan/lrfk_kab_kota" class="dropdown-item">Realisasi Fisik Dan Keuangan Kabupaten Kota Pada Provinsi Sumatera Barat</a>
                              <a href="#" class="dropdown-item  dropdown-toggle"  data-toggle="dropdown">Laporan Kegiatan</a>
                               <div class=" nav-item  dropdown-menu"  style="margin-left:80px; margin-top:-30px">
                                    <?php foreach (bagian() as $k => $v) { ?>
                                      <a href="<?php echo base_url() ?>home/laporan/kegiatan/<?php echo $k ?>" class="dropdown-item"><?php echo $v ?></a>
                                    <?php } ?>
                                 
                                 
                              </div>




                              
                          </div>
                      </div>

                  </div>
                  <div class="input-group ml-auto" style="width: 100%; max-width: 300px; float:right">
                      <!-- <a href="<?php echo base_url() ?>/user/admin/berita/" class="nav-item nav-link">Halaman Admin</a> -->
                      <!-- <a href="<?php echo base_url() ?>home/login" class="nav-item nav-link ">Login</a> -->
                      
                  </div>
              </div>
          </nav>
      </div>
    </div>
    <!-- Navbar End -->

<?php echo $konten ?>
    <!-- News With Sidebar End -->


    <!-- Footer Start -->
    <div class="container-fluid bg-light pt-5 px-sm-3 px-md-5">
        <div class="row">
            <div class="col-lg-3 col-md-6 mb-5">
                <a href="index.html" class="navbar-brand">
                    
                    <img class="img-fluid" src="<?php echo base_url() ?>assets/gambar/logo_biro.png" alt="">
                </a> <br><br>
                <p>Jl. Jend. Sudirman No.51, Padang Pasir, Kec. Padang Bar., Kota Padang, Sumatera Barat 25129</p>
                <div class="d-flex justify-content-start mt-4">
                    <!-- <a class="btn btn-outline-secondary text-center mr-2 px-0" style="width: 38px; height: 38px;" href="#"><i class="fab fa-twitter"></i></a> -->
                    <a class="btn btn-outline-secondary text-center mr-2 px-0" style="width: 38px; height: 38px;" href="https://biroadmpembangunan.sumbarprov.go.id/"  target="_blank"><i class="fa fa-globe"></i></a>
                    <a class="btn btn-outline-secondary text-center mr-2 px-0" style="width: 38px; height: 38px;" href="https://www.facebook.com/biroadmpembangunan.sumbarprov"  target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-outline-secondary text-center mr-2 px-0" style="width: 38px; height: 38px;" href="mailto:biroadmpembangunan.sumbarprov@gmail.com" target="_blank"><i class="fa fa-envelope"></i></a>
                    <a class="btn btn-outline-secondary text-center mr-2 px-0" style="width: 38px; height: 38px;" href="https://www.instagram.com/biroadpemb_prov.sumbar/"  target="_blank"><i class="fab fa-instagram"></i></a>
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
            </div>
            <div class="col-lg-3 col-md-6 mb-5">
                <h4 class="font-weight-bold mb-4">Link Terkait</h4>
                <div class="d-flex flex-column justify-content-start">
                    <a class="text-secondary mb-2" target="_blank" href="https://simbangda.sumbarprov.go.id/"><i class="fa fa-angle-right text-dark mr-2"></i>Simbangda Based Evidence</a>
                    <a class="text-secondary mb-2" target="_blank" href="https://dashboard.sumbarprov.go.id/"><i class="fa fa-angle-right text-dark mr-2"></i>Dashboard Pembangunan</a>
                    <a class="text-secondary mb-2" target="_blank" href="https://sumbarprov.go.id/"><i class="fa fa-angle-right text-dark mr-2"></i>Sumbarprov.go.id</a>
                    <a class="text-secondary mb-2" target="_blank" href="https://ppid.sumbarprov.go.id/"><i class="fa fa-angle-right text-dark mr-2"></i>PPID</a>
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
    <a href="#" class="btn btn-dark back-to-top"><i class="fa fa-angle-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo base_url() ?>assets/home_template/lib/easing/easing.min.js"></script>
    <script src="<?php echo base_url() ?>assets/home_template/lib/owlcarousel/owl.carousel.min.js"></script>

    Contact Javascript File
    <script src="<?php echo base_url() ?>assets/home_template/mail/jqBootstrapValidation.min.js"></script>
    <script src="<?php echo base_url() ?>assets/home_template/mail/contact.js"></script>

    <!-- Template Javascript -->
    <!-- <script src="<?php echo base_url() ?>assets/home_template/js/main.js"></script> -->
    <script type="text/javascript">
       function baseUrl(link = '') {
            let alamat = "<?php echo base_url(); ?>" + link;
            return alamat;
        }
    </script>
</body>

</html>