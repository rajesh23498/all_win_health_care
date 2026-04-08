<?php include("header.php") ?>
<style>
	@media only screen and (max-width: 600px) {
  .he{
  	width: 355px !important;
  	margin-left: -29px;
  }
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
				<h1>Blog details</h1>
			</div>
			<ul class="bread-crumb clearfix">
				<li><a href="index.html">Home</a></li>
				<li>Blog details</li>
			</ul>
		</div>
	</div>
</section>
<section class="doctor-details" style="background: #f7f7f5">
	<div class="auto-container ">
		<div class="row clearfix ">
			<div class="col-lg-8 col-md-12 col-sm-12 content-side ">
				<div class="row clearfix">
				<div class="col-lg-12 col-md-12 col-sm-4 team-block">
					<div class="team-block-two wow fadeInUp animated animated" data-wow-delay="00ms" data-wow-duration="1500ms">
						<div class="inner-box he">
							<div class="pattern" style="background-image: url('public/front_pro/assets/images/shape/shape-43.png'); ">
							</div>
							<figure class="image-box">
								<img src="public/case/xx.png" alt="" style="height:auto;">
							</figure>
							<div class="lower-content">
								<div class="row pb-2">
									<div class="col-sm-4 hello">11/07/2024</div>
									<div class="col-sm-4 hello"><strong>By</strong> Admin</div>
									<div class="col-sm-4 hello">Demo Category</div>
								</div>
								<h3 class="pt-2 pb-3"><a href="blog_detail.php">Unsure About Wearing Face Mask? Here’s How and Why</a></h3>
								<p>It’s normal to feel anxiety, worry and grief any time you’re diagnosed with a medical condition – and that’s certainly true if you test positive for COVID-19, or are presumed to be positive. If your symptoms aren’t severe and you can recover at home, this will involve home isolation until it’s safe for you to be near others without potentially spreading the infection.</p><br>

								<p>Isolation protects others from getting sick – but for the person who is sick, it might seem like one more thing on top of an already stressful situation. “Stress negatively affects your body, so while you rest up and work on recovering physically, it’s important to keep your mental health in check, too,” says psychiatrist Amit Anand, MD.</p><br>

								<p>Here are some ways to keep anxiety and sadness from the creeping in while you recover from COVID-19:</p><br>
								<p>Focus on what you can know and control</p>
								<p>You may not know how you got infected, or how long it will take to recover. Instead of focusing your energy on regret or what ifs, double down on what you can do. Your job now is to take care of yourself, get well and avoid spreading the infection to anyone else.</p>
							</div>
						</div>
					</div>
				</div>
				

			</div>
			</div>
			<div class="col-lg-4 col-md-12 col-sm-12 sidebar-side">
				<div class="doctors-sidebar">
					<div class="form-widget">
						<div class="form-title">
							<h3>Recent Posts</h3>
						</div>

						<div class="form-inner">
							<!-- <div class="appointment-time">
								<p>Consultation Fee :   ₹<span id="consultation_fees">250</span></p>
								<input type="hidden" name="doctor_id" id="doctor_id" value="1">
								<input type="hidden" name="consultation_fees" value="250">
								<div class="form-group">
									<input type="text" name="date"  id="date" value="07/02/2024" id="datepicker" onchange="slotdivchange(this.value)">
									<i class="fas fa-calendar-alt"></i>
								</div>
								<div class="custom-slot-design-box">
									<ul id="slotdiv">
									</ul>
								</div>
							</div> -->
							<div class="choose-service">
								<p><a href="">It’s normal to feel anxiety, worry and grief any  time you’re diagnosed with   </a></p>
								<p><a href="">Isolation protects others from getting sick – but for the person who is sick  </a></p>
								<p><a href="">your symptoms aren’t severe and you can  </a></p>
								<p><a href="">while you rest up and work on recovering physically, it’s important to keep your mental health  </a></p>
								<p><a href="">while you rest up and work on recovering physically, it’s important.  </a></p>

								<div id="stripe_div" style="display:none;">
									<form action="https://dr.dxgiexdemo.com/makeappointment" method="post" id="stripe-form">
										<input type="hidden" name="_token" value="b3W2sFxCqXKAlkGzE0RiG5BzPUZ1B7wYWyWivg9A">
										<input type="hidden" name="phone_no" id="phone_no_2">
										<input type="hidden" name="date" id="date_2">
										<input type="hidden" name="slot" id="slot_2">
										<input type="hidden" name="message" id="message_2">
										<input type="hidden" name="payment_type" value="stripe">
										<input type="hidden" name="doctor_id" id="doctor_id" value="1">
										<input type="hidden" name="consultation_fees" value="250">
										<script
										src="../../checkout.stripe.com/checkout.js" class="stripe-button"
										data-key="pk_test_yFUNiYsEESF7QBY0jcZoYK9j00yHumvXho"
										data-amount=""
										data-id="stripid"
										data-name="Appointment Book System"
										data-label="Book Appointment"
										data-description=""
										data-image="../public/image_web/464813.png"
										data-locale="auto">
									</script>
								</form> 
							</div>  

							<div id="cod_div" style="display:none;">
								<form action="https://dr.dxgiexdemo.com/makeappointment" method="post" id="payment-form">
									<input type="hidden" name="_token" value="b3W2sFxCqXKAlkGzE0RiG5BzPUZ1B7wYWyWivg9A">
									<input type="hidden" name="doctor_id" id="doctor_id" value="1">
									<input type="hidden" name="consultation_fees" value="250">
									<input type="hidden" name="phone_no" id="phone_no_3">
									<input type="hidden" name="date" id="date_3">
									<input type="hidden" name="slot" id="slot_3">
									<input type="hidden" name="message" id="message_3">
									<input type="hidden" name="payment_type" value="cod">
									<div class="bt-drop-in-wrapper">
										<div id="bt-dropin"></div>
									</div>
									<input id="nonce" name="payment_method_nonce" type="hidden" />
									<div class="btn-box" id="btnappointment">
										<button type="button" class="theme-btn-one" onclick="pleaselogin()">Book Appointment<i class="icon-Arrow-Right"></i></button>
									</div>
								</form> 
							</div>

							<div id="rave_div" style="display:none;">
								<form action="https://dr.dxgiexdemo.com/makeappointment" method="post" id="payment-form">
									<input type="hidden" name="_token" value="b3W2sFxCqXKAlkGzE0RiG5BzPUZ1B7wYWyWivg9A">
									<input type="hidden" name="doctor_id" id="doctor_id" value="1">
									<input type="hidden" name="consultation_fees" value="250">
									<input type="hidden" name="phone_no" id="phone_no_4">
									<input type="hidden" name="date" id="date_4">
									<input type="hidden" name="slot" id="slot_4">
									<input type="hidden" name="message" id="message_4">
									<input type="hidden" name="payment_type" value="Flutterwave">
									<div class="bt-drop-in-wrapper">
										<div id="bt-dropin"></div>
									</div>
									<input id="nonce" name="payment_method_nonce" type="hidden" />
									<div class="btn-box" id="btnappointment">
										<button type="button" class="theme-btn-one" onclick="pleaselogin()">Book Appointment<i class="icon-Arrow-Right"></i></button>
									</div>
								</form> 
							</div>

							<div id="paytm_div" style="display:none;">
								<form action="https://dr.dxgiexdemo.com/makeappointment" method="post" id="payment-form">
									<input type="hidden" name="_token" value="b3W2sFxCqXKAlkGzE0RiG5BzPUZ1B7wYWyWivg9A">
									<input type="hidden" name="doctor_id" id="doctor_id" value="1">
									<input type="hidden" name="consultation_fees" value="250">
									<input type="hidden" name="phone_no" id="phone_no_5">
									<input type="hidden" name="date" id="date_5">
									<input type="hidden" name="slot" id="slot_5">
									<input type="hidden" name="message" id="message_5">
									<input type="hidden" name="payment_type" value="Paytm">
									<div class="bt-drop-in-wrapper">
										<div id="bt-dropin"></div>
									</div>
									<input id="nonce" name="payment_method_nonce" type="hidden" />
									<div class="btn-box" id="btnappointment">
										<button type="button" class="theme-btn-one" onclick="pleaselogin()">Book Appointment<i class="icon-Arrow-Right"></i></button>
									</div>
								</form> 
							</div>

							<div id="razorpay_div" style="display:none;">
								<form action="https://dr.dxgiexdemo.com/makeappointment" method="post" id="payment-form">
									<input type="hidden" name="_token" value="b3W2sFxCqXKAlkGzE0RiG5BzPUZ1B7wYWyWivg9A">
									<input type="hidden" name="doctor_id" id="doctor_id" value="1">
									<input type="hidden" name="consultation_fees" value="250">
									<input type="hidden" name="phone_no" id="phone_no_6">
									<input type="hidden" name="date" id="date_6">
									<input type="hidden" name="slot" id="slot_6">
									<input type="hidden" name="message" id="message_6">
									<input type="hidden" name="type"  value="1">

									<input type="hidden" name="payment_type" value="Razorpay">
									<div class="bt-drop-in-wrapper">
										<div id="bt-dropin"></div>
									</div>
									<input id="nonce" name="payment_method_nonce" type="hidden" />
									<button type="button" class="theme-btn-one" onclick="pleaselogin()">Book Appointment<i class="icon-Arrow-Right"></i></button>
								</form> 
							</div>

							<div id="paystack_div" style="display:none;">
								<form action="https://dr.dxgiexdemo.com/makeappointment" method="post" id="payment-form">
									<input type="hidden" name="_token" value="b3W2sFxCqXKAlkGzE0RiG5BzPUZ1B7wYWyWivg9A">
									<input type="hidden" name="doctor_id" id="doctor_id" value="1">
									<input type="hidden" name="consultation_fees" value="250">
									<input type="hidden" name="phone_no" id="phone_no_7">
									<input type="hidden" name="date" id="date_7">
									<input type="hidden" name="slot" id="slot_7">
									<input type="hidden" name="message" id="message_7">
									<input type="hidden" name="payment_type" value="Paystack">
									<div class="bt-drop-in-wrapper">
										<div id="bt-dropin"></div>
									</div>
									<input id="nonce" name="payment_method_nonce" type="hidden" />
									<div class="btn-box" id="btnappointment">
										<button type="button" class="theme-btn-one" onclick="pleaselogin()">Book Appointment<i class="icon-Arrow-Right"></i></button>
									</div>
								</form> 
							</div>

						</div>
					</div>               
				</div>
			</div>
		</div>
	</div>
</div>
</section>


<?php include("footer.php") ?>