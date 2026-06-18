<!DOCTYPE html>
<html lang="zxx">
   
<head> 
    <meta charset="utf-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Packed Products | Pratap Enterprises</title>

	<meta name="description" content="Pav Bhaji Masala from Pratap Enterprises. A premium Mumbai style spice masala blends from 100% natural raw specie’s with export grade quality consistent rich in taste and aroma.">
    
    <meta name="keywords" content="Sabji Masala, Sabji Masala Exporter from India, Sabji Masala Manufacturer, Export grade Sabji Masala powder, Indian blended spices exporter, Sabji Masala wholesale supplier">
    <meta name="keywords" content="Mixed vegetable masala, Indian curry powder exporter, Kitchen king masala, Private label Sabji Masala manufacturer, Low heat processed spice blends, FMCG spice suppliers from India, Maharashtrian spice manufacturer">
    <meta name="keywords" content="What is HS Code for Sabji Masala? How to import Sabji Masala from India, Sabji Masala packaging options for export, Sabji Masala price for bulk export, Best Sabji Masala manufacturer for private label">
    
     <meta name="author" content="injectortechnologies.com"> 

	
	<!-- ==============================================
	Favicons
	=============================================== -->
	<link rel="shortcut icon" href="{{ url('/') }}/fav.png">
	<link rel="apple-touch-icon" href="{{ url('/') }}/fav.png">
	<link rel="apple-touch-icon" sizes="72x72" href="{{ url('/') }}/fav.png">
	<link rel="apple-touch-icon" sizes="114x114" href="{{ url('/') }}/fav.png">

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        
        #map {
            width: 100%;
            height: 70vh; /* Full screen responsive */
        }
    </style>

<style>
  .disc li {
      padding: 6px 8px;
      cursor: pointer;

      /* Smooth transitions */
      transition: 
          background-color 0.3s ease,
          transform 0.3s ease,
          box-shadow 0.3s ease;
  }

  .disc li:hover {

    background: linear-gradient(45deg, #b73a3a, #fec656) !important;
    color:white;
      /* background-color: #ffe8b3;  Highlight */
      transform: scale(1.05);    /* Zoom effect */
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15); /* Optional glow */
  }
</style>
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

</head>

@include('user.header')
	<!-- BANNER -->
	<div class="section banner-page about">
		<div class="container">
			<div class="row">
				<div class="col-sm-12 col-md-12">
					{{-- <div class="title-page">{{ $ProductById->product_name }}</div> --}}
					<ol class="breadcrumb">
						<li><a href="{{ url('/') }}">Home</a></li>
						<li class="active">Our Products</li>
						 <li class="active">Our Packed Products</li> 
					</ol>
				</div>
			</div>
		</div>
	</div>

	<!-- Team --><br><br>
    <div class="section why overlap">
		<div class="container">
			<div class="row">
				<div class="col-sm-12 col-md-12">
					<h1 class="section-heading">
						Pratap Enterprises - Packed  Products
					</h1>
				</div>
			</div>
            
            <div class="row grid-services" >

                <div class="col-sm-6 col-md-3 manufacturing"> 
					<div class="box-image-4" style="background: gray;border-style: solid;">
						<a href="{{ url('/turmeric-powder-manufacturer-exporter-from-india') }}" title="Pratap Enterprises Products">
							<div class="media">  <img src="{{ url('/') }}/img/webp/Premium-Turmeric-Powder-from-Pratap-enterprise.webp" alt="Premium Turmeric Powder from Pratap enterprise" class="img-responsive" style="height: 300px"> </div>
							<div class="body">
								<div class="content"> <h4 class="title">Turmeric Powder </h4> <p style="color:white"><b>Packaging</b></p> <p style="color:white"> 10 gm |50 gm | 100 gm | 200 gm | 500gm |1 Kg</p>   <p style="color:white"><b>Bulk Packing:</b></p> <p style="color:white">  10kg | 20kg | 25kg</p>
								
								</div>
							</div>
						</a>
					</div>
				</div>
				<div class="col-sm-6 col-md-3 manufacturing"> 
					<div class="box-image-4" style="background: gray;border-style: solid;">
						<a href="{{ url('/byadgi-chilli-powder-manufacturer-exporter-from-india') }}"title="Pratap Enterprises Products">
							<div class="">  <img src="{{ url('/') }}/img/webp/Byadgi-Chilli-Powder-from-Pratap-Enterprises.webp" alt="Byadgi Chilli Powder from Pratap Enterprises"class="img-responsive" style="height: 300px"> </div>
							<div class="body">
								<div class="content"> <h4 class="title">Byadgi chili powder</h4> <p style="color:white"><b>Packaging</b></p> <p style="color:white"> 10 gm |50 gm | 100 gm | 200 gm | 500gm |1 Kg</p>   <p style="color:white"><b>Bulk Packing:</b></p> <p style="color:white">  10kg, 20kg & 25kg</p></div>
							</div>
						</a>
					</div>
				</div>
				<div class="col-sm-6 col-md-3 manufacturing"> 
					<div class="box-image-4" style="background: gray;border-style: solid;">
						<a href="{{ url('/coriander-powder-manufacturer-exporter-from-india') }}" title="Pratap Enterprises Products">
							<div class=""> <img src="{{ url('/') }}/img/webp/Coriander-Powder-from-Pratap-Enterprises.webp" alt="Coriander (Dhania) Powder from Pratap Enterprises" class="img-responsive"style="height: 300px"> </div>
							<div class="body">
								<div class="content"> <h4 class="title">Coriander powder</h4><p style="color:white"><b>Packaging</b></p> <p style="color:white"> 10 gm |50 gm | 100 gm | 200 gm | 500gm |1 Kg</p>   <p style="color:white"><b>Bulk Packing:</b></p> <p style="color:white">  10kg, 20kg & 25kg</p> </div>
							</div>
						</a>
					</div>
				</div>
				<div class="col-sm-6 col-md-3 manufacturing"> 
					<div class="box-image-4" style="background: gray;border-style: solid;">
						<a href="{{ url('/cumin-powder-manufacturer-exporter-from-india') }}" title="Pratap Enterprises Products">
							<div class="">  <img src="{{ url('/') }}/img/webp/Cumin-Powder-from-Pratap-Enterprises.webp" alt="Cumin Powder from Pratap Enterprises"class="img-responsive"style="height: 300px"> </div>
							<div class="body">
								<div class="content"> <h4 class="title">Cumin powder </h4> <p style="color:white"><b>Packaging</b></p> <p style="color:white"> 10 gm |50 gm | 100 gm | 200 gm | 500gm |1 Kg</p>   <p style="color:white"><b>Bulk Packing:</b></p> <p style="color:white">  10kg, 20kg & 25kg</p></div>
							</div>
						</a>
					</div>
				</div>
				<div class="col-sm-6 col-md-3 manufacturing"> 
					<div class="box-image-4"style="background: gray;border-style: solid;">
						<a href="{{ url('/red-chilli-powder-manufacturer-exporter-from-india') }}" title="Pratap Enterprises Products">
							<div class="media">  <img src="{{ url('/') }}/img/webp/Chilli-Powder-from-Pratap-Enterprises.webp" alt="Chilli Powder from Pratap Enterprises"  class="img-responsive"> </div>
							<div class="body">
								<div class="content"> <h4 class="title">Red Chilli </h4><p style="color:white"><b>Packaging</b></p> <p style="color:white"> 10 gm |50 gm | 100 gm | 200 gm | 500gm |1 Kg</p>   <p style="color:white"><b>Bulk Packing:</b></p> <p style="color:white">  10kg, 20kg & 25kg</p> </div>
							</div>
						</a>
					</div>
				</div>
				<div class="col-sm-6 col-md-3 manufacturing"> 
					<div class="box-image-4" style="background: gray;border-style: solid;">
						<a href="{{ url('/kanda-lasun-masala-manufacturer-exporter-from-india') }}" title="Pratap Enterprises Products">
							<div class="media">  <img src="{{ url('/') }}/img/webp/Kanda-Lasun-Masala-from-Pratap-Enterprises.webp" alt="Kanda Lasun Masala from Pratap Enterprises" class="img-responsive"> </div>
							<div class="body">
								<div class="content"> <h4 class="title">Kanda Lasun Masala</h4> <p style="color:white"><b>Packaging</b></p> <p style="color:white"> 10 gm |50 gm | 100 gm | 200 gm | 500gm |1 Kg</p>   <p style="color:white"><b>Bulk Packing:</b></p> <p style="color:white">  10kg, 20kg & 25kg</p></div>
							</div>
						</a>
					</div>
				</div>
				<div class="col-sm-6 col-md-3 manufacturing"> 
					<div class="box-image-4" style="background: gray;border-style: solid;">
						<a href="{{ url('/chicken-masala-manufacturer-exporter-india') }}"title="Pratap Enterprises Products">
							<div class="media"> <img src="{{ url('/') }}/img/webp/Authentic-Chicken-Masala-from-Pratap-Enterprises.webp" alt="Authentic Chicken Masala from Pratap Enterprises" class="img-responsive"> </div>
							<div class="body">
								<div class="content"> <h4 class="title">Chicken masala</h4><p style="color:white"><b>Packaging</b></p> <p style="color:white"> 10 gm |50 gm | 100 gm | 200 gm | 500gm |1 Kg</p>   <p style="color:white"><b>Bulk Packing:</b></p> <p style="color:white">  10kg, 20kg & 25kg</p> </div>
							</div>
						</a>
					</div>
				</div>
				<div class="col-sm-6 col-md-3 manufacturing"> 
					<div class="box-image-4" style="background: gray;border-style: solid;">
						<a href="{{ url('/mutton-masala-manufacturer-exporter-from-india') }}" title="Pratap Enterprises Products">
							<div class="media">  <img src="{{ url('/') }}/img/webp/Premium-Mutton-Masala-blend-from-Pratap-enterprise.webp" alt="Premium Mutton Masala blend from Pratap enterprise" class="img-responsive"> </div>
							<div class="body">
								<div class="content"> <h4 class="title">Mutton masala</h4><p style="color:white"><b>Packaging</b></p> <p style="color:white"> 10 gm |50 gm | 100 gm | 200 gm | 500gm |1 Kg</p>   <p style="color:white"><b>Bulk Packing:</b></p> <p style="color:white">  10kg, 20kg & 25kg</p> </div>
							</div>
						</a>
					</div>
				</div>
				<div class="col-sm-6 col-md-3 manufacturing"> 
					<div class="box-image-4" style="background: gray;border-style: solid;">
						<a href="{{ url('/goda-masala-manufacturer-exporter-in-india') }}" title="Pratap Enterprises Products">
							<div class="media">  <img src="{{ url('/') }}/img/webp/Goda-Masala-Manufacturer-Pratap-Enterprises.webp" alt="Goda Masala Manufacturer Pratap Enterprises"class="img-responsive"> </div>
							<div class="body">
								<div class="content"> <h4 class="title">Goda Masala</h4> <p style="color:white"><b>Packaging</b></p> <p style="color:white"> 10 gm |50 gm | 100 gm | 200 gm | 500gm |1 Kg</p>   <p style="color:white"><b>Bulk Packing:</b></p> <p style="color:white">  10kg, 20kg & 25kg</p></div>
							</div>
						</a>
					</div>
				</div>
				<div class="col-sm-6 col-md-3 manufacturing"> 
					<div class="box-image-4" style="background: gray;border-style: solid;">
						<a href="{{ url('/garam-masala-powder-manufacturer-exporter-india') }}" title="Pratap Enterprises Products">
							<div class="media">  <img src="{{ url('/') }}/img/webp/Garam-Masala-Manufacturer-Pratap-Enterprises.webp" alt="Garam Masala Manufacturer Pratap Enterprises" class="img-responsive"> </div>
							<div class="body">
								<div class="content"> <h4 class="title">Garam Masala Powder</h4> <p style="color:white"><b>Packaging</b></p> <p style="color:white"> 10 gm |50 gm | 100 gm | 200 gm | 500gm |1 Kg</p>   <p style="color:white"><b>Bulk Packing:</b></p> <p style="color:white">  10kg, 20kg & 25kg</p></div>
							</div>
						</a>
					</div>
				</div>
				<div class="col-sm-6 col-md-3 manufacturing"> 
					<div class="box-image-4" style="background: gray;border-style: solid;">
						<a href="{{ url('/kala-masala-manufacturer-exporter-from-india') }}" title="Pratap Enterprises Products">
							<div class="media">  <img src="{{ url('/') }}/img/webp/Authentic-Kala-Masala-by-Pratap-Enterprises.webp" alt="Authentic Kala Masala by Pratap Enterprises"class="img-responsive"> </div>
							<div class="body">
								<div class="content"> <h4 class="title">Kala masala</h4><p style="color:white"><b>Packaging</b></p> <p style="color:white"> 10 gm |50 gm | 100 gm | 200 gm | 500gm |1 Kg</p>   <p style="color:white"><b>Bulk Packing:</b></p> <p style="color:white">  10kg, 20kg & 25kg</p> </div>
							</div>
						</a>
					</div>
				</div>
				<div class="col-sm-6 col-md-3 manufacturing"> 
					<div class="box-image-4" style="background: gray;border-style: solid;">
						<a href="{{ url('/pav-bhaji-masala-manufacturer-exporter-from-india') }}"title="Pratap Enterprises Products">
							<div class="media">  <img src="{{ url('/') }}/img/webp/Pav-Bhaji-from-Pratap-enterprises.webp" alt="Pav Bhaji from Pratap enterprises"class="img-responsive"> </div>
							<div class="body">
								<div class="content"> <h4 class="title">Pav bhaji masala</h4><p style="color:white"><b>Packaging</b></p> <p style="color:white"> 10 gm |50 gm | 100 gm | 200 gm | 500gm |1 Kg</p>   <p style="color:white"><b>Bulk Packing:</b></p> <p style="color:white">  10kg, 20kg & 25kg</p> </div>
							</div>
						</a>
					</div>
				</div>
				<div class="col-sm-6 col-md-3 manufacturing"> 
					<div class="box-image-4" style="background: gray;border-style: solid;">
						<a href="{{ url('/sambar-masala-manufacturer-exporter-from-india') }}" title="Pratap Enterprises Products">
							<div class="media">  <img src="{{ url('/') }}/img/webp/Authentic-Sambar-Masala-from-Pratap-enterprises.webp" alt="Authentic Sambar Masala from Pratap enterprises"class="img-responsive"> </div>
							<div class="body">
								<div class="content"> <h4 class="title">Sambar masala</h4><p style="color:white"><b>Packaging</b></p> <p style="color:white"> 10 gm |50 gm | 100 gm | 200 gm | 500gm |1 Kg</p>   <p style="color:white"><b>Bulk Packing:</b></p> <p style="color:white">  10kg, 20kg & 25kg</p> </div>
							</div>
						</a>
					</div>
				</div>
				<div class="col-sm-6 col-md-3 manufacturing"> 
					<div class="box-image-4" style="background: gray;border-style: solid;">
						<a href="{{ url('/biryani-masala-manufacturer-exporter-from-india') }}" title="Pratap Enterprises Products">
							<div class="media">  <img src="{{ url('/') }}/img/webp/Biryani-Masala-from-Pratap-enterprises.webp" alt="Biryani Masala from Pratap enterprises"  class="img-responsive"> </div>
							<div class="body">
								<div class="content"> <h4 class="title">Biryani masala</h4><p style="color:white"><b>Packaging</b></p> <p style="color:white"> 10 gm |50 gm | 100 gm | 200 gm | 500gm |1 Kg</p>   <p style="color:white"><b>Bulk Packing:</b></p> <p style="color:white">  10kg, 20kg & 25kg</p> </div>
							</div>
						</a>
					</div>
				</div>
				<div class="col-sm-6 col-md-3 manufacturing"> 
					<div class="box-image-4" style="background: gray;border-style: solid;">
						<a href="{{ url('/chole-masala-manufacturer-exporter-in-india') }}" title="Pratap Enterprises Products">
							<div class="media">  <img src="{{ url('/') }}/img/webp/Chole-Masala-from-Pratap-enterprises.webp" alt="Chole Masala from Pratap enterprises"  class="img-responsive"> </div>
							<div class="body">
								<div class="content"> <h4 class="title">Chole masala</h4> <p style="color:white"><b>Packaging</b></p> <p style="color:white"> 10 gm |50 gm | 100 gm | 200 gm | 500gm |1 Kg</p>   <p style="color:white"><b>Bulk Packing:</b></p> <p style="color:white">  10kg, 20kg & 25kg</p></div>
							</div>
						</a>
					</div>
				</div>
				<div class="col-sm-6 col-md-3 manufacturing"> 
					<div class="box-image-4" style="background: gray;border-style: solid;">
						<a href="{{ url('/paneer-masala-manufacturer-exporter-from-india') }}" title="Pratap Enterprises Products">
							<div class="media">  <img src="{{ url('/') }}/img/webp/Paneer-Masala-from-Pratap-enterprises.webp" alt="Paneer Masala from Pratap enterprises"lass="img-responsive"> </div>
							<div class="body">
								<div class="content"> <h4 class="title">Panner masala</h4> <p style="color:white"><b>Packaging</b></p> <p style="color:white"> 10 gm |50 gm | 100 gm | 200 gm | 500gm |1 Kg</p>   <p style="color:white"><b>Bulk Packing:</b></p> <p style="color:white">  10kg, 20kg & 25kg</p></div>
							</div>
						</a>
					</div>
				</div>
				<div class="col-sm-6 col-md-3 manufacturing"> 
					<div class="box-image-4" style="background: gray;border-style: solid;">
						<a href="{{ url('/sabji-masala-manufacturer-exporter-india') }}" title="Pratap Enterprises Products">
							<div class="media">  <img src="{{ url('/') }}/img/webp/Sabji-Masala-from-Pratap-enterprises.webp" alt="Sabji Masala from Pratap enterprises"class="img-responsive"> </div>
							<div class="body">
								<div class="content"> <h4 class="title">Sabji Masala</h4><p style="color:white"><b>Packaging</b></p> <p style="color:white"> 10 gm |50 gm | 100 gm | 200 gm | 500gm |1 Kg</p>   <p style="color:white"><b>Bulk Packing:</b></p> <p style="color:white">  10kg, 20kg & 25kg</p> </div>
							</div>
						</a>
					</div>
				</div>
				<div class="col-sm-6 col-md-3 manufacturing"> 
					<div class="box-image-4" style="background: gray;border-style: solid;">
						<a href="{{ url('/kitchen-king-masala-manufacturer-exporter-from-india') }}" title="Pratap Enterprises Products">
							<div class="media">  <img src="{{ url('/') }}/img/webp/Kitchen-King-Masala-from-Pratap-enterprises.webp" alt="Kitchen King Masala from Pratap enterprises"  class="img-responsive"> </div>
							<div class="body">
								<div class="content"> <h4 class="title">Kitchen king masala</h4> <p style="color:white"><b>Packaging</b></p> <p style="color:white"> 10 gm |50 gm | 100 gm | 200 gm | 500gm |1 Kg</p>   <p style="color:white"><b>Bulk Packing:</b></p> <p style="color:white">  10kg, 20kg & 25kg</p></div>
							</div>
						</a>
					</div>
				</div>

				
				<div class="col-sm-6 col-md-3 manufacturing"> 
					<div class="box-image-4" style="background: gray;border-style: solid;">
						<a href="{{ url('/chat-masala-manufacturer-exporter-from-india') }}" title="Pratap Enterprises Products">
							<div class="media">  <img src="{{ url('/') }}/img/webp/Chat-Masala-from-Pratap-enterprises.webp" alt="Chat Masala from Pratap enterprises" class="img-responsive"> </div>
							<div class="body">
								<div class="content"> <h4 class="title">Chat masala</h4><p style="color:white"><b>Packaging</b></p> <p style="color:white"> 10 gm |50 gm | 100 gm | 200 gm | 500gm |1 Kg</p>   <p style="color:white"><b>Bulk Packing:</b></p> <p style="color:white">  10kg, 20kg & 25kg</p> </div>
							</div>
						</a>
					</div>
				</div> 
			 
				 


			</div>
		</div>
	</div>	

 
   
 
 

 
@include('user.footer')