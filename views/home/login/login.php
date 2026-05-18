
<div class="container-fluid">
        <div class="container">
            <nav class="breadcrumb bg-transparent m-0 p-0">
                <a class="breadcrumb-item" href="#">Home</a>
                <a class="breadcrumb-item" href="#">Login</a>
            </nav>
        </div>
    </div>
    


    <div class="container-fluid py-3">
        <div class="container">
            <div class="bg-light py-2 px-4 mb-3">
                <h3 class="m-0">Login</h3>
            </div>
            <div class="row">
                <!-- <div class="col-md-5">
                    <div class="bg-light mb-3" style="padding: 30px;">
                        <h6 class="font-weight-bold">Get in touch</h6>
                        <p>Silahkan masukan username dan password</p>
                        <div class="d-flex align-items-center mb-3">
                            <i class="fa fa-2x fa-map-marker-alt text-primary mr-3"></i>
                            <div class="d-flex flex-column">
                                <h6 class="font-weight-bold">Our Office</h6>
                                <p class="m-0">123 Street, New York, USA</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <i class="fa fa-2x fa-envelope-open text-primary mr-3"></i>
                            <div class="d-flex flex-column">
                                <h6 class="font-weight-bold">Email Us</h6>
                                <p class="m-0">info@example.com</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="fas fa-2x fa-phone-alt text-primary mr-3"></i>
                            <div class="d-flex flex-column">
                                <h6 class="font-weight-bold">Call Us</h6>
                                <p class="m-0">+012 345 6789</p>
                            </div>
                        </div>
                    </div>
                </div> -->
                <div class="col-md-7">
                    <div class="contact-form bg-light mb-3" style="padding: 30px;">
                    <?php echo $this->session->flashdata('pesan') ?>
                        <div id="success"></div>
                        <form action="<?php echo base_url() ?>home/login/proses_login" method="post">
                           

                            <div class="control-group">
                                <h6 class="font-weight-bold">Username</h6>
                                <input type="text" class="form-control p-4" required="required" name="username" data-validation-required-message="Input Username">
                                <p class="help-block text-danger"></p>
                            </div>
                            <div class="control-group">
                                <h6 class="font-weight-bold">Password</h6>
                                <input type="password" class="form-control p-4" required="required" name="password" data-validation-required-message="Input Password">
                                <p class="help-block text-danger"></p>
                            </div>
                           
                            <div>
                                <button class="btn btn-info btn-block font-weight-semi-bold px-4"  type="submit" id="sendMessageButton">Login</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>