<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="description" content="@yield('meta_description', 'Digi-Tech')">
	<title>@yield('title', 'Digi-Tech')</title>
	<!-- CSS Files -->
	<link rel="stylesheet" href="{{ asset('template/css/bootstrap.min.css') }}">
	<link rel="stylesheet" href="{{ asset('template/css/animate.min.css') }}">
	<link rel="stylesheet" href="{{ asset('template/css/font-awesome.min.css') }}">
	<link rel="stylesheet" href="{{ asset('template/css/flaticon-set.css') }}">
	<link rel="stylesheet" href="{{ asset('template/css/helper.css') }}">
	<link rel="stylesheet" href="{{ asset('template/css/magnific-popup.css') }}">
	<link rel="stylesheet" href="{{ asset('template/css/style.css') }}">
	<link rel="stylesheet" href="{{ asset('template/css/swiper-bundle.min.css') }}">
	<link rel="stylesheet" href="{{ asset('template/css/validnavs.css') }}">
	<link rel="stylesheet" href="{{ asset('template/css/unit-test.css') }}">
	@stack('styles')
</head>
<body style="background-color: #000;">
	 <!-- Preloader Start -->
	 <div id="preloader">
		  <div class="dixor-loader-inner">
			  <div class="dixor-loader">
				  <span class="dixor-loader-item"></span>
				  <span class="dixor-loader-item"></span>
				  <span class="dixor-loader-item"></span>
				  <span class="dixor-loader-item"></span>
				  <span class="dixor-loader-item"></span>
				  <span class="dixor-loader-item"></span>
				  <span class="dixor-loader-item"></span>
				  <span class="dixor-loader-item"></span>
			  </div>
		  </div>
	  </div>
	 <!-- Preloader End -->
	@if (Request::is('/'))
		@include('layouts.header')
		@yield('content')
		{{-- No footer for welcome page --}}
	@else
		@include('layouts.header')
		@yield('content')
		@include('layouts.footer')
	@endif
	<!-- JS Files -->
	<script src="{{ asset('template/js/jquery-3.7.1.min.js') }}"></script>
	<script src="{{ asset('template/js/bootstrap.bundle.min.js') }}"></script>
	<script src="{{ asset('template/js/imagesloaded.pkgd.min.js') }}"></script>
	<script src="{{ asset('template/js/isotope.pkgd.min.js') }}"></script>
	<script src="{{ asset('template/js/magnific-popup.min.js') }}"></script>
	<script src="{{ asset('template/js/swiper-bundle.min.js') }}"></script>
	<script src="{{ asset('template/js/wow.min.js') }}"></script>
	<script src="{{ asset('template/js/gsap.js') }}"></script>
	<script src="{{ asset('template/js/gsap-init.js') }}"></script>
	<script src="{{ asset('template/js/ScrollTrigger.min.js') }}"></script>
	<script src="{{ asset('template/js/SplitText.min.js') }}"></script>
	<script src="{{ asset('template/js/ScrollOnReveal.js') }}"></script>
	<script src="{{ asset('template/js/ScrollSmoother.min.js') }}"></script>
	<script src="{{ asset('template/js/main.js') }}"></script>
	<script src="{{ asset('template/js/validnavs.js') }}"></script>
	@stack('scripts')
	<script>
		document.addEventListener('DOMContentLoaded', function() {
			setTimeout(function() {
				var preloader = document.getElementById('preloader');
				if (preloader) {
					preloader.style.display = 'none';
				}
			}, 1000);
		});
	</script>
</body>
</html>
