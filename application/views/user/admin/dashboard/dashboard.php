
          <div class="container-fluid">
            <div class="email-wrap">
              <div class="row">
                <div class="col-xl-12 col-md-6 box-col-6">
                  <div class="email-left-aside">
                    <div class="card">
                      <div class="card-body">
                        <div class="email-app-sidebar">
                          <div class="media">
                            <div class="media-size-email"><img class="me-3 rounded-circle" src="../assets/images/user/user.png" alt=""></div>
                              <div class="media-body">
                                                <h6>Selamat Datang di halaman Administrator</h6>
                                                <h5><?php echo $user['nama'] ?></h5>
                                                <p><?php echo $user['jabatan'] ?></p>
                                              </div>
                          </div>










                          <hr>

                          <?php echo $this->session->flashdata('pesan') ?>





                    <div class="row" style="display:none">
                      <div class="col-xl-3 col-md-6">
                        <div class="prooduct-details-box">                                 
                          <div class="media">
                            <div class="media-body ms-3">
                              <div class="product-name">
                                <h6><a href="#">Fancy Women's Cotton</a></h6>
                              </div>
                              <div class="price d-flex"> 
                                <div class="text-muted me-2">Price</div>: 210$
                              </div>
                              <div class="avaiabilty">
                                <div class="text-success">In stock</div>
                              </div>
                              <a class="btn btn-primary btn-xs" href="#">Move to Cart</a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>






                          
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                
              </div>
            </div>
          </div>
