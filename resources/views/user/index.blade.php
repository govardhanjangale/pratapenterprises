<html lang="en-IN">
   
<head> 
    <meta charset="utf-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pratap Enterprises</title>

	<meta name="description" content="Pratap Enterprises">
    <meta name="keywords" content="Pratap Enterprises">
    <meta name="author" content="injectortechnologies.com"> 
	
	<!-- ==============================================
	Favicons
	=============================================== -->
	<link rel="shortcut icon" href="{{ url('/') }}/fav.png">
	<link rel="apple-touch-icon" href="{{ url('/') }}/fav.png">
	<link rel="apple-touch-icon" sizes="72x72" href="{{ url('/') }}/fav.png">
	<link rel="apple-touch-icon" sizes="114x114" href="{{ url('/') }}/fav.png">
	
	<!-- ==============================================
	CSS VENDOR
	=============================================== -->
	<link rel="stylesheet" type="text/css" href="{{ asset('user/css/vendor/bootstrap.min.css') }}" />
	<link rel="stylesheet" type="text/css" href="{{ asset('user/css/vendor/font-awesome.min.css') }}" />
	<link rel="stylesheet" type="text/css" href="{{ asset('user/css/vendor/owl.carousel.min.css') }}" />
	<link rel="stylesheet" type="text/css" href="{{ asset('user/css/vendor/owl.theme.default.min.css') }}" />
	<link rel="stylesheet" type="text/css" href="{{ asset('user/css/vendor/magnific-popup.css') }}" />
	<link rel="stylesheet" type="text/css" href="{{ asset('user/css/style.css') }}" />


 
	
    <script type="text/javascript" src="{{ asset('user/js/vendor/modernizr.min.js') }}"></script>

	<style>
		#owl-demo .item{
		margin: 3px;
	  }
	  #owl-demo .item img{
		display: block;
		width: 100%;
		height: auto;
	  }
		</style>
</head>


@include('user.header')
 
	<!-- BANNER -->
	<div id="slides" class="section banner">
		<ul class="slides-container">
            @foreach ($banner as $banners)
            <li>
                <img src="{{ url('/') }}/{{ $banners->image }}" alt="Pratap Enterprises">
                <div class="overlay-bg"></div>
				<div class="container">
					<!--<div class="wrap-caption">-->
					<!--	{!!  $banners->description!!}-->
					<!--	<a href="{{url('/product-enquiry')}}" class="btn btn-primary" title="LEARN MORE">Connect with Sales</a> <a href="{{url('/contact-us')}}" class="btn btn-secondary" title="CONTACT US">Contact Us</a>-->
					<!--</div>-->
				</div>
			</li>
            @endforeach
        </ul>

		<nav class="slides-navigation">
			<div class="container">
				<a href="#" class="next">
					<i class="fa fa-chevron-right"></i>
				</a>
				<a href="#" class="prev">
					<i class="fa fa-chevron-left"></i>
				</a>
	      	</div>
	    </nav>
		
	</div>

	<!-- ABOUT FEATURE -->
	<div class="section feature overlap">
		<div class="container">

			<div class="row">
				
				<div class="col-sm-4 col-md-4" >
					 
					<!-- BOX 1 -->
					<div class="box-icon-2"style="background: linear-gradient(45deg, #b73a3a, #fec656) !important;">
						<div class="icon" style="text-align:center">
							<div class="fa fa-check-circle"style="text-align:center"></div>
						</div>
						<div class="body-content">
							<div class="heading" style="text-align:center">QUALITY</div>
							All our spices are handpicked, double refined and grounded to perfection. This assures premium quality  flavor and richness. <br>
						</div>
					</div>
				</div>
				<div class="col-sm-4 col-md-4">
					<!-- BOX 2 -->
					<div class="box-icon-2"style="background: linear-gradient(45deg, #b73a3a, #fec656) !important;">
						<div class="icon" style="display: flex">
							<div class="fa fa-thumbs-up"></div>
						</div>
						<div class="body-content">
							<div class="heading"style="text-align:center">PURITY</div>
							We are a paramount Indian spices supplier across Pan-India. We supply to wholesalers and HORECA hotels, restaurants and caterers industry.
						</div>
					</div>
				</div>
				<div class="col-sm-4 col-md-4">
					<!-- BOX 3 -->
					<div class="box-icon-2"style="background: linear-gradient(45deg, #b73a3a, #fec656) !important;">
						<div class="icon">
							<div class="fa fa-users"> </div>
							
						</div>
						<div class="body-content">
							<div class="heading"style="text-align:center">AUTHENTICITY</div>
							We understand that what makes food delicious is a blend of authentic spices. You can depend on us to supply  with original and non-adulterated spices.
						</div>
					</div>
				</div>
				
			</div>

			<div class="row">
				<div class="col-sm-12 col-md-12">
					<h1 class="section-heading">
						 Welcome to Pratap Enterprises
					</h1>
				</div>
			</div>

			<div class="row">
			    <div class="col-sm-12 col-md-12"> 
					 

<p>A revolutionary initiative by <b>Mr. Akash Balasaheb Solaskar</b> & Team in FMCG & spices industry in form of <b>Pratap Enterprises.</b>
An Authentic Indian spices company born in Satara, Maharashtra  and managed from our head office in Pune.</p>

<p>Started with an small local business has now grown into a trusted name supplying pure, grounded spices across the country. Today, we are preparing to take the authentic flavor of Indian spices to customers around the world.
</p>
{{-- <p>The Director of the company  Mr. Akash Balasaheb Solaskar, who has saw the seed of company with the principles of honesty, quality and customer trust & satisfaction. Under his vast experience of food & packing industry with expert guidance, company created a strong domestic presence focusing more on hotel & canteen Industries and  now focused on expanding into international markets to becoming India's leading & best Spices & FMCG product exporter.
</p> --}}
<p>At <b>Pratap Enterprises</b>, Purity is our promise. Every product every spices  processed at our unit is without any adulteration, mixing &  artificial enhancement. 
The result is a product that carries its natural aroma, color and taste — exactly the way specially Traditional Indian & Maharashtrian spices are meant to be.
</p>
<p>For Business collaboration & ease of doing business with our International clients, we also offer customized packaging and private-label solutions& white labeling of packages , allowing businesses to launch or expand their own brands as per requirment.
</p>
<p>With this thought, we are committed to delivering clean, reliable and authentic spices to homes and businesses worldwide accross the Globe.
	</p>			</div>

				

			</div>

		</div>
	</div>
	 
	<!-- ABOUT COMPANY -->
	<div class="section why section-border bglight">
		<div class="container">
			<div class="row">
				
				<div class="col-sm-5 col-md-5">
					<div class="director-image"> 
						<img src="{{ url('/') }}/img/webp/Akash-Balasaheb-Solaskar-Director-of-pratap-Enterprises.webp" alt="Akash Balasaheb Solaskar the Director of pratap Enterprises">
					</div>
					<div class="margin-bottom-30"></div>
				</div>
				<div class="col-sm-7 col-md-7">
					<h3 class="director-title">Mr. Akash Balasaheb Solaskar</h3> 
					<div class="director-position">The Director of Pratap Enterprises</div>
					<div class="margin-bottom-30"></div>
					<p>The Director of the company <b>Mr. Akash Balasaheb Solaskar</b>, who has saw the seed of company with the principles of honesty, quality and customer trust & satisfaction. </p><p>Under his vast experience of food & packing industry with expert guidance, company created a strong domestic presence focusing more on hotel & canteen Industries and now focused on expanding into international markets to becoming India's leading & best Spices & FMCG product exporter.</p>
					<p>&nbsp;</p>
						
					<blockquote>
						<p>India's leading manufacturer, trader & exporters 
							Indian spices manufacturers, wholesale spices suppliers & exporters in India.</p>
					</blockquote>
				</div>
				
			</div>
		</div>
	</div>
	 
	<!-- PROJECTS -->
	<div class="section project">
		<div class="container">
			<div class="row">
				<div class="col-sm-12 col-md-12">
					<h2 class="section-heading white">
						Our Products
					</h2>
				</div>
			</div>
			 
			<div id="owl-demo" class="owl-carousel owl-theme">
				<div class="item manufacturing"> 
					<div class="box-image-4">
						<a href="{{ url('/turmeric-powder-manufacturer-exporter-from-india') }}" title="Pratap Enterprises Products">
							<div class=""> <img src="{{ url('/') }}/img/webp/Premium-Turmeric-Powder-from-Pratap-enterprise.webp" alt="Premium Turmeric Powder from Pratap enterprise" class="img-responsive" style="height: 300px"> </div>
							<div class="body">
								<div class="content"> <h4 class="title">Turmeric Powder </h4> </div>
							</div>
						</a>
					</div>
				</div>
				<div class="item manufacturing"> 
					<div class="box-image-4">
						<a href="{{ url('/red-chilli-powder-manufacturer-exporter-from-india') }}" title="Pratap Enterprises Products">
							<div class=""> <img src="{{ url('/') }}/img/webp/Chilli-Powder-from-Pratap-Enterprises.webp" alt="Chilli Powder from Pratap Enterprises" class="img-responsive" style="height: 300px"> </div>
							<div class="body">
								<div class="content"> <h4 class="title">Red Chilli </h4> </div>
							</div>
						</a>
					</div>
				</div>
				<div class="item manufacturing"> 
					<div class="box-image-4">
						<a href="{{ url('/byadgi-chilli-powder-manufacturer-exporter-from-india') }}" title="Pratap Enterprises Products">
							<div class=""> <img src="{{ url('/') }}/img/webp/Byadgi-Chilli-Powder-from-Pratap-Enterprises.webp" alt="Byadgi Chilli Powder from Pratap Enterprises" class="img-responsive" style="height: 300px"> </div>
							<div class="body">
								<div class="content"> <h4 class="title">Byadgi chili powder</h4> </div>
							</div>
						</a>
					</div>
				</div>
				<div class="item manufacturing"> 
					<div class="box-image-4">
						<a href="{{ url('/coriander-powder-manufacturer-exporter-from-india') }}" title="Pratap Enterprises Products">
							<div class=""> <img src="{{ url('/') }}/img/webp/Coriander-Powder-from-Pratap-Enterprises.webp" alt="Coriander (Dhania) Powder from Pratap Enterprises" class="img-responsive"style="height: 300px"> </div>
							<div class="body">
								<div class="content"> <h4 class="title">Coriander powder</h4> </div>
							</div>
						</a>
					</div>
				</div>
				<div class="item manufacturing"> 
					<div class="box-image-4">
						<a href="{{ url('/cumin-powder-manufacturer-exporter-from-india') }}" title="Pratap Enterprises Products ">
							<div class=""> <img src="{{ url('/') }}/img/webp/Cumin-Powder-from-Pratap-Enterprises.webp" alt="Cumin Powder from Pratap Enterprises" class="img-responsive"style="height: 300px"> </div>
							<div class="body">
								<div class="content"> <h4 class="title">Cumin powder </h4> </div>
							</div>
						</a>
					</div>
				</div>
				<div class="item manufacturing"> 
					<div class="box-image-4">
						<a href="{{ url('/kanda-lasun-masala-manufacturer-exporter-from-india') }}" title="Pratap Enterprises Products ">
							<div class=""> <img src="{{ url('/') }}/img/webp/Kanda-Lasun-Masala-from-Pratap-Enterprises.webp" alt="Kanda Lasun Masala from Pratap Enterprises" class="img-responsive" style="height: 300px"> </div>
							<div class="body">
								<div class="content"> <h4 class="title">Kanda Lasun Masala</h4> </div>
							</div>
						</a>
					</div>
				</div>
				<div class="item manufacturing"> 
					<div class="box-image-4">
						<a href="{{ url('/chicken-masala-manufacturer-exporter-india') }}" title="Pratap Enterprises Products ">
							<div class=""> <img src="{{ url('/') }}/img/webp/Authentic-Chicken-Masala-from-Pratap-Enterprises.webp" alt="Authentic Chicken Masala from Pratap Enterprises" class="img-responsive" style="height: 300px"> </div>
							<div class="body">
								<div class="content"> <h4 class="title">Chicken masala</h4> </div>
							</div>
						</a>
					</div>
				</div>
				<div class="item manufacturing"> 
					<div class="box-image-4">
						<a href="{{ url('/mutton-masala-manufacturer-exporter-from-india') }}" title="Pratap Enterprises Products">
							<div class=""> <img src="{{ url('/') }}/img/webp/Premium-Mutton-Masala-blend-from-Pratap-enterprise.webp" alt="Premium Mutton Masala blend from Pratap enterprise" class="img-responsive" style="height: 300px"> </div>
							<div class="body">
								<div class="content"> <h4 class="title">Mutton masala</h4> </div>
							</div>
						</a>
					</div>
				</div>
				<div class="item manufacturing"> 
					<div class="box-image-4">
						<a href="{{ url('/goda-masala-manufacturer-exporter-in-india') }}" title="Pratap Enterprises Products  ">
							<div class=""> <img src="{{ url('/') }}/img/webp/Goda-Masala-Manufacturer-Pratap-Enterprises.webp" alt="Goda Masala Manufacturer Pratap Enterprises" class="img-responsive" style="height: 300px"> </div>
							<div class="body">
								<div class="content"> <h4 class="title">Goda Masala</h4> </div>
							</div>
						</a>
					</div>
				</div>
				<div class="item manufacturing"> 
					<div class="box-image-4">
						<a href="{{ url('/garam-masala-powder-manufacturer-exporter-india') }}" title="Pratap Enterprises Products  ">
							<div class=""> <img src="{{ url('/') }}/img/webp/Garam-Masala-Manufacturer-Pratap-Enterprises.webp" alt="Garam Masala Manufacturer Pratap Enterprises" class="img-responsive" style="height: 300px"> </div>
							<div class="body">
								<div class="content"> <h4 class="title">Garam Masala Powder</h4> </div>
							</div>
						</a>
					</div>
				</div>
				<div class="item manufacturing"> 
					<div class="box-image-4">
						<a href="{{ url('/kala-masala-manufacturer-exporter-from-india') }}" title="Pratap Enterprises Products  ">
							<div class=""> <img src="{{ url('/') }}/img/webp/Authentic-Kala-Masala-by-Pratap-Enterprises.webp" alt="Authentic Kala Masala by Pratap Enterprises" class="img-responsive" style="height: 300px"> </div>
							<div class="body">
								<div class="content"> <h4 class="title">Kala masala</h4> </div>
							</div>
						</a>
					</div>
				</div>
				<div class="item manufacturing"> 
					<div class="box-image-4">
						<a href="{{ url('/pav-bhaji-masala-manufacturer-exporter-from-india') }}" title="Pratap Enterprises Products  ">
							<div class=""> <img src="{{ url('/') }}/img/webp/Pav-Bhaji-from-Pratap-enterprises.webp" alt="Pav Bhaji from Pratap enterprises" class="img-responsive" style="height: 300px"> </div>
							<div class="body">
								<div class="content"> <h4 class="title">Pav bhaji masala</h4> </div>
							</div>
						</a>
					</div>
				</div>
				<div class="item manufacturing"> 
					<div class="box-image-4">
						<a href="{{ url('/sambar-masala-manufacturer-exporter-from-india') }}" title="Pratap Enterprises Products  ">
							<div class=""> <img src="{{ url('/') }}/img/webp/Authentic-Sambar-Masala-from-Pratap-enterprises.webp" alt="Authentic Sambar Masala from Pratap enterprises" class="img-responsive" style="height: 300px"> </div>
							<div class="body">
								<div class="content"> <h4 class="title">Sambar masala</h4> </div>
							</div>
						</a>
					</div>
				</div>
				<div class="item manufacturing"> 
					<div class="box-image-4">
						<a href="{{ url('/biryani-masala-manufacturer-exporter-from-india') }}" title="Pratap Enterprises Products  ">
							<div class=""> <img src="{{ url('/') }}/img/webp/Biryani-Masala-from-Pratap-enterprises.webp" alt="Biryani Masala from Pratap enterprises" class="img-responsive" style="height: 300px"> </div>
							<div class="body">
								<div class="content"> <h4 class="title">Biryani masala</h4> </div>
							</div>
						</a>
					</div>
				</div>
				<div class="item manufacturing"> 
					<div class="box-image-4">
						<a href="{{ url('/chole-masala-manufacturer-exporter-in-india') }}" title="Pratap Enterprises Products  ">
							<div class=""> <img src="{{ url('/') }}/img/webp/Chole-Masala-from-Pratap-enterprises.webp" alt="Chole Masala from Pratap enterprises" class="img-responsive" style="height: 300px"> </div>
							<div class="body">
								<div class="content"> <h4 class="title">Chole masala</h4> </div>
							</div>
						</a>
					</div>
				</div>
				<div class="item manufacturing"> 
					<div class="box-image-4">
						<a href="{{ url('/paneer-masala-manufacturer-exporter-from-india') }}" title="Pratap Enterprises Products  ">
							<div class=""> <img src="{{ url('/') }}/img/webp/Paneer-Masala-from-Pratap-enterprises.webp" alt="Paneer Masala from Pratap enterprises" class="img-responsive" style="height: 300px"> </div>
							<div class="body">
								<div class="content"> <h4 class="title">Panner masala</h4> </div>
							</div>
						</a>
					</div>
				</div>
				<div class="item manufacturing"> 
					<div class="box-image-4">
						<a href="{{ url('/sabji-masala-manufacturer-exporter-india') }}" title="Pratap Enterprises Products  ">
							<div class=""> <img src="{{ url('/') }}/img/webp/Sabji-Masala-from-Pratap-enterprises.webp" alt="Sabji Masala from Pratap enterprises" class="img-responsive" style="height: 300px"> </div>
							<div class="body">
								<div class="content"> <h4 class="title">Sabji Masala</h4> </div>
							</div>
						</a>
					</div>
				</div>
				<div class="item manufacturing"> 
					<div class="box-image-4">
						<a href="{{ url('/kitchen-king-masala-manufacturer-exporter-from-india') }}" title="Pratap Enterprises Products  ">
							<div class=""> <img src="{{ url('/') }}/img/webp/Kitchen-King-Masala-from-Pratap-enterprises.webp" alt="Kitchen King Masala from Pratap enterprises" class="img-responsive" style="height: 300px"> </div>
							<div class="body">
								<div class="content"> <h4 class="title">Kitchen king masala</h4> </div>
							</div>
						</a>
					</div>
				</div>

				
				<div class="item manufacturing"> 
					<div class="box-image-4">
						<a href="{{ url('/chat-masala-manufacturer-exporter-from-india') }}" title="Pratap Enterprises Products  ">
							<div class=""> <img src="{{ url('/') }}/img/webp/Chat-Masala-from-Pratap-enterprises.webp" alt="Chat Masala from Pratap enterprises" class="img-responsive" style="height: 300px"> </div>
							<div class="body">
								<div class="content"> <h4 class="title">Chat masala</h4> </div>
							</div>
						</a>
					</div>
				</div> 


			   
			  </div>
		</div>
	</div>
	 
	<!-- SERVICES -->
	{{-- <div class="section services">
		<div class="container">
			<div class="row">
				<div class="col-sm-12 col-md-12">
					<h2 class="section-heading">
						Packed Products
					</h2>
				</div>
			</div>

			<div class="row">

			@foreach ($packProduct as $pack )
			<div class="col-sm-6 col-md-4">
					<!-- BOX 2 -->
					<div class="feature-box-8"style="background: linear-gradient(45deg, #b73a3a, #fec656) !important;">
		              <div class="media">
		                <img src="{{ url('/') }}/{{ $pack->pack_prod_image }}" alt="rud" class="img-responsive">
		              </div>
		              <div class="body">
		                <div class="icon-holder">
		                  <span class="fa fa-leaf"></span>
		                </div>
		                <a href="{{ url('/') }}/packed-products" class="title">{{ $pack->pack_product_name }}</a>
		                <!-- <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit sed</p> -->
		                <a href="{{ url('/') }}/packed-products" class="readmore">READ MORE</a>
		              </div>
		            </div>
				</div>
			@endforeach
				 
				
				 
				  		
				
			</div>
		</div>
	</div>  --}}
	
	<!-- TESTIMONIALS --> 
	<div class="section testimony bglight">
		<div class="container">
			
			<div class="row">
				
				<div class="col-sm-12 col-md-12">

					<div class="row">
						<div class="col-sm-12 col-md-12">
							<h2 class="section-heading">
								Happy Clients
							</h2>
						</div>
					</div>

					<div id="owl-testimony">
						<div class="item">
							<div class="testimonial-1">
				             
				              <div class="body">
				                <div class="title">James Wilson (UK)</div>
				                <div class="company">Chef</div>
				                <p>Perfect blend of spices. It brings consistency and traditional taste to every recipe</p>
				              </div>
				            </div>
						</div>
						<div class="item"> 
				            <div class="testimonial-1">
				             
				              <div class="body">
				                <div class="title">Rajesh Sharma</div>
				                <div class="company">Restaurant Owner</div>
				                <p>The spices are rich in aroma and taste. My customers love the authentic flavor in every dish.</p>
				              </div>
				            </div>
						</div>
						<div class="item">
				            <div class="testimonial-1">
				             
				              <div class="body">
				                <div class="title">Amit Verma</div>
				                <div class="company">Food Business Owner</div>
				                <p>Consistent quality and perfect blend of spices. It has improved the taste of our recipes significantly.</p>
				              </div>
				            </div>
						</div>
						<div class="item">
				            <div class="testimonial-1">
				               
				              <div class="body">
								<div class="title">John Smith (USA)</div>
				                <div class="company">Restaurant Owner</div>
				                <p>These spices add a unique and flavorful touch to our dishes. Truly premium quality products.</p>
							  </div>
				            </div>
						</div>
						<div class="item">
				            <div class="testimonial-1">
				               
				              <div class="body">
								<div class="title">David Ochieng (Kenya)</div>
				                <div class="company">Retailer</div>
				                <p>Customers love the strong flavor and quality. Sales have improved after adding these products.</p>
							  </div>
				            </div>
						</div>
						<div class="item">
				            <div class="testimonial-1">
				               
				              <div class="body">
								<div class="title">Chinedu Okafor (Nigeria)</div>
				                <div class="company">Wholesaler</div>
				                <p>Reliable and consistent spices quality. Great for long-term business partnerships.</p>
							  </div>
				            </div>
						</div>
						
					</div>
					
				</div>

			</div>
		</div>
	</div>
	
	<!-- CTA -->
	<div class="section cta">
		<div class="container">
			
			<div class="row">
				<div class="col-sm-12 col-md-12">
					<div class="cta-info">
						<h3>Whenever you need top-quality spices, we’re here for you.
							Feel free to connect with us</h3>
						<!-- <p>We provide innovative solutions for sustainable progress. Our professional team works to increase productivity and cost effectiveness on the market</p> -->
						<a href="{{ url('/') }}/product-enquiry" title="" class="btn btn-cta">CONTACT US</a>
					</div>
				</div>
			</div>
		</div>
	</div>

 

	<!-- CLIENT -->
	<!-- <div class="section stat-client">
		<div class="container">
			
			<div class="row">
				
				<div class="col-sm-3 col-md-3">
					<div class="client-img">
						<a href="#"><img src="images/partners-1.png" alt="" class="img-responsive"></a>
					</div>
				</div>

				<div class="col-sm-3 col-md-3">
					<div class="client-img">
						<a href="#"><img src="images/partners-2.png" alt="" class="img-responsive"></a>
					</div>
				</div>

				<div class="col-sm-3 col-md-3">
					<div class="client-img">
						<a href="#"><img src="images/partners-3.png" alt="" class="img-responsive"></a>
					</div>
				</div>

				<div class="col-sm-3 col-md-3">
					<div class="client-img">
						<a href="#"><img src="images/partners-4.png" alt="" class="img-responsive"></a>
					</div>
				</div>

				
			</div>
		</div>
	</div> -->
	 
	 @include('user.footer')

	 <script>
		$(document).ready(function () {
		  $("#owl-demo").owlCarousel({
			loop: true,
			margin: 10,
			nav: false,
		
			autoplay: true,
			autoplayTimeout: 2000,   // 2 seconds
			autoplayHoverPause: true,
		
			responsive: {
			  0: {
				items: 1
			  },
			  600: {
				items: 3
			  },
			  1000: {
				items: 4
			  }
			}
		  });
		});
		</script>
		