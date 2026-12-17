<!DOCTYPE html>
<html lang="id">

	<head>
		<!-- Meta -->
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		<meta name="description" content="BananaKu - Toko Snack Keripik Pisang Renyah dan Gurih">
		<meta name="keywords" content="BananaKu, keripik pisang, snack, makanan ringan">
		<!-- SITE TITLE -->
		<title>@yield('title', 'BananaKu - Keripik Pisang Renyah')</title>
		<link rel="icon" type="image/jpeg" href="{{ asset('assetsUser/img/logo-bananaku.jpg') }}">
		<!-- Latest Bootstrap min CSS -->
		<link rel="stylesheet" href="{{ asset('assetsUser/bootstrap/css/bootstrap.min.css') }}">
		<!-- Google Font -->
		<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&display=swap" rel="stylesheet">
		<link href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
		<!-- Font Awesome CSS -->
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
		<link rel="stylesheet" href="{{ asset('assetsUser/fonts/font-awesome.min.css') }}">
		<link rel="stylesheet" href="{{ asset('assetsUser/fonts/themify-icons.css') }}">
		<!-- owl carousel Css -->
		<link rel="stylesheet" href="{{ asset('assetsUser/owlcarousel/css/owl.carousel.css') }}">
		<link rel="stylesheet" href="{{ asset('assetsUser/owlcarousel/css/owl.theme.css') }}">
		<!-- jquery-simple-mobilemenu Css -->
		<link rel="stylesheet" href="{{ asset('assetsUser/css/jquery-simple-mobilemenu.css') }}">
		<!-- MAGNIFIC CSS -->
		<link rel="stylesheet" href="{{ asset('assetsUser/css/magnific-popup.css') }}">
		<!-- animate CSS -->
		<link rel="stylesheet" href="{{ asset('assetsUser/css/animate.css') }}">
		<!-- Style CSS -->
		<link rel="stylesheet" href="{{ asset('assetsUser/css/style.css') }}">
		@stack('styles')
	</head>

	<body data-spy="scroll" data-offset="80">

		<!-- START PRELOADER -->
		<div class="preloaders">
			<span class="loader"></span>
		</div>
		<!-- END PRELOADER -->

		<!-- START NAVBAR -->
		<div id="navigation" class="navbar-light bg-faded site-navigation">
			<div class="container">
				<div class="bk-navbar-inner">
					<div class="site-logo">
						<a href="{{ route('user.beranda') }}" class="bk-brand-link">
							<img src="{{ asset('assetsUser/img/logo-bananaku.jpg') }}" alt="Logo BananaKu" class="bk-brand-logo">
							<span>
								<span class="bk-brand-name">BananaKu</span>
								<span class="bk-brand-tag">Kriuk &amp; Gurih</span>
							</span>
						</a>
					</div>

					<div class="d-none d-lg-flex align-items-center justify-content-center">
						<nav id="main-menu">
							<ul>
								<li><a href="{{ route('user.beranda') }}" class="{{ request()->routeIs('user.beranda') ? 'active' : '' }}">Home</a></li>
								<li><a href="{{ route('user.katalog') }}" class="{{ request()->routeIs('user.katalog') ? 'active' : '' }}">Katalog Snack</a></li>
								<li><a href="{{ route('user.keranjang') }}" class="{{ request()->routeIs('user.keranjang') ? 'active' : '' }}">Keranjang</a></li>
								@auth
									<li><a href="{{ route('user.riwayat-pesanan') }}" class="{{ request()->routeIs('user.riwayat-pesanan') ? 'active' : '' }}">Riwayat Pesanan</a></li>
								@endauth
							</ul>
						</nav>
					</div>

					<div class="bk-nav-actions d-none d-lg-flex">
						@guest
							<a href="{{ route('login') }}" class="header-btn">Sign In</a>
							<a href="{{ route('register') }}" class="btn_one">Sign Up</a>
						@endguest

						@auth
							@if (Auth::user()->isAdmin())
								<a href="{{ route('admin.dashboard') }}" class="bk-user-pill">
									<i class="fa-solid fa-gauge-high"></i> Admin
								</a>
							@endif
							<a href="{{ route('profile.edit') }}" class="bk-user-pill">
								<i class="fa-regular fa-user"></i> {{ Str::before(Auth::user()->name, ' ') }}
							</a>

							<form action="{{ route('logout') }}" method="POST" class="d-inline m-0">
								@csrf
								<button type="submit" class="btn_one">Logout</button>
							</form>
						@endauth
					</div>
				</div>

				<ul class="mobile_menu">
					<li><a href="{{ route('user.beranda') }}">Home</a></li>
					<li><a href="{{ route('user.katalog') }}">Katalog Snack</a></li>
					<li><a href="{{ route('user.keranjang') }}">Keranjang</a></li>

					@guest
						<li><a href="{{ route('login') }}">Sign In</a></li>
						<li><a href="{{ route('register') }}">Sign Up</a></li>
					@endguest

					@auth
						<li><a href="{{ route('user.riwayat-pesanan') }}">Riwayat Pesanan</a></li>
						<li><a href="{{ route('profile.edit') }}">Profil Saya</a></li>
						@if (Auth::user()->isAdmin())
							<li><a href="{{ route('admin.dashboard') }}">Admin Dashboard</a></li>
						@endif
						<li>
							<form action="{{ route('logout') }}" method="POST">
								@csrf
								<a href="{{ route('logout') }}"
									onclick="event.preventDefault(); this.closest('form').submit();">Logout</a>
							</form>
						</li>
					@endauth
				</ul>
			</div>
		</div>
		<!-- END NAVBAR -->

		<!-- START MAIN CONTENT -->
		@yield('content')
		<!-- END MAIN CONTENT -->

		<!-- START FOOTER -->
		<div class="footer">
			<div class="container">
				<div class="row g-4">
					<div class="col-lg-4 col-sm-6 col-xs-12">
						<div class="single_footer">
							<a href="{{ route('user.beranda') }}" class="bk-brand-link mb-3">
								<img src="{{ asset('assetsUser/img/logo-bananaku.jpg') }}" alt="Logo BananaKu" class="bk-brand-logo mb-0">
								<span>
									<span class="bk-brand-name">BananaKu</span>
									<span class="bk-brand-tag">Kriuk &amp; Gurih</span>
								</span>
							</a>
							<p>BananaKu menghadirkan keripik pisang berkualitas dengan rasa renyah, gurih, dan manis yang cocok menemani waktu santai bersama keluarga dan sahabat.</p>
							<div class="social_profile">
								<ul>
									<li><a class="f_facebook" href="#" aria-label="X"><i class="fa-solid fa-x"></i></a></li>
									<li><a class="f_twitter" href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a></li>
									<li><a class="f_instagram" href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a></li>
									<li><a class="f_linkedin" href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a></li>
								</ul>
							</div>
						</div>
					</div>
					<div class="col-lg-2 col-sm-6 col-xs-12">
						<div class="single_footer">
							<h4>Navigasi</h4>
							<ul>
								<li><a href="{{ route('user.beranda') }}">Home</a></li>
								<li><a href="{{ route('user.katalog') }}">Katalog Snack</a></li>
								<li><a href="{{ route('user.keranjang') }}">Keranjang</a></li>
								@auth
									<li><a href="{{ route('user.riwayat-pesanan') }}">Riwayat Pesanan</a></li>
									@if (Auth::user()->isAdmin())
										<li><a href="{{ route('admin.dashboard') }}">Panel Admin</a></li>
									@endif
								@endauth
							</ul>
						</div>
					</div>
					<div class="col-lg-3 col-sm-6 col-xs-12">
						<div class="single_footer">
							<h4>Varian Rasa</h4>
							<ul>
								<li><a href="{{ route('user.katalog', ['kategori' => 'Original']) }}">Keripik Pisang Original</a></li>
								<li><a href="{{ route('user.katalog', ['kategori' => 'Coklat']) }}">Keripik Pisang Coklat</a></li>
								<li><a href="{{ route('user.katalog', ['kategori' => 'Keju']) }}">Keripik Pisang Keju</a></li>
								<li><a href="{{ route('user.katalog', ['kategori' => 'Pedas Manis']) }}">Keripik Pisang Pedas Manis</a></li>
								<li><a href="{{ route('user.katalog', ['kategori' => 'Balado']) }}">Keripik Pisang Balado</a></li>
							</ul>
						</div>
					</div>
					<div class="col-lg-3 col-sm-6 col-xs-12">
						<div class="single_footer">
							<h4>Info Kontak</h4>
							<div class="sf_contact">
								<span class="ti-map"></span>
								<p>Indonesia</p>
							</div>
							<div class="sf_contact">
								<span class="ti-mobile"></span>
								<p>Layanan Pelanggan BananaKu</p>
							</div>
							<div class="sf_contact">
								<span class="ti-email"></span>
								<p><a href="mailto:bananaku@gmail.com">bananaku@gmail.com</a></p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- END FOOTER -->

		<!-- START FOOTER COPYRIGHT -->
		<div class="foot_copy">
			<div class="footer_copyright">
				<p>&copy; 2026 BananaKu. All Rights Reserved.</p>
			</div>
		</div>
		<!-- END FOOTER COPYRIGHT -->

		<!-- Latest jQuery -->
		<script src="{{ asset('assetsUser/js/jquery-1.12.4.min.js') }}"></script>
		<!-- Latest compiled and minified Bootstrap -->
		<script src="{{ asset('assetsUser/bootstrap/js/bootstrap.min.js') }}"></script>
		<!-- modernizer JS -->
		<script src="{{ asset('assetsUser/js/modernizr-2.8.3.min.js') }}"></script>
		<!-- jquery-simple-mobilemenu.min -->
		<script src="{{ asset('assetsUser/js/jquery-simple-mobilemenu.js') }}"></script>
		<!-- owl-carousel min js -->
		<script src="{{ asset('assetsUser/owlcarousel/js/owl.carousel.min.js') }}"></script>
		<!-- magnific-popup js -->
		<script src="{{ asset('assetsUser/js/jquery.magnific-popup.min.js') }}"></script>
		<!-- countTo js -->
		<script src="{{ asset('assetsUser/js/jquery.inview.min.js') }}"></script>
		<!-- scrolltopcontrol js -->
		<script src="{{ asset('assetsUser/js/scrolltopcontrol.js') }}"></script>
		<!-- WOW - Reveal Animations When You Scroll -->
		<script src="{{ asset('assetsUser/js/wow.min.js') }}"></script>
		<!-- scripts js -->
		<script src="{{ asset('assetsUser/js/scripts.js') }}"></script>
		@stack('scripts')
	</body>
</html>
