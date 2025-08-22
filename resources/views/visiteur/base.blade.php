	<!DOCTYPE html>
	<html lang="zxx" class="no-js">
	<head>
		<!-- Mobile Specific Meta -->
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		<!-- Favicon-->
		<link rel="shortcut icon" href="img/fav.png">
		<!-- Author Meta -->
		<meta name="author" content="colorlib">
		<!-- Meta Description -->
		<meta name="description" content="">
		<!-- Meta Keyword -->
		<meta name="keywords" content="">
		<!-- meta character set -->
		<meta charset="UTF-8">
		<!-- Site Title -->
		<title>Travel</title>

		<link href="https://fonts.googleapis.com/css?family=Poppins:100,200,400,300,500,600,700" rel="stylesheet"> 
			<!--
			CSS
			============================================= -->
			<link rel="stylesheet" href="{{ asset('sitev/css/linearicons.css') }}">
<link rel="stylesheet" href="{{ asset('sitev/css/font-awesome.min.css') }}">
<link rel="stylesheet" href="{{ asset('sitev/css/bootstrap.css') }}">
<link rel="stylesheet" href="{{ asset('sitev/css/magnific-popup.css') }}">
<link rel="stylesheet" href="{{ asset('sitev/css/jquery-ui.css') }}">				
<link rel="stylesheet" href="{{ asset('sitev/css/nice-select.css') }}">							
<link rel="stylesheet" href="{{ asset('sitev/css/animate.min.css') }}">
<link rel="stylesheet" href="{{ asset('sitev/css/owl.carousel.css') }}">				
<link rel="stylesheet" href="{{ asset('sitev/css/main.css') }}">

		</head>
		<body>	
			<header id="header">
				<div class="header-top">
					<div class="container">
			  		<div class="row align-items-center">
			  			
			  			
			  		</div>			  					
					</div>
				</div>
				<div class="container main-menu">
					<div class="row align-items-center justify-content-between d-flex">
				      <div id="logo">
				        <h2 class="text-white">site touristique</h2>
				      </div>
				      <nav id="nav-menu-container">
				       <ul class="nav-menu">
    <li><a href="{{ route('visiteur.dashboard') }}">Accueil</a></li>
    <li><a href="{{ route('contact.show') }}">Contact</a></li>

    @auth('visiteur')
        <!-- Si le visiteur est connecté -->
        <li>
            <form action="{{ route('visiteur.logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-link nav-link text-white" style="display: inline; padding: 0; border: none; background: none; color: inherit;">
                    Se déconnecter
                </button>
            </form>
        </li>
    @else
        <!-- Si le visiteur n'est pas connecté -->
        <li><a href="{{ route('visiteur.login') }}">Se connecter</a></li>
    @endauth
</ul>

				      </nav><!-- #nav-menu-container -->					      		  
					</div>
				</div>
			</header>

            @yield('content')
					
			<footer class="footer-area section-gap">
				<div class="container">

					
					<div class="row footer-bottom d-flex justify-content-between align-items-center">
						<p class="col-lg-8 col-sm-12 footer-text m-0"><!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved | This template is made with <i class="fa fa-heart-o" aria-hidden="true"></i> by <a href="https://colorlib.com" target="_blank">Colorlib</a>
<!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. --></p>
						<div class="col-lg-4 col-sm-12 footer-social">
							<a href="#"><i class="fa fa-facebook"></i></a>
							<a href="#"><i class="fa fa-twitter"></i></a>
							<a href="#"><i class="fa fa-dribbble"></i></a>
							<a href="#"><i class="fa fa-behance"></i></a>
						</div>
					</div>
				</div>
			</footer>
			<!-- End footer Area -->	

			<script src="{{ asset('sitev/js/vendor/jquery-2.2.4.min.js') }}"></script>
<script src="{{ asset('sitev/js/popper.min.js') }}"></script>
<script src="{{ asset('sitev/js/vendor/bootstrap.min.js') }}"></script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBhOdIF3Y9382fqJYt5I_sswSrEw5eihAA"></script>
<script src="{{ asset('sitev/js/jquery-ui.js') }}"></script>
<script src="{{ asset('sitev/js/easing.min.js') }}"></script>
<script src="{{ asset('sitev/js/hoverIntent.js') }}"></script>
<script src="{{ asset('sitev/js/superfish.min.js') }}"></script>
<script src="{{ asset('sitev/js/jquery.ajaxchimp.min.js') }}"></script>
<script src="{{ asset('sitev/js/jquery.magnific-popup.min.js') }}"></script>
<script src="{{ asset('sitev/js/jquery.nice-select.min.js') }}"></script>
<script src="{{ asset('sitev/js/owl.carousel.min.js') }}"></script>
<script src="{{ asset('sitev/js/mail-script.js') }}"></script>
<script src="{{ asset('sitev/js/main.js') }}"></script>

		</body>
	</html>