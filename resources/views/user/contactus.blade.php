<!DOCTYPE html>
<html lang="zxx">
   
<head> 
    <meta charset="utf-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pratap Enterprises | Contact Us</title>

	<meta name="description" content="At Pratap Enterprises, we believe spices are more than ingredients — they are the soul of Indian cuisine. We deliver authentic Indian spices crafted with care, preserving traditional flavors for global markets."> 
    <meta name="keywords" content="Pratap Enterprises"> 
    <meta name="author" content="injectortechnologies.com"> 
    
 
	 
	<link rel="shortcut icon" href="{{ url('/') }}/fav.png">
	<link rel="apple-touch-icon" href="{{ url('/') }}/fav.png">
	<link rel="apple-touch-icon" sizes="72x72" href="{{ url('/') }}/fav.png">
	<link rel="apple-touch-icon" sizes="114x114" href="{{ url('/') }}/fav.png">
 
	<link rel="stylesheet" type="text/css" href="{{ asset('user/css/vendor/bootstrap.min.css') }}" />
	<link rel="stylesheet" type="text/css" href="{{ asset('user/css/vendor/font-awesome.min.css') }}" />
	<link rel="stylesheet" type="text/css" href="{{ asset('user/css/vendor/owl.carousel.min.css') }}" />
	<link rel="stylesheet" type="text/css" href="{{ asset('user/css/vendor/owl.theme.default.min.css') }}" />
	<link rel="stylesheet" type="text/css" href="{{ asset('user/css/vendor/magnific-popup.css') }}" />
	<link rel="stylesheet" type="text/css" href="{{ asset('user/css/style.css') }}" />
	
    <script type="text/javascript" src="{{ asset('user/js/vendor/modernizr.min.js') }}"></script>

</head>


@include('user.header')
	<!-- BANNER -->
	<div class="section banner-page about">
		<div class="container">
			<div class="row">
				<div class="col-sm-12 col-md-12">
					<div class="title-page">Contact us</div>
					<ol class="breadcrumb">
						<li><a href="{{ url('/') }}">Home</a></li>
						<li class="active">Contact</li>
					</ol>
				</div>
			</div>
		</div>
		

	</div>

	@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

	<!-- Team -->
	<div class="section contact overlap">
		<div class="container">
			<div class="row">
			     
				<div class="col-sm-12 col-md-12">
					<h1 class="section-heading">
						Contact us - Pratap Enterprises
					</h1>
				</div>
		 
				<div class="col-sm-4 col-md-4 col-md-push-8">
                    <br><br>
					<div class=" ">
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
					    
					    
					  
					 
						<h3 class="section-heading-2">
							Get In Touch
						</h3>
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
								@error('address')
									<span style="color:red">{{ $message }}</span>
								@enderror
						 
 
                            

                           

							 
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
	
	<div class="container-fluid">
	
<div class="row section contact overlap">
    <div class="col-md-6">
        <h2 class="section-heading">
            Office Address:
        </h2>
			 
    <div class="maps-wraper">
        <div class="map-container">
            <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3783.887715368362!2d73.85814025998114!3d18.488744611160964!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc2c01f23cd632b%3A0x3cb3c8533a07aa8b!2sSurya%20Prakash%20Society!5e0!3m2!1sen!2sin!4v1763116364188!5m2!1sen!2sin"
            width="100%"
            height="450"
            style="border:0;"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
	</div>
	</div>
	<div class="col-md-6">
	    <h2 class="section-heading">
           Company Address:
        </h2>
    <div class="maps-wraper">
        <div class="map-container">
            <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3801.2877055564345!2d74.03366847581543!3d17.683863894195316!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc239dfd6049755%3A0xb3a1e9a1ed1e09fb!2sWai%20Agro%20Industries!5e0!3m2!1sen!2sin!4v1774873101924!5m2!1sen!2sin"
            width="100%"
            height="450"
            style="border:0;"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
	</div>
	</div>
 
	 
	</div>
	</div>
	
</div>
     
 

 

@include('user.contactusfooter')