<?php include("header.php") ?>

<style>
	.im_i{
		box-shadow: 0px 0px 10px 0px gray;
		padding: 7px;
		border-radius: 10px;
		background-color: #ff9136;
	}
	.im_i :hover{
		background-color: lightgray;
	}
</style>


<section class="page-title centred bg-color-1">
	<div class="pattern-layer">
		<div class="pattern-1" style="background-image: url(assets/images/shape/shape-70.html);"></div>
		<div class="pattern-2" style="background-image: url(assets/images/shape/shape-71.html);"></div>
	</div>
	<div class="auto-container">
		<div class="content-box">
			<div class="title">
				<h1> AMBULANCE SERVICE (24/7)  </h1>
			</div>
			<ul class="bread-crumb clearfix">
				<li><a href="index.php">Home</a></li>
				<li> AMBULANCE SERVICE (24/7) </li>
			</ul>
		</div>
	</div>
</section>


<section>
	<div class="container" style="padding-top:30px;">
		<div class="row">
			<div class="col-md-6" style="padding-top:60px;">
				<h2 class="therapy"><u>NARMAL AMBULANCE</u></h2>
				<p class="p_also">A 24/7 ambulance service provides emergency medical response and transportation around the clock, ensuring that medical assistance is available at any time of day or night. To provide rapid medical response, immediate care, and transportation to healthcare facilities in emergencies. </p>	
			</div>
			<div class="col-md-6">
				<div class="im_i">
					<img src="assets/images/ab1.jpg" style="height:300px; width:100%; padding:10px; border-radius:20px;">
				</div>
			</div>
		</div>
	</div>
</section>


<section>
	<div class="container" style="padding-top:30px;">
		<div class="row">
			<div class="col-md-6" style="padding-top:60px;">
				<h2 class="therapy"><u>Cardiac Ambulance</u></h2>
				<p class="p_also">A 24/7 ambulance service provides emergency medical response and transportation around the clock, ensuring that medical assistance is available at any time of day or night. To provide rapid medical response, immediate care, and transportation to healthcare facilities in emergencies. </p>	
			</div>
			<div class="col-md-6">
				<div class="im_i">
					<img src="assets/images/abl.webp" style="height:300px; width:100%; padding:10px; border-radius:20px;">
				</div>
			</div>
		</div>
	</div>
</section>



<section style="padding-bottom:50px;">
	<div class="container" style="padding-top:30px;">
		<div class="row">
			<div class="col-md-6" style="padding-top:60px;">
				<h2 class="therapy"><u>Air Ambulance</u></h2>
				<p class="p_also">A 24/7 ambulance service provides emergency medical response and transportation around the clock, ensuring that medical assistance is available at any time of day or night. To provide rapid medical response, immediate care, and transportation to healthcare facilities in emergencies. </p>	
			</div>
			<div class="col-md-6">
				<div class="im_i">
					<img src="assets/images/ab3.jpg" style="height:300px; width:100%; padding:10px; border-radius:20px;">
				</div>
			</div>
		</div>
	</div>
</section>

		<!-- ============================================================== -->

<section class="contact-section" style="background-color:#ffe3ca;">
	<div class="auto-container">
		<div class="row clearfix" >
			<div class="col-lg-6 col-md-12 col-sm-12 form-column">
				<div class="form-inner">
					<div class="sec-title">                       
						<h2>Appointment Now</h2>
					</div>
					<form method="post" action="https://dr.dxgiexdemo.com/savecontact" id="contact-form" class="default-form">
						<input type="hidden" name="_token" value="b3W2sFxCqXKAlkGzE0RiG5BzPUZ1B7wYWyWivg9A">
						<div class="row clearfix">
							<div class="col-lg-6 col-md-6 col-sm-12 form-group">
								<input type="text" name="name" id="name" placeholder="Enter Your name" required="">
								<input type="hidden" name="hiddenField" id="hiddenField" value="hiddenValue">
							</div>
							<div class="col-lg-6 col-md-6 col-sm-12 form-group">
								<input type="email" name="email" id="email" placeholder="Enter Your email" required="">
								<input type="hidden" name="hiddenField" id="hiddenField" value="hiddenValue">
							</div>
							<div class="col-lg-6 col-md-12 col-sm-12 form-group">
								<input type="text" name="phone" id="phone" required="" placeholder="Enter Your Phone number">
								<input type="hidden" name="hiddenField" id="hiddenField" value="hiddenValue">
							</div>
							<div class="col-lg-6 col-md-12 col-sm-12 form-group">
								<input type="text" name="Address" id="Address" required="" placeholder="Enter Your Address ">
								<input type="hidden" name="hiddenField" id="hiddenField" value="hiddenValue">
							</div>
							<div class="col-lg-12 col-md-12 col-sm-12 form-group">
								<textarea name="message" id="message" placeholder="Enter Your Message"></textarea>
								<input type="hidden" name="hiddenField" id="hiddenField" value="hiddenValue">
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

