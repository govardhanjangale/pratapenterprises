


 

	<!-- Team -->
	<div class="section contact overlap">
		<div class="container">
			<div class="row">
			     
				<div class="col-sm-12 col-md-12">
					<h2 class="section-heading">
					Get In Touch
					</h2>
				</div>
		 
				<div class="col-sm-4 col-md-4 col-md-push-8"> 
					<div class=" download">
						<a href="{{url('/')}}/pdf/pratap-enterpeises-company-profile.pdf" target="_blank"class="btn btn-secondary btn-block btn-sidebar"><span class="fa  fa-file-pdf-o"></span> Company Brochure</a>
						
				 				</div>
					<div class="widget contact-info-sidebar">
						<div class="widget-title">
							Contact Info
						</div>
						<ul class="list-info"> 
						    <h5> Office Address:</h5>
							<li>
								<div class="info-icon">
									<span class="fa fa-map-marker"></span>
								</div>
								<div class="info-text">Shop No. 14, Ground Floor, Suryaprakash Housing Society, Survey No. 692/93, Near Poona Tyres, Gultekdi, Market Yard, Bibwewadi, Pune, Maharashtra 411037, India</div> 
							</li> 
							<h5> Company Address:</h5>
							<li>
								<div class="info-icon">
									<span class="fa fa-map-marker"></span>
								</div>
								<div class="info-text">Wai Agro Industries, Plot no.H13, Old MIDC, Maharashtra 415002</div> 
							</li>
							<li>
								<div class="info-icon">
									<span class="fa fa-phone"></span>
								</div>
								<div class="info-text">
								<a href="tel:+91 9871873507"style="color:black">+91 9871873507</a>
								</div>
							</li>
							<li>
								<div class="info-icon">
									<span class="fa fa-envelope"></span>
								</div>
								<div class="info-text"> 
								<a href="mailto:info@pratapenterprises.co.in" style="color:black">info@pratapenterprises.co.in </a>
								</div>
								
							</li>
							<li>
								<div class="info-icon">
									<span class="fa fa-clock-o"></span>
								</div>
								<div class="info-text">Mon - Sat 09:00 - 17:00</div>
							</li>
						</ul>
					</div> 

				</div>
				<div class="col-sm-8 col-md-8 col-md-pull-4">
					<div class="content">
					    
					    
					  
					 
						<!--<h3 class="section-heading-2">-->
						<!--	Get In Touch-->
						<!--</h3>-->
						<form action="{{ route('contactForm') }}" class="form-contact"   method="post">
							@csrf
							<div class="form-group">
								<input type="text" class="form-control" id="name" name="name" placeholder="Full Name..." value="{{ old('name') }}">
								@error('name')
									<span style="color:red">{{ $message }}</span>
								@enderror
							</div>
							<div class="form-group">
								<input type="email" class="form-control" id="email" name="email" placeholder="Enter Email Address..." value="{{ old('email') }}">
								@error('email')
									<span style="color:red">{{ $message }}</span>
								@enderror
							</div>
                            <div class="form-group">
								<input type="text" class="form-control" id="mobile" name="mobile" placeholder="Enter Mobile No..." value="{{ old('mobile') }}">
								@error('mobile')
									<span style="color:red">{{ $message }}</span>
								@enderror
							</div>
							
							<input type="hidden" class="form-control" id="address" name="address" placeholder="Enter Address..." value="NA">
								<input type="hidden" class="form-control" id="regards" name="regards" placeholder="Enter Address..." value="NA">
								<input type="hidden" class="form-control" id="city" name="city" placeholder="Enter Address..." value="NA">
								<input type="hidden" class="form-control" id="country" name="country" placeholder="Enter Address..." value="NA">

       <!--                     <div class="form-group">-->
							<!--	<input type="text" class="form-control" id="address" name="address" placeholder="Enter Address..." value="{{ old('address') }}">-->
							<!--	@error('address')-->
							<!--		<span style="color:red">{{ $message }}</span>-->
							<!--	@enderror-->
							<!--</div>-->

       <!--                     <div class="form-group">-->
							<!--	<input type="text" class="form-control" id="city" name="city" placeholder="Enter City Name..." value="{{ old('city') }}">-->
							<!--	@error('city')-->
							<!--		<span style="color:red">{{ $message }}</span>-->
							<!--	@enderror-->
							<!--</div>-->

       <!--                     <div class="form-group">-->
       <!--                         <select class="form-control" id="country" name="country" >-->
       <!--                             <option selected disabled value="">Select Country</option>-->
       <!--                             @foreach ($countries as $country )-->
       <!--                                 <option  value="{{ $country['name'] }}">{{ $country['name'] }} -- {{ $country['native_name'] }}</option>-->
       <!--                             @endforeach-->
       <!--                         </select>-->
       <!--                         @error('country')-->
							<!--		<span style="color:red">{{ $message }}</span>-->
							<!--	@enderror-->
							<!--</div>-->

       <!--                     <div class="form-group">-->

       <!--                     <select class="form-control"  id="regards" name="regards">-->
       <!--                         <option selected disabled value="">Regarding select</option>-->
       <!--                         <option value="To Partner with us">To Partner with us</option>-->
       <!--                         <option value="To Work with us">To Work with us</option>-->
       <!--                         <option value="Any complaints for us">Any complaints for us</option>-->
       <!--                         <option value="Other">Other</option>-->
       <!--                     </select>-->
								 
							<!--	@error('regards')-->
							<!--		<span style="color:red">{{ $message }}</span>-->
							<!--	@enderror-->
							<!--</div>-->

                           

							 
                            <div class="form-group">
								 <textarea id="p_message" name="message" class="form-control" rows="15" placeholder="Write message">{{ old('message') }}</textarea>
								@error('message')
									<span style="color:red">{{ $message }}</span>
								@enderror
							</div>

							 <!-- <div class="form-group">
								 
								@error('name')
									<span style="color:red">{{ $message }}</span>
								@enderror
							</div> -->
							
							<div class="form-group">
								<!-- <div id="success"></div> -->
								<input type="submit" class="btn btn-secondary disabled" style="pointer-events: all; cursor: pointer;" value="Submit"> 
							</div>
						</form>
						<!-- <div class="margin-bottom-50"></div> -->
						 
					 </div>
				</div>

			</div>
			
		</div>
	</div>	
<!--<div class="section info overlap-bottom" style="margin-top:0px;">-->
<!--		<div class="container">-->
<!--			<div class="row">-->
				
<!--				<div class="col-sm-4 col-md-3">-->
					<!-- BOX 1 -->
<!--					<div class="box-icon-4">-->
<!--						<div class="icon"><i class="fa fa-phone"></i></div>-->
<!--						<div class="body-content">-->
<!--							<div class="heading">Connect with us</div> -->
<!--							<a href="tel:+91 9871873507">Mobile: +91 9871873507</a>-->
<!--						</div>-->
<!--					</div>-->
<!--				</div>-->
<!--				<div class="col-sm-4 col-md-6">-->
					<!-- BOX 2 -->
<!--					<div class="box-icon-4">-->
<!--						<div class="icon"><i class="fa fa-map-marker"></i></div>-->
<!--						<div class="body-content">-->
<!--							<div class="heading">Address </div>-->
<!--							Shop No. 14, Ground Floor, Suryaprakash Housing Society, Survey No. 692/93, Near Poona Tyres, Gultekdi, Market Yard, Bibwewadi, Pune, Maharashtra 411037, India-->
<!--						</div>-->
<!--					</div>-->
<!--				</div>-->
				
<!--				<div class="col-sm-4 col-md-3">-->
					<!-- BOX 3 -->
<!--					<div class="box-icon-4">-->
<!--						<div class="icon"><i class="fa fa-envelope"></i></div>-->
<!--						<div class="body-content">-->
<!--							<div class="heading">Let's connect</div>-->
<!--							<a href="mailto:info@pratapenterprises.co.in" style="color:black">info@pratapenterprises.co.in </a>-->
<!--						</div>-->
<!--					</div>-->
<!--				</div>-->
				
<!--			</div>-->

<!--		</div>-->
<!--	</div>-->
	<!-- FOOTER SECTION -->
	<div class="footer" style="padding:50px 0 0 0">
		
		<div class="container">
			
			<div class="row">
				<div class="col-sm-3 col-md-3">
					<div class="footer-item">
						<img src="{{ url('/') }}/logo.png" alt="logo bottom" class="logo-bottom">
						<p>With this thought, we are committed to delivering clean, reliable and authentic spices to homes and businesses worldwide accross the Globe. </p>
						<div class="footer-sosmed">
							<a href="#" title="">
								<div class="item">
									<i class="fa fa-facebook"></i>
								</div>
							</a>
							<a href="#" title="">
								<div class="item">
									<i class="fa fa-twitter"></i>
								</div>
							</a>
							<a href="#" title="">
								<div class="item">
									<i class="fa fa-instagram"></i>
								</div>
							</a>
							<a href="#" title="">
								<div class="item">
									<i class="fa fa-pinterest"></i>
								</div>
							</a> 
						</div>
					</div>
				</div>
				 

				<div class="col-sm-3 col-md-3">
					<div class="footer-item">
						<div class="footer-title" style="padding: 0px 0px 0px">
							Top sell Products
						</div>
						<ul class="list">
							 
								<li><a href="{{ url('/turmeric-powder-manufacturer-exporter-from-india') }}">Turmeric powder</a></li>
								<li><a href="{{ url('/red-chilli-powder-manufacturer-exporter-from-india') }}">Red Chilli powder</a></li>
								<li><a href="{{ url('/byadgi-chilli-powder-manufacturer-exporter-from-india') }}">Byadgi chili powder</a></li>
								<li><a href="{{ url('/coriander-powder-manufacturer-exporter-from-india') }}">Coriander powder</a></li>
								<li><a href="{{ url('/cumin-powder-manufacturer-exporter-from-india') }}">Cumin powder</a></li>
								<li><a href="{{ url('/kanda-lasun-masala-manufacturer-exporter-from-india') }}">Kanda Lasun Masala</a></li> 
								<li><a href="{{ url('/chicken-masala-manufacturer-exporter-india') }}">Chicken masala</a></li>
								  
							 
						</ul>

						
					</div>
				</div>
				<div class="col-sm-3 col-md-3">
					<div class="footer-item">
						<div class="footer-title"style="padding: 0px 0px 0px">
							usefull links
						</div>
						<ul class="list">
							<li><a href="{{ url('/') }}" title="">Home</a></li>
							<li><a href="{{ url('/about-us') }}" title="">About us</a></li>
							<!--<li><a href="#" title="">Our Products</a></li>-->
							<li><a href="{{ url('/packed-products') }}" title="">Our Packed Products</a></li>
							<li><a href="{{ url('/product-enquiry') }}" title="">Enquiry</a></li>
							<li><a href="{{ url('/contact-us') }}" title="">Contact Us</a></li>
						</ul>
					</div>
				</div>
				<div class="col-sm-3 col-md-3">
					<div class="footer-item">
						<div class="footer-title"style="padding: 0px 0px 0px">
							Subscribe
						</div>
						<p>Get Updated news,offer and new update.</p>
						<form action="#" class="footer-subscribe">
			              <input type="email" name="EMAIL" class="form-control" placeholder="enter your email">
			              <input id="p_submit" type="submit" value="send">
			              <label for="p_submit"><i class="fa fa-envelope"></i></label>
			              <p>Get latest updates and offers.</p>
			            </form>
					</div>
				</div>
			</div>
		</div>
		
		<div class="fcopy">
			<div class="container">
				<div class="row">
					<div class="col-sm-12 col-md-6">
						<p class="ftex">&copy; {{ date('Y') }} Pratap Enterprises - All Rights Reserved</p> 
					</div>

					<div class="col-sm-12 col-md-6">
						<p class="ftex">&copy; Design and developed by - Injector Technologies</p> 
					</div>
				</div>
			</div>
		</div>
		
	</div>
	
	<!-- JS VENDOR -->
	<script type="text/javascript" src="{{ asset('user/js/vendor/jquery.min.js')}}"></script>
	<script type="text/javascript" src="{{ asset('user/js/vendor/bootstrap.min.js')}}"></script>
	<script type="text/javascript" src="{{ asset('user/js/vendor/jquery.superslides.js')}}"></script>
	<script type="text/javascript" src="{{ asset('user/js/vendor/owl.carousel.js')}}"></script>
	<script type="text/javascript" src="{{ asset('user/js/vendor/bootstrap-hover-dropdown.min.js')}}"></script>
	<script type="text/javascript" src="{{ asset('user/js/vendor/jquery.magnific-popup.min.js')}}"></script>
	<script type="text/javascript" src="{{ asset('user/js/vendor/easings.js')}}"></script>
	<script type="text/javascript" src="{{ asset('user/js/vendor/isotope.pkgd.min.js')}}"></script>

	<!-- sendmail -->
	<script type="text/javascript" src="{{ asset('user/js/vendor/validator.min.js')}}"></script>
	<script type="text/javascript" src="{{ asset('user/js/vendor/form-scripts.js')}}"></script>
	
	<!--<script type='text/javascript' src='https://maps.google.com/maps/api/js?sensor=false&amp;ver=4.1.5'></script>-->

	<script type="text/javascript" src="{{ asset('user/js/script.js')}}"></script>


	<script type="text/javascript">
		function googleTranslateElementInit() {
		  new google.translate.TranslateElement(
			{ pageLanguage: 'en', layout: google.translate.TranslateElement.InlineLayout },
			'google_translate_element'
		  );
		}
		</script>
		
		<script type="text/javascript">
// function googleTranslateElementInit() {
//   new google.translate.TranslateElement(
//     {
//       pageLanguage: 'en',
//       includedLanguages: 'en,ar,fr,de,hi,mr,ta,te,gu,ms,zh-CN,sw,zu,af,ha,yo,ig',
//       layout: google.translate.TranslateElement.InlineLayout.SIMPLE
//     },
//     'google_translate_element'
//   );
// }
// </script>
		
		<script type="text/javascript" 
				src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit">
		</script>
		
</body>
 
</html>