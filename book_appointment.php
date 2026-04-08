
<?php include("header.php") ?>



<section class="page-title centred bg-color-1">
    <div class="pattern-layer">
        <div class="pattern-1" style="background-image: url(assets/images/shape/shape-70.html);"></div>
        <div class="pattern-2" style="background-image: url(assets/images/shape/shape-71.html);"></div>
    </div>
    <div class="auto-container">
        <div class="content-box">
            <div class="title">
                <h1>BOOK APPOINTMENT</h1>
            </div>
            <ul class="bread-crumb clearfix">
                <li><a href="index.php">Home</a></li>
                <li>BOOK APPOINTMENT</li>
            </ul>
        </div>
    </div>
</section>

<section class="contact-section" style="margin-top:100px;">
    <div class="auto-container">
        <div class="row clearfix" >
            <div class="col-lg-6 col-md-12 col-sm-12 form-column">
                <div class="form-inner">
                    <div class="sec-title">                       
                        <h2>Appointment Now</h2>
                    </div>
                    <form method="post" action="#" id="contact-form" class="default-form">
                        <input type="hidden" name="_token" value="">
                        <div class="row clearfix">
                            <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                <input type="text" name="name" id="name" placeholder="Enter Your name" required="" style="border:1px solid yellowgreen;">
                                
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                <input type="email" name="email" id="email" placeholder="Enter Your email" required="" style="border:1px solid yellowgreen;">
                                
                            </div>
                            <div class="col-lg-6 col-md-12 col-sm-12 form-group">
                                <input type="text" name="phone" id="phone" required="" placeholder="Enter Your Phone number" style="border:1px solid yellowgreen;">
                                
                            </div>
                            <div class="col-lg-6 col-md-12 col-sm-12 form-group">
                                <input type="text" name="Address" id="Address" required="" placeholder="Enter Your Address "style="border:1px solid yellowgreen;">
                               
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 form-group">
                                <textarea name="message" id="message" placeholder="Enter Your Message" style="border:1px solid yellowgreen;"></textarea>
                                
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 form-group  message-btn">
                                <button class="theme-btn-one" type="submit" name="submit-form">Send Message<i class="icon-Arrow-Right"></i></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-6 col-md-12 col-sm-12" >
                <div class="ipp_img">
                    <img src="assets/images/book1.jpg" style="border-radius:10px; box-shadow: 0px 0px 10px 0px lightgray; background:white; padding:7px;">
                </div>
            </div>               
        </div>
    </div>
</section>


<?php include("footer.php") ?>