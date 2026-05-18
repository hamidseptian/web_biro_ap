<link href="<?php echo base_url() ?>assets/lightbox2/dist/css/lightbox.css" rel="stylesheet" />

<script src="<?php echo base_url() ?>assets/lightbox2/src/js/lightbox.js"></script>
<div class="container-fluid">
        <div class="container">
            <nav class="breadcrumb bg-transparent m-0 p-0">
                <a class="breadcrumb-item" href="#">Home</a>
                <a class="breadcrumb-item" href="#">Data Pegawai</a>
            </nav>
        </div>
    </div>

    <div class="container-fluid py-3">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="d-flex align-items-center justify-content-between bg-light py-2 px-4 mb-3">
                        <h3 class="m-0">Data Pegawai Pada Biro Administrasi Pembangunan</h3>
                    </div>
                </div>

                <div class="col-lg-12">
                    <div class="row mb-3">
                       
                           <?php    foreach ($pegawai as $k => $v) { 
                           if ($v['foto']=='') {
                                $foto = base_url()."assets/gambar/user.webp";
                            }else{
                                $foto = base_url()."file/pegawai/".$v['foto'];

                            } ?>
                        <div class="col-lg-4">
                            <div class="d-flex mb-3">
                                <a href="<?php echo $foto ?>" data-lightbox="image-1" data-title="<?php echo $v['nama'] ?>">
                                <img src="<?php echo $foto ?>" style="width: 120px; height: 130px; object-fit: cover;">
                            </a>
                                <div class="w-100 d-flex flex-column justify-content-center bg-light px-3" style="height: 130px;">
                                    <a class="text-secondary" href="javascript:void(0)"  data-bs-toggle="modal" data-original-title="test" data-bs-target="#detail_pegawai" onclick="detail_pegawai('<?php echo $v['id_pegawai'] ?>')"><b><?php echo $v['nama'] ?></b></a>
                                    <div class="mb-1" style="font-size: 13px ; overflow-x:scroll">
                                     
                                        <span  style="color:blue"><?php echo $v['jabatan'] ?></span>
                                        <br>
                                        <span>
                                            
                                        <?php 
                                        if ($v['bagian']=='') {
                                            # code...
                                        }else{
                                            echo "Bagian ".bagian($v['bagian']);
                                        }
                                         ?>
                                        </span>
                                       
                                        <br>      
                                    </div>
                                </div>
                            </div>
                        </div>
                           <?php    } ?>
                        
                    </div>
                    
             
                            <?php 
    echo $this->pagination->create_links();
    ?>
                 

 <div class="modal fade" id="detail_pegawai" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                      <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                         <form action="<?php echo base_url() ?>home/home/simpan_ulasan" method="post">
                            
                          <div class="modal-header" id="title">

                          </div>
                          <div class="modal-body">
                            <div class="row">
                                <div class="col-md-5" id="foto">
                                    
                                </div>
                                <div class="col-md-7">
                                   <table class="table">
                                       <tr>
                                           <td>NIP</td>
                                           <td id="nip"></td>
                                       </tr>
                                       <tr>
                                           <td>Nama</td>
                                           <td id="nama"></td>
                                       </tr>
                                       <tr>
                                           <td>Jabatan</td>
                                           <td id="jabatan"></td>
                                       </tr>
                                       <tr>
                                           <td>Pangkat / Golongan</td>
                                           <td id="gol"></td>
                                       </tr>
                                       <tr>
                                           <td>Bagian</td>
                                           <td id="bagian"></td>
                                       </tr>
                                   </table>
                                </div>
                                
                            </div>
                          </div>
                          <div class="modal-footer">
                            <button class="btn btn-primary btn-sm" type="button" data-bs-dismiss="modal">Close</button>
                          </div>
                         </form>
                        </div>
                      </div>
                    </div>
                </div>
                
              
            </div>
        </div>
    </div>


<script type="text/javascript">
    function detail_pegawai(id_pegawai){
        $.ajax(
                        {
                            url     : baseUrl('/user/admin/pegawai/detail_pegawai/' + id_pegawai),
                            dataType: 'JSON',
                            type    : 'POST',
                            data    : { 
                                id_pegawai : id_pegawai,
                                
                            },
                            success : function(data)
                            {
                                console.log(data.foto);
                               $('#nip').html(data.nip);
                               $('#nama').html(data.nama);
                               $('#title').html(data.nama);
                               $('#jabatan').html(data.jabatan);
                               $('#gol').html(data.gol);
                               $('#bagian').html(data.bagian);
                               $('#foto').html('<img src="'+data.foto+'" width="100%">');
                            },
                            error : function(){
                                alert(0);
                            }
                        });
    }
</script>