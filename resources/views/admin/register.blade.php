<!DOCTYPE html>
<html lang="en">

<head>

	<title>:: Registration Page ::</title>
	 
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	{{-- <meta name="description" content="Flash Able Bootstrap admin template made using Bootstrap 4 and it has huge amount of ready made feature, UI components, pages which completely fulfills any dashboard needs." />
	<meta name="keywords" content="admin templates, bootstrap admin templates, bootstrap 4, dashboard, dashboard templets, sass admin templets, html admin templates, responsive, bootstrap admin templates free download,premium bootstrap admin templates, Flash Able, Flash Able bootstrap admin template">
	<meta name="author" content="Codedthemes" /> --}}

	<!-- Favicon icon -->
	<link rel="icon" href="{{ url('/') }}/fav.png" type="image/x-icon">
	<!-- fontawesome icon -->
	<link rel="stylesheet" href="{{ asset('admin/assets/fonts/fontawesome/css/fontawesome-all.min.css') }}">
	<link rel="stylesheet" href="{{ asset('admin/assets/plugins/animation/css/animate.min.css') }}">
	<link rel="stylesheet" href="{{ asset('admin/assets/css/style.css') }}">
	 




</head>

<!-- [ auth-signin ] start -->
<div class="auth-wrapper">
	<div class="auth-content container">
		<div class="row justify-content-center	">
			<div class="col-6">
				<div class="card">
					<div class="row align-items-center">
						
							<div class="col-md-12">
							<div class="card-body">
								<img src="{{ url('/') }}/logo.png" alt="" class="img-fluid mb-4">
								<h4 class="mb-3 f-w-400">Register your account</h4>
								<form action="{{ route('register.store')}}" method="post">
									@csrf
		
									<div class="input-group mb-2">
									<div class="input-group-prepend">
										<span class="input-group-text"><i class="feather icon-user"></i></span>
									</div>
									<input type="text" class="form-control" placeholder="Enter name" name="name">
									 @error('name')
									 <p class="text-danger mb-1">{{ $message }}</p>
									 @enderror
								</div>
								<div class="input-group mb-2">
									<div class="input-group-prepend">
										<span class="input-group-text"><i class="feather icon-mail"></i></span>
									</div>
									<input type="email" class="form-control" placeholder="Email address" name="email">
									 @error('email')
									 <p class="text-danger mb-1">{{ $message }}</p>
																   @enderror
								</div>
								<div class="input-group mb-3">
									<div class="input-group-prepend">
										<span class="input-group-text"><i class="feather icon-lock"></i></span>
									</div>
									<input type="password" class="form-control" placeholder="Password"name="password">
									 @error('password')
									 <p class="text-danger mb-1">{{ $message }}</p>
									 @enderror
								</div>
								<div class="input-group mb-3">
									<div class="input-group-prepend">
										<span class="input-group-text"><i class="feather icon-lock"></i></span>
									</div>
									<input type="password" class="form-control" placeholder="Password"name="password_confirmation">
									 @error('password')
									 <p class="text-danger mb-1">{{ $message }}</p>
									 @enderror
								</div>
								
								 
								<button class="btn btn-primary mb-4">Login</button>
								 
								</form>
							</div>
						</div>
						
					</div>
				</div>
			</div>
		</div>
		
	</div>
</div>
<!-- [ auth-signin ] end -->

<!-- Required Js -->
 



<script src="{{ asset('admin/assets/js/vendor-all.min.js') }}"></script>
<script src="{{ asset('admin/assets/plugins/bootstrap/js/bootstrap.min.js') }}"></script>

 




 

</body>

</html>
