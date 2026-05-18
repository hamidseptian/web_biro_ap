<div class="container-fluid py-3">
        <div class="">
            <div class="row">
                <div class="col-lg-4">
                    <!-- News Detail Start -->
                    <div class="position-relative mb-3">
                        <div class="overlay position-relative bg-light">
                            <table class="table table-striped table-bordered">
                                <thead class="tabel_header">      
                                  <tr class="tabel_header">
                                    <th rowspan="2">ASISTEN PEMERINTAHAN DAN KESRA</th>
                                    <th colspan="3">Fisik</th>
                                    <th colspan="3">Keuangan</th>
                                  </tr>
                                  <tr>
                                    <th style="width:33px">T</th>
                                    <th style="width:33px">R</th>
                                    <th style="width:33px">D</th>
                                    <th style="width:33px">T</th>
                                    <th style="width:33px">R</th>
                                    <th style="width:33px">D</th>
                                  </tr>
                                </thead>
                                <tbody> 
                                    <?php 
                                    foreach ($laporan['asisten_1']  as $k_1 => $v_1) { ?>
                                        <tr>
                                            <td><?php echo $v_1['skpd'] ?></td>
                                            <td><?php echo $v_1['tf'] ?></td>
                                            <td><?php echo $v_1['rf'] ?></td>
                                            <td><?php echo $v_1['df'] ?></td>
                                            <td><?php echo $v_1['tk'] ?></td>
                                            <td><?php echo $v_1['rk'] ?></td>
                                            <td><?php echo $v_1['dk'] ?></td>
                                           
                                        </tr>
                                    <?php } ?>
                                </tbody>
                           </table>
                        </div>
                    </div>
                  
                </div>
                <div class="col-lg-4">
                    <!-- News Detail Start -->
                    <div class="position-relative mb-3">
                        <div class="overlay position-relative bg-light">
                            <table class="table table-striped table-bordered">
                                <thead class="tabel_header">      
                                  <tr class="tabel_header">
                                    <th rowspan="2">ASISTEN PEREKONOMIAN PEMBANGUNAN</th>
                                    <th colspan="3">Fisik</th>
                                    <th colspan="3">Keuangan</th>
                                  </tr>
                                  <tr>
                                    <th style="width:33px">T</th>
                                    <th style="width:33px">R</th>
                                    <th style="width:33px">D</th>
                                    <th style="width:33px">T</th>
                                    <th style="width:33px">R</th>
                                    <th style="width:33px">D</th>
                                  </tr>
                                </thead>
                                <tbody> 
                                    <?php 
                                    foreach ($laporan['asisten_2']  as $k_2 => $v_2) { ?>
                                        <tr>
                                            <td><?php echo $v_2['skpd'] ?></td>
                                            <td><?php echo $v_2['tf'] ?></td>
                                            <td><?php echo $v_2['rf'] ?></td>
                                            <td><?php echo $v_2['df'] ?></td>
                                            <td><?php echo $v_2['tk'] ?></td>
                                            <td><?php echo $v_2['rk'] ?></td>
                                            <td><?php echo $v_2['dk'] ?></td>
                                           
                                        </tr>
                                    <?php } ?>
                                </tbody>
                           </table>
                        </div>
                    </div>
                  
                </div>
                <div class="col-lg-4">
                    <!-- News Detail Start -->
                    <div class="position-relative mb-3">
                        <div class="overlay position-relative bg-light">
                            <table class="table table-striped table-bordered">
                                <thead class="tabel_header">      
                                  <tr class="tabel_header">
                                    <th rowspan="2">ASISTEN ADMINISTRASI UMUM</th>
                                    <th colspan="3">Fisik</th>
                                    <th colspan="3">Keuangan</th>
                                  </tr>
                                  <tr>
                                    <th style="width:33px">T</th>
                                    <th style="width:33px">R</th>
                                    <th style="width:33px">D</th>
                                    <th style="width:33px">T</th>
                                    <th style="width:33px">R</th>
                                    <th style="width:33px">D</th>
                                  </tr>
                                </thead>
                                <tbody> 
                                    <?php 
                                    foreach ($laporan['asisten_3']  as $k_3 => $v_3) { ?>
                                        <tr>
                                            <td><?php echo $v_3['skpd'] ?></td>
                                            <td><?php echo $v_3['tf'] ?></td>
                                            <td><?php echo $v_3['rf'] ?></td>
                                            <td><?php echo $v_3['df'] ?></td>
                                            <td><?php echo $v_3['tk'] ?></td>
                                            <td><?php echo $v_3['rk'] ?></td>
                                            <td><?php echo $v_3['dk'] ?></td>
                                           
                                        </tr>
                                    <?php } ?>
                                </tbody>
                           </table>
                        </div>
                    </div>
                  
                </div>

             
            </div>
        </div>
    </div>