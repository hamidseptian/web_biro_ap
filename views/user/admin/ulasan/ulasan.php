
<?php   
$date  = date("Y-m-d"); // Mendapatkan tanggal sekarang
$waktu = time(); //
$timeinsert = date("Y-m-d H:i:s");
  // Cek berdasarkan IP, apakah user sudah pernah mengakses hari ini

// Kalau belum ada, simpan data user tersebut ke database

$pengunjunghariini  = $this->db->query("SELECT * FROM visitor WHERE date='".$date."' GROUP BY ip")->num_rows(); // Hitung jumlah pengunjung
$dbpengunjung = $this->db->query("SELECT COUNT(hits) as hits FROM visitor")->row(); 
$totalpengunjung = isset($dbpengunjung->hits)?($dbpengunjung->hits):0; // hitung total pengunjung
$bataswaktu = time() - 300;
$pengunjungonline  = $this->db->query("SELECT * FROM visitor WHERE online > '".$bataswaktu."'")->num_rows(); // hitung pengunjung online
  


   ?>



          <!-- Container-fluid starts-->
          <div class="container-fluid">
            <div>
              <div class="row product-page-main p-0">
                <div class="col-xl-4 xl-100 box-col-6">
                  <div class="card">
                    <div class="card-body">
                      <div class="product-page-details">
                        <h3>Statistika Pengunjung</h3>
                      </div>
                      
                     <hr>
                      <div>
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
                  </div>

                   <div class="card">
                    <div class="card-body">
                      <div class="product-page-details">
                        <h3>Survei Website</h3>
                      </div>
                      
                     <hr>
                     <div id="container"></div>

                      <div>
                          <table class="table">
                      <tr> 
                         <td>Sangat Puas</td>
                         <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                         <td><?php echo $ulasan['sangat_puas'] ?></td>
                      </tr>
                      <tr>
                         <td>Puas</td> 
                         <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                         <td><?php echo $ulasan['puas'] ?></td>
                      </tr>
                      <tr>
                         <td>Tidak Puas</td>
                         <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                         <td><?php echo $ulasan['tidak_puas'] ?></td>
                      </tr>
                      <tr>
                         <td>Total Ulasan</td>
                         <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                         <td><?php echo $ulasan['total'] ?></td>
                      </tr>
                      </table>
                      </div>
                     
                    </div>
                  </div>


                </div>
               
                <div class="col-xl-8 xl-100 box-col-6">
                  <div class="card">
                    <div class="card-body">
                      <div class="product-page-details">
                        <h3>Masukan Pengunjung</h3>
                      </div>
                      
                     <hr>
                      <div>

                          <table class="table" id="data_sipedal">
                     		<thead>
                         <tr>
                          <td>No</td>
                          <td>Jenis Masukan</td>
                          <td>Isi Masukan</td>
                        </tr> 
                        </thead>
                     		<?php foreach ($masukan as $k => $v) { ?>
                     			<tr>
                     				<td><?php echo $k+1 ?></td>
                     				<td><?php echo $v['masukan'] ?></td>
                     				<td><?php echo $v['isi_masukan'] ?></td>
                     			</tr>
                     		<?php } ?>
	                      </table>
                      </div>
                     
                    </div>
                  </div>
                </div>

                
              </div>
            </div>
           
          </div>


          <script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/export-data.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>



<script type="text/javascript" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>



<script type="text/javascript">

  $(document).ready( function () {
    $('#data_sipedal').DataTable();
} );
	// Data retrieved from https://netmarketshare.com/
// Radialize the colors
Highcharts.setOptions({
    colors: Highcharts.map(Highcharts.getOptions().colors, function (color) {
        return {
            radialGradient: {
                cx: 0.5,
                cy: 0.3,
                r: 0.7
            },
            stops: [
                [0, color],
                [1, Highcharts.color(color).brighten(-0.3).get('rgb')] // darken
            ]
        };
    })
});

// Build the chart
Highcharts.chart('container', {
    chart: {
        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false,
        type: 'pie'
    },
    title: {
        text: '',
        align: 'left'
    },
    tooltip: {
        pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
    },
    accessibility: {
        point: {
            valueSuffix: '%'
        }
    },
    plotOptions: {
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
                enabled: true,
                format: '<b>{point.name}</b>: {point.percentage:.2f}%',
                connectorColor: 'silver'
            }
        }
    },
    series: [{
        name: 'Share',
        data: [
            { name: 'Sangat Puas', y: <?php echo $persentasi['sangat_puas'] ?> },
            { name: 'Puas', y: <?php echo $persentasi['puas'] ?> },
            { name: 'Tidak Puas', y: <?php echo $persentasi['tidak_puas'] ?> }
        ]
    }]
});

</script>