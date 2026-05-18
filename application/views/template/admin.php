<?php 
if ($this->session->userdata('login')!=true) {
  // redirect('/');
}



$hak_akses = $this->session->userdata('hak_akses');

 ?><!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Cuba admin is super flexible, powerful, clean &amp; modern responsive bootstrap 5 admin template with unlimited possibilities.">
    <meta name="keywords" content="admin template, Cuba admin template, dashboard template, flat admin template, responsive admin template, web app">
    <meta name="author" content="pixelstrap">
    <link rel="icon" href="<?php echo base_url() ?>assets/user_template/assets/images/favicon.png" type="image/x-icon">
    <link rel="shortcut icon" href="<?php echo base_url() ?>assets/gambar/logo_sumbar.png" type="image/x-icon">
    <title>Admin - Biro Administrasi Pembangunan</title>
    <!-- Google font-->
    <link href="https://fonts.googleapis.com/css?family=Rubik:400,400i,500,500i,700,700i&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,300i,400,400i,500,500i,700,700i,900&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>assets/user_template/assets/css/font-awesome.css">
    <!-- ico-font-->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>assets/user_template/assets/css/vendors/icofont.css">
    <!-- Themify icon-->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>assets/user_template/assets/css/vendors/themify.css">
    <!-- Flag icon-->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>assets/user_template/assets/css/vendors/flag-icon.css">
    <!-- Feather icon-->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>assets/user_template/assets/css/vendors/feather-icon.css">
    <!-- Plugins css start-->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>assets/user_template/assets/css/vendors/scrollbar.css">
    <!-- Plugins css Ends-->
    <!-- Bootstrap css-->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>assets/user_template/assets/css/vendors/bootstrap.css">


    <link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>assets/user_template/assets/css/vendors/datatables.css">

    <link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>assets/user_template/assets/css/vendors/select2.css">
    
    

    <script src="<?php echo base_url() ?>assets/sweetalert/dist/sweetalert2.min.js"></script>
<link rel="stylesheet" href="<?php echo base_url() ?>assets/sweetalert/dist/sweetalert2.min.css">


    <!-- App css-->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>assets/user_template/assets/css/style.css">
    <link id="color" rel="stylesheet" href="<?php echo base_url() ?>assets/user_template/assets/css/color-1.css" media="screen">
    <!-- Responsive css-->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>assets/user_template/assets/css/responsive.css">

    <script src="<?php echo base_url() ?>assets/js/jquery.js"></script>
  </head>
  <body>
    <!-- tap on top starts-->
    <div class="tap-top"><i data-feather="chevrons-up"></i></div>
    <!-- tap on tap ends-->
    <!-- page-wrapper Start-->
    <div class="page-wrapper compact-wrapper" id="pageWrapper">
      <!-- Page Header Start-->
      <div class="page-header">
        <div class="header-wrapper row m-0">
          <form class="form-inline search-full col" action="#" method="get">
            <div class="form-group w-100">
              <div class="Typeahead Typeahead--twitterUsers">
                <div class="u-posRelative">
                  <input class="demo-input Typeahead-input form-control-plaintext w-100" type="text" placeholder="Search Cuba .." name="q" title="" autofocus>
                  <div class="spinner-border Typeahead-spinner" role="status"><span class="sr-only">Loading...</span></div><i class="close-search" data-feather="x"></i>
                </div>
                <div class="Typeahead-menu"></div>
              </div>
            </div>
          </form>
          <div class="header-logo-wrapper col-auto p-0">
            <div class="logo-wrapper"><a href="<?php echo base_url() ?>"><img class="img-fluid" src="<?php echo base_url() ?>assets/user_template/assets/images/logo/logo.png" alt=""></a></div>
            <div class="toggle-sidebar"><i class="status_toggle middle sidebar-toggle" data-feather="align-center"></i></div>
          </div>
          <div class="left-header col horizontal-wrapper ps-0">
            <ul class="horizontal-menu">
              <li class="mega-menu outside"><a class="nav-link" href="#!">
                <?php 
$hari = ['','Senin','Selasa','Rabu','Kamis','Jum\'at','Sabtu','Minggu'];
 ?>
                                        <?php echo $hari[date('w')].', '.intval(date('d')).' '.bulan_global(date('n')).' '.date('Y') ?>

               
                </a>
              </li>


              <li class="level-menu outside"><a class="nav-link" href="#!"><i class="fa fa-time"></i><span id="jam"></span> :
                                            <span id="menit"></span> :
                                            <span id="detik"></span></a>
              
              </li>
              
            </ul>
          </div>
          <div class="nav-right col-8 pull-right right-header p-0">
            <ul class="nav-menus">
              
                
              <li class="onhover-dropdown">
                 <div class="media profile-media">
                  <div class="media-body"><span><?php echo $this->session->userdata('full_name') ?></span>
                    <p class="mb-0 font-roboto"><?php echo $hak_akses ?> - <?php echo $this->session->userdata('jabatan') ?> <?php echo $hak_akses ?> <i class="middle fa fa-angle-down"></i></p>
                  </div>
                </div>
                <ul class="notification-dropdown onhover-show-div">
                  <li><i data-feather="bell"></i>
                    <h6 class="f-18 mb-0"><?php echo $this->session->userdata('full_name') ?> <br> <?php echo $hak_akses ?> - <?php echo $this->session->userdata('jabatan') ?> <br>  </h6>
                  </li>
                  <li>
                   <p><?php echo bagian($this->session->userdata('bagian')) ?></p>
                  </li>
                  <li>
                    <a href="<?php echo base_url('user/admin/dashboard/edit_password') ?>">
                    <p><i class="fa fa-circle-o me-3 font-primary"> </i>Ganti Password</span></p>
                  </a>
                  </li>
                  <li>
                    <a href="<?php echo base_url('home/login/logout') ?>">
                    <p><i class="fa fa-circle-o me-3 font-danger"> </i>Log Out</span></p>
                  </a>
                  </li>
               
                  <li></li>
                </ul>
              </li>

             
            </ul>
          </div>
       
        </div>
      </div>
      <!-- Page Header Ends                              -->
      <!-- Page Body Start-->
      <div class="page-body-wrapper">
        <!-- Page Sidebar Start-->
        <div class="sidebar-wrapper">
          <div>
            <div class="logo-wrapper"><a href="<?php echo base_url('user/admin/dashboard') ?>"><img class="img-fluid for-light" src="<?php echo base_url() ?>assets/gambar/logo_biro.png" alt=""><img class="img-fluid for-dark" src="<?php echo base_url() ?>assets/user_template/assets/images/logo/logo_dark.png" alt=""></a>
              <div class="back-btn"><i class="fa fa-angle-left"></i></div>
            </div>
            <div class="logo-icon-wrapper"><a href="index.html"><img class="img-fluid" src="<?php echo base_url() ?>assets/gambar/logo_sumbar.png" alt="" width="40px"></a></div>
            <nav class="sidebar-main">
              <div class="left-arrow" id="left-arrow"><i data-feather="arrow-left"></i></div>
              <div id="sidebar-menu">
                <ul class="sidebar-links" id="simple-bar">
                  <li class="back-btn">
                   
                  </li>
                  <li class="sidebar-main-title">
                      <div>
                        <h6 class=""><?php echo $this->session->userdata('full_name') ?></h6>
                        <p class=""><?php echo $hak_akses ?> - <?php echo $this->session->userdata('jabatan') ?></p>
                        <p class=""><?php echo bagian($this->session->userdata('bagian')) ?></p>
                      </div>
                  </li>




               
                  <li class="sidebar-list">
                    <a class="sidebar-link sidebar-title" href="#"><i data-feather="home"></i>Home</a>
                    <ul class="sidebar-submenu">
                      <!-- <li><a class="lan-4" href="index.html">Default</a></li> -->
                       <li class="sidebar-list"><a class="sidebar-link sidebar-title link-nav"  href="<?php echo base_url() ?>" target="_blank">Ke Halaman Utama</span></a>
                       <li><a class="submenu-title" href="#">Profile<span class="sub-arrow"><i class="fa fa-angle-right"></i></span></a>
                        <ul class="nav-sub-childmenu submenu-content">
                          <li><a href="<?php echo base_url('user/admin/profile/visimisi_rpjmd') ?>">Visi Misi RPJMD</a></li>
                          <li><a href="<?php echo base_url('user/admin/profile/tupoksi') ?>">Tupoksi</a></li>
                          <li><a href="<?php echo base_url('user/admin/profile/struktur_organisasi') ?>">Struktur Organisasi</a></li>
                          <li><a href="<?php echo base_url('user/admin/pegawai') ?>">Data Staff</a></li>
                        </ul>
                      </li>
                     <!--   <li><a class="submenu-title" href="#" style="color:red">BAGIAN<span class="sub-arrow"><i class="fa fa-angle-right"></i></span></a>
                        <ul class="nav-sub-childmenu submenu-content">
                          <li><a href="datatable-ext-autofill.html" style="color:red">PAPPD</a></li>
                          <li><a href="datatable-ext-basic-button.html" style="color:red">PAPPW</a></li>
                          <li><a href="datatable-ext-col-reorder.html" style="color:red">PPP</a></li>
                        </ul>
                      </li> -->

                    </ul>
                  </li>

                  
                  <li class="sidebar-list"><a class="sidebar-link sidebar-title link-nav" href="<?php echo base_url('user/admin/berita') ?>" ><i data-feather="list"> </i><span >Berita</span></a></li>
                  <!-- <li class="sidebar-list"><a class="sidebar-link sidebar-title link-nav" href="search.html"><i data-feather="list"> </i><span style="color:red">Artikel</span></a></li> -->
                  <!-- <li class="sidebar-list"><a class="sidebar-link sidebar-title link-nav" href="<?php // echo base_url('user/admin/ppid') ?>"><i data-feather="list"> </i><span>PPID</span></a></li> -->
                  <li class="sidebar-list"><a class="sidebar-link sidebar-title link-nav" href="<?php echo base_url('user/admin/file') ?>"><i data-feather="list"> </i><span>File</span></a></li>
                  <li class="sidebar-list"><a class="sidebar-link sidebar-title link-nav" href="<?php echo base_url('user/admin/dokumen_publik') ?>"><i data-feather="list"> </i><span>Dokumen Publik</span></a></li>
                  <li class="sidebar-list"><a class="sidebar-link sidebar-title link-nav" href="<?php echo base_url('user/admin/galeri') ?>"><i data-feather="list"> </i><span>Galeri</span></a></li>

                   <?php if ($hak_akses=='Bagian') { ?>
                  
                    <li class="sidebar-list"><a class="sidebar-link sidebar-title link-nav" href="<?php echo base_url('user/admin/laporan_kegiatan') ?>" ><i data-feather="list"> </i><span>Laporan Kegiatan</span></a></li>
                <?php }
                elseif ($hak_akses=='Admin') { ?>
                  
                  <li class="sidebar-list"><a class="sidebar-link sidebar-title link-nav" href="<?php echo base_url('user/admin/ulasan') ?>"><i data-feather="list"> </i><span>Ulasan</span></a></li>
                <?php }
                elseif ($hak_akses=='Umum') { ?>
                  
                <?php }
                else{ ?>
                  <li class="sidebar-list"><a class="sidebar-link sidebar-title link-nav" href="<?php echo base_url('user/admin/survei') ?>"><i data-feather="list"> </i><span>Survei</span></a></li>
                  <li class="sidebar-list"><a class="sidebar-link sidebar-title link-nav" href="<?php echo base_url('user/admin/user') ?>"><i data-feather="list"> </i><span>User</span></a></li>
                  <li class="sidebar-list"><a class="sidebar-link sidebar-title link-nav" href="<?php echo base_url('user/admin/ulasan') ?>"><i data-feather="list"> </i><span>Ulasan</span></a></li>
                  <li class="sidebar-list"><a class="sidebar-link sidebar-title link-nav" href="<?php echo base_url('user/admin/kunjungan') ?>"><i data-feather="list"> </i><span>Kunjungan Tamu</span></a></li>

                <?php }
                 ?>

                 
                  <!-- <li class="sidebar-list"><a class="sidebar-link sidebar-title link-nav" href="<?php echo base_url('user/admin/user') ?>"><i data-feather="list"> </i><span style="color:red">Agenda (Diskusikan dahulu dan krjakan paling terakhir)</span></a></li> -->
                  <!-- <li class="sidebar-list"><a class="sidebar-link sidebar-title link-nav" href="contacts.html"><i data-feather="list"> </i><span>Contacts</span></a></li>
                  <li class="sidebar-list"><a class="sidebar-link sidebar-title link-nav" href="task.html"><i data-feather="check-square"> </i><span>Tasks</span></a></li>
                  <li class="sidebar-list"><a class="sidebar-link sidebar-title link-nav" href="calendar-basic.html"><i data-feather="calendar"> </i><span>Calendar</span></a></li>
                  <li class="sidebar-list"><a class="sidebar-link sidebar-title link-nav" href="social-app.html"><i data-feather="zap"> </i><span>Social App</span></a></li>
                  <li class="sidebar-list"><a class="sidebar-link sidebar-title link-nav" href="to-do.html"><i data-feather="clock"> </i><span>To-Do</span></a></li>
 -->



                 
                   
              </div>
              <div class="right-arrow" id="right-arrow"><i data-feather="arrow-right"></i></div>
            </nav>
          </div>
        </div>
        <!-- Page Sidebar Ends-->
        <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h3>
                      <?php 
                      if (isset($judul)) {
                            echo $judul;
                          }
                          else {
                            echo "Tidak ada judul";
                          } ?>
                  </h3>
                </div>
                <div class="col-6">
                  <div style="float:right">
                    
                   <?php 
                      if (isset($top_button)) {
                            echo $top_button;
                          }
                          else {
                            echo "";
                          } ?>

                  </div>

               
                </div>
              </div>
            </div>
          </div>
          <!-- Container-fluid starts-->
          <?php echo $konten ?>
          <!-- Container-fluid Ends-->
        </div>
        <!-- footer start-->
        <footer class="footer">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 footer-copyright text-center">
                <p class="mb-0">Copyright 2021 © Cuba theme by pixelstrap  </p>
              </div>
            </div>
          </div>
        </footer>
      </div>
      <div class="icon-hover-bottom p-fixed fa-fa-icon-show-div opecity-0">
        <div class="container-fluid">
          <div class="row">
            <div class="icon-popup">
              <div class="close-icon"><i class="icofont icofont-close"></i></div>
              <div class="icon-first"><i id="icon_main"></i></div>
              <div class="icon-class">
                <label class="icon-title">data-feather</label><span id="fclass1"></span>
              </div>
              <div class="icon-last icon-last">
                <label class="icon-title">Markup</label>
                <div class="form-inline">
                  <div class="form-group">
                    <input class="inp-val form-control m-r-10" id="input_copy" type="text" value="" readonly="readonly">
                    <button class="btn btn-primary notification" onclick="myFunction()">Copy text</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- latest jquery-->
    <!-- Bootstrap js-->
    <script src="<?php echo base_url() ?>assets/user_template/assets/js/bootstrap/bootstrap.bundle.min.js"></script>
    <!-- feather icon js-->
    <script src="<?php echo base_url() ?>assets/user_template/assets/js/icons/feather-icon/feather.min.js"></script>
    <script src="<?php echo base_url() ?>assets/user_template/assets/js/icons/feather-icon/feather-icon.js"></script>
    <!-- scrollbar js-->
    <script src="<?php echo base_url() ?>assets/user_template/assets/js/scrollbar/simplebar.js"></script>
    <script src="<?php echo base_url() ?>assets/user_template/assets/js/scrollbar/custom.js"></script>
    <!-- Sidebar jquery-->
    <!-- Plugins JS start-->
    <script src="<?php echo base_url() ?>assets/user_template/assets/js/sidebar-menu.js"></script>
    <script src="<?php echo base_url() ?>assets/user_template/assets/js/icons/feather-icon/feather-icon-clipart.js"></script>
    <script src="<?php echo base_url() ?>assets/user_template/assets/js/tooltip-init.js"></script>
    <!-- Plugins JS Ends-->
    <!-- Theme js-->
    <script src="<?php echo base_url() ?>assets/user_template/assets/js/script.js"></script>
    <!-- <script src="<?php echo base_url() ?>assets/user_template/assets/js/theme-customizer/customizer.js"></script> -->









    <script type="text/javascript">
         function baseUrl(link = '') {
            let alamat = "<?php echo base_url(); ?>" + link;
            return alamat;
        }


    window.setTimeout("waktu()", 1000);
 
    function waktu() {
        var waktu = new Date();
        setTimeout("waktu()", 1000);
        document.getElementById("jam").innerHTML = waktu.getHours();
        document.getElementById("menit").innerHTML = waktu.getMinutes();
        document.getElementById("detik").innerHTML = waktu.getSeconds();
    }



    </script>

    <!-- login js-->
    <!-- Plugin used-->
  </body>
</html>