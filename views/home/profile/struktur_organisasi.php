
<?php 
function pegawai($id_pegawai){
  $pegawai = CI()->db->query("SELECT * from pegawai where id_pegawai='$id_pegawai'")->row_array();
  $foto = $pegawai['foto'] =='' ? base_url()."assets/gambar/user.webp" : base_url()."file/pegawai/".$pegawai['foto'];


  $tabel_pegawai = '
                                    
                              
                                   <table class="table">
                                       <tr>
                                           <td rowspan="6" width="200px"><img src="'.$foto.'" width="100%"></td>
                                          
                                       </tr>
                                     
                                       <tr>
                                           <td>Nama</td>
                                           <td>'.$pegawai['nama'].'</td>
                                       </tr>
                                         <tr>
                                           <td>NIP</td>
                                           <td>'.$pegawai['nip'].'</td>
                                       </tr>
                                       <tr>
                                           <td>Jabatan</td>
                                           <td>'.$pegawai['jabatan'].'</td>
                                       </tr>
                                       <tr>
                                           <td>Pangkat / Golongan</td>
                                           <td>'.pangkat($pegawai['pangkat']).'('.$pegawai['pangkat'].')'.'</td>
                                       </tr>
                                       <tr>
                                           <td>Bagian</td>
                                           <td>'.@bagian($pegawai['bagian']).'</td>
                                       </tr>
                                   </table>
                              ';
  return $tabel_pegawai;
} ?>
<div class="container-fluid">
        <div class="container">
            <nav class="breadcrumb bg-transparent m-0 p-0">
                <a class="breadcrumb-item" href="#">Home</a>
                <a class="breadcrumb-item" href="#">Profile</a>
                <a class="breadcrumb-item" href="#">Struktur Organisasi</a>
            </nav>
        </div>
    </div>
    <div class="container-fluid py-3">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- News Detail Start -->
                    <div class="position-relative mb-3">
                        <div class="overlay position-relative bg-light">
                           <!-- <h3 class="mb-3">Struktur Organisasi Pada Biro Administrasi Pembangunan</h3> -->
                           <h3 class="mb-3">Profil Singkat Pejabat Struktural</h3>
                               <!-- <div style="width:100%;" id="tree"></div> -->
                               <ol>
                                 <li>
                                    <h5> Kepala Biro Administrasi Pembangunan</h5>
                               <?php echo pegawai(1); ?>
                                 </li>
                                 <li>
                                     <h5> Kepala Bagian Pengendalian Administrasi Pelaksanaan Pembangunan Wilayah </h5>
                               <!-- <?php echo pegawai(2); ?> -->
                                 </li>
                                 <li>
                                     <h5> Kepala Bagian Pelaporan Pelaksanaan Pembangunan </h5>
                               <!-- <?php echo pegawai(3); ?> -->
                                 </li>
                                 <li>
                                     <h5> Kepala Bagian Pengendalian Administrasi Pelaksanaan Pembangunan Daerah </h5>
                               <!-- <?php echo pegawai(4); ?> -->
                                                                   <table class="table">
                                       <tr>
                                           <td rowspan="6" width="200px"><img src="<?php echo base_url()."assets/ppid/pak_azmi.png"; ?>" width="100%"></td>
                                          
                                       </tr>
                                     
                                       <tr>
                                           <td>Nama</td>
                                           <td>Azmi Nur, S.Sos</td>
                                       </tr>
                                         <tr>
                                           <td>NIP</td>
                                           <td>19680819 199009 1 001</td>
                                       </tr>
                                       <tr>
                                           <td>Jabatan</td>
                                           <td>Kepala Bagian Pengendalian Administrasi Pelaksanaan Pembangunan Daerah</td>
                                       </tr>
                                       <tr>
                                           <td>Pangkat / Golongan</td>
                                           <td>Pembina Tk. I (IV/b)</td>
                                       </tr>
                                       <tr>
                                           <td>Bagian</td>
                                           <td>Pengendalian Administrasi Pelaksanaan Pembangunan Daerah</td>
                                       </tr>
                                   </table>

                                 </li>
                                 <li> 
                                  <h5> Kepala Sub Bagian Tata Usaha</h5>
                                   <?php echo pegawai(5); ?>
                                 </li>
                                 <li>
                                  <h5>Penjabat Fungsional</h5>
                                  <ol type="A">
                                    <li>Perencana Ahli Muda 
                                      <br><?php echo pegawai(6); ?>
                                      <!-- <br><?php echo pegawai(7); ?> -->
                                      <br><?php echo pegawai(10); ?>
                                     
                                    </li>
                                    <li>Analis Kebijakan Ahli Muda 
                                      <br><?php echo pegawai(8); ?>
                                      <br><?php echo pegawai(9); ?>
                                      <br><?php echo pegawai(11); ?>
                                    </li>
                                  
                                  </ol>

                                 </li>
                               </ol>
                              
                               
                        </div>
                    </div>
                    <!-- News Detail End -->

                    <!-- Comment List End -->

                    <!-- Comment Form Start -->
                  
                </div>
                <div class="clearfix"></div>

            </div>
        </div>
    </div>





<script src="<?php echo base_url() ?>assets/js/orgchart.js"></script>
<script>
//JavaScript


OrgChart.templates.cool = Object.assign({}, OrgChart.templates.ana);
OrgChart.templates.cool.defs = '<filter x="-50%" y="-50%" width="200%" height="200%" filterUnits="objectBoundingBox" id="cool-shadow"><feOffset dx="0" dy="4" in="SourceAlpha" result="shadowOffsetOuter1" /><feGaussianBlur stdDeviation="10" in="shadowOffsetOuter1" result="shadowBlurOuter1" /><feColorMatrix values="0 0 0 0 0   0 0 0 0 0   0 0 0 0 0  0 0 0 0.1 0" in="shadowBlurOuter1" type="matrix" result="shadowMatrixOuter1" /><feMerge><feMergeNode in="shadowMatrixOuter1" /><feMergeNode in="SourceGraphic" /></feMerge></filter>';

OrgChart.templates.cool.size = [410, 120];
OrgChart.templates.cool.node = '<rect filter="url(#cool-shadow)"  x="0" y="0" height="120" width="410" fill="#ffffff" stroke-width="1" stroke="#eeeeee" rx="10" ry="10"></rect><rect fill="#ffffff" x="100" y="10" width="300" height="100" rx="10" ry="10" filter="url(#cool-shadow)"></rect>'
    // + '<image  xlink:href="https://cdn.balkan.app/shared/speedometer.svg" x="110" y="65" width="32" height="32"></image>';

OrgChart.templates.cool.foto = '<clipPath id="{randId}"><rect  fill="#ffffff" stroke="#039BE5" stroke-width="5" x="10" y="10" rx="10" ry="10" width="80" height="100"></rect></clipPath><image preserveAspectRatio="xMidYMid slice" clip-path="url(#{randId})" xlink:href="{val}" x="10" y="10"  width="80" height="100"></image><rect fill="none" stroke="#F57C00" stroke-width="2" x="10" y="10" rx="10" ry="10" width="80" height="100"></rect>';

OrgChart.templates.cool.nama = '<text  style="font-size: 18px;" fill="#afafaf" x="110" y="30">{val}</text>';
OrgChart.templates.cool.jabatan = '<text  style="font-size: 14px; word-break: keep-all;background-color:red"  data-width="280" data-text-overflow="multiline"  fill="#afafaf" x="110" y="55">{val}</text>';
OrgChart.templates.cool.svg = '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" style="background-color:#F2F2F2;display:block;" width="{w}" height="{h}" viewBox="{viewBox}">{content}</svg>';


var chart;
chart = new OrgChart(document.getElementById('tree'), {
    mouseScrool: OrgChart.none,
    enableSearch: false,
    template: 'cool',
    nodeBinding: {
        nama: 'nama',
        jabatan: 'jabatan',
        foto: 'foto'
    },
    // nodeMenu: {
    //     details: { text: "Details" },
    //     edit: { text: "Edit" },
    //     add: { text: "Add" },
    //     remove: { text: "Remove" }
    // },
});

chart.load([
    pegawai(1,'',1),
    pegawai(2,1,2),
    pegawai(3,1,3),
    pegawai(4,1,4),
    pegawai(5,4,5),
]);


function pegawai(id_pegawai, pid, id){
            var output ='';
          $.ajax(
            {
              url     : '<?php echo base_url() ?>user/admin/profile/pegawai',
              dataType: 'JSON',
              type    : 'POST',
              data    : { 
                id_pegawai : id_pegawai,
                pid : pid,
                id : id,
                
              },
              async : false,
              success : function(data)
              {
                output  = data;
              },
              error : function(){
                
              }
            });
      return output ; 
}
    </script> 