
                    <div class="owl-carousel owl-carousel-2 carousel-item-1 position-relative mb-3 mb-lg-0" style="margin-top:-24px">
                    	     <div class="position-relative overflow-hidden" style="height: 700px;">
                            <img class="img-fluid h-100" src="<?php echo base_url() ?>assets/gambar/homepage.jpg" style="object-fit: cover;">
                            <div class="overlay" style="align-items: 	center;">
                                <div class="mb-1"style="margin-top:-100px">
                                    <a class="text-white" href="" style="text-decoration:none">Selamat datang di </a>
                                </div>
                                <center>	
	                                <a class="h2 m-0 text-white font-weight-bold" href="" style="text-decoration:none">BIRO ADMINISTRASI PEMBANGUNAN<br>	SEKRETARIAT DAERAH PROVINSI SUMATERA BARAT</a>
                                </center>
                                <br>
                            </div>
                        </div>
                    	<?php foreach ($berita as $k => $v) { ?>
                      		 <div class="position-relative overflow-hidden" style="height: 700px;">
                            <img class="img-fluid h-100" src="<?php echo base_url() ?>file/berita/<?php echo $v['gambar_berita'] ?>" style="object-fit: cover;">
                            <div class="overlay">
                                <div class="mb-1">
                                    <a class="text-white" href=""><?php echo $v['kategori'] ?></a>
                                    <!-- <span class="px-2 text-white">/</span>
                                    <a class="text-white" href="">January 01, 2045</a> -->
                                </div>
                                <a class="h2 m-0 text-white font-weight-bold" href="<?php echo base_url() ?>home/home/baca_berita/<?php echo bap_crypt($v['id_berita']).'/'.$v['slug_berita'] ?>" style="text-decoration:none">
<?php echo $v['judul_berita'] ?></a>
                            </div>
                        </div>
                    	<?php } ?>
                   
                    </div>
            

            <br>	


            <div class="container-fluid py-3">
        <div class="container">
                    <div class="align-items-center bg-light px-3" style="padding:10px">

Assalamualaikum  Warahmatullahi  Wabarakatuh <br>

Salam Sejahtera bagi kita semua <br>

Puji syukur kami panjatkan kepada Tuhan Yang Maha Esa, Karena Biro Administrasi Pembangunan Sekretariat Daerah Provinsi Sumatera Barat telah dapat membangun dan mengembangkan Website resmi Biro Administrasi Pembangunan Sekretariat Daerah Provinsi Sumatera Barat  dengan Alamat Situs Website http://www.biroadmpembangunan.sumbarprov.go.id. <br>Pembangunan website ini dilakukan dalam rangka upaya peningkatan dan percepatan pelayanan informasi kepada masyarakat luas yang merupakan bagian dari implementasi E-Goverment guna mewujudkan Good Governance dan Clean Goverment di lingkungan Pemerintah Provinsi Sumatera Barat. Salah satu wujud dari penyelenggaraan pemerintah yang berbasis elektronik atau E-Goverment adalah dengan memanfaatkan layanan Website sesuai dengan Instruksi Presiden No. 3 Tahun 2003 tentang Kebijakan dan Strategi Nasional Pembanguan E-Goverment.


                     

                    </div>
              
        </div>
    </div>


    <?php if (count($berita)>0) { ?>
            
    <div class="container-fluid py-3">
        <div class="container">
            <div class="row">
            	<div class="col-lg-12">
                    <div class="d-flex align-items-center justify-content-between bg-light py-2 px-4 mb-3">
                        <h3 class="m-0">Berita Terkini</h3>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="owl-carousel owl-carousel-2 carousel-item-1 position-relative mb-3 mb-lg-0">
                    	<?php foreach ($berita as $k => $v) { ?>
                        <div class="position-relative overflow-hidden" style="height: 435px;">
                            <img class="img-fluid h-100" src="<?php echo base_url() ?>file/berita/<?php echo $v['gambar_berita'] ?>" style="object-fit: cover;">
                            <div class="overlay">
                                <div class="mb-1">
                                    <a class="text-white" href="" style="text-decoration:none"><?php echo $v['kategori'] ?></a>
                                    <!-- <span class="px-2 text-white">/</span>
                                    <a class="text-white" href="">January 01, 2045</a> -->
                                </div>
                                <a class="h4 m-0 text-white font-weight-bold" href="<?php echo base_url() ?>home/home/baca_berita/<?php echo bap_crypt($v['id_berita']).'/'.$v['slug_berita'] ?>" style="text-decoration:none">
<?php echo $v['judul_berita'] ?></a>
                            </div>
                        </div>
                    <?php } ?>
                    </div>
                </div>
                <div class="col-lg-4">

                    <div class="d-flex align-items-center justify-content-between bg-light py-2 px-4 mb-3">
                        <a class="text-secondary font-weight-medium text-decoration-none" href="">Terbaru</a>
                    </div>
                    <?php foreach ($berita_lainnya as $k => $v) { ?>
                     <div class="d-flex mb-3">
                            <img src="<?php echo base_url() ?>file/berita/<?php echo $v['gambar_berita'] ?>" style="width: 100px; height: 100px; object-fit: cover;">
                            <div class="w-100 d-flex flex-column justify-content-center bg-light px-3" style="height: 100px;">
                                <div class="mb-1" style="font-size: 13px;">
                                    <a href="<?php echo base_url() ?>home/home/baca_berita/<?php echo bap_crypt($v['id_berita']).'/'.$v['slug_berita'] ?>"><?php echo $v['kategori'] ?></a>
                                    <span class="px-1">/</span>
                                    <span><?php echo show_tanggal($v['tgl_berita']) ?></span>
                                </div>
                                <a class="h6 m-0" href="<?php echo base_url() ?>home/home/baca_berita/<?php echo bap_crypt($v['id_berita']).'/'.$v['slug_berita'] ?>" ><?php echo substr($v['judul_berita'], 0,40) ?>...</a>
                            </div>
                        </div>
                    <?php } ?>
                   
                </div>
            </div>
        </div>
    </div>
<?php }



if (count($galeri)>0) { ?>


    <div class="container-fluid py-3">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between bg-light py-2 px-4 mb-3">
                <h3 class="m-0">Galeri</h3>
                <a class="text-secondary font-weight-medium text-decoration-none" href="">Lihat Semua</a>
            </div>
            <div class="owl-carousel owl-carousel-2 carousel-item-3 position-relative">
            	<?php foreach ($galeri as $k => $v) { ?>
                <div class="position-relative overflow-hidden" style="height: 300px;">
                    <img class="img-fluid w-100 h-100" src="<?php echo base_url() ?>file/galeri/<?php echo $v['thumbnail'] ?>" style="object-fit: cover;">
                    <div class="overlay">
                        <a class="h5 m-0 text-white" href="<?php echo base_url('home/galeri/album/'.bap_crypt($v['id_galeri'])) ?>" style="text-decoration:none"><?php echo $v['nama_album'] ?></a>
                        <!-- <div class="mb-1" style="font-size: 13px;">
                            <a class="text-white" href="">Technology</a>
                            <span class="px-1 text-white">/</span>
                            <a class="text-white" href="">January 01, 2045</a>
                        </div> -->
                    </div>
                </div>
            <?php } ?>
                
            </div>
        </div>
    </div>

    <?php } ?>

<?php if ($this->input->get('auto_survey')=='show') { ?>
    <script type="text/javascript">
        $(document).ready(function(){
            $('#modal_survei').modal('show');
        })
    </script>
    <?php } ?>