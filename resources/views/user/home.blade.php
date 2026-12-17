@extends('layout.user')

@section('content')
		<!-- START HERO -->
		<section class="home_bg hb_height">
			<div class="container">
				<div class="row align-items-center g-4">
				  <div class="col-lg-6 col-sm-12 col-xs-12">
					<div class="hero-text">
						<h1><span>BananaKu</span> Keripik Pisang Renyah</h1>
						<p>Nikmati keripik pisang renyah, lezat, dan tersedia dalam berbagai pilihan rasa. Cocok menemani waktu santai bersama keluarga dan teman.</p>
					</div>
					<div class="home_sb">
						<form action="{{ route('user.katalog') }}" method="GET" class="banner_subs">
							<input type="text" name="q" class="form-control home_si" placeholder="Cari keripik pisang favoritmu...">
							<button type="submit" class="subscribe__btn">Cari Produk <i class="fa fa-paper-plane-o"></i></button>
						</form>
					</div>
				  </div>
				  <div class="col-lg-6 col-sm-12 col-xs-12">
					<div class="hero-text-img">
						<img src="{{ asset('assetsUser/img/banana-varieties.png') }}" class="img-fluid" alt="Varian Keripik Pisang BananaKu" />
						<div class="home_ps">
							<span class="ti-package"></span>
							<div>
								<h2>{{ $totalKategori ?? 5 }}</h2>
								<p>Varian rasa keripik pisang</p>
							</div>
						</div>
					</div>
				  </div>
				</div>
			</div>
		</section>
		<!-- END HERO -->

		<!-- START COUNTER -->
		<section class="count_area counter_feature">
			<div class="container">
				<div class="row g-3">
					<div class="col-lg-3 col-sm-6 col-xs-12">
						<div class="single-counter">
							<span class="ti-bag sc_one"></span>
							<div>
								<h2 class="counter-num">{{ $totalProduk ?? 5 }}</h2>
								<p>Produk keripik pisang</p>
							</div>
						</div>
					</div>
					<div class="col-lg-3 col-sm-6 col-xs-12">
						<div class="single-counter">
							<span class="ti-medall-alt sc_two"></span>
							<div>
								<h2 class="counter-num">{{ $totalKategori ?? 5 }}</h2>
								<p>Varian rasa</p>
							</div>
						</div>
					</div>
					<div class="col-lg-3 col-sm-6 col-xs-12">
						<div class="single-counter">
							<span class="ti-thumb-up sc_three"></span>
							<div>
								<h2>100%</h2>
								<p>Pisang pilihan</p>
							</div>
						</div>
					</div>
					<div class="col-lg-3 col-sm-6 col-xs-12">
						<div class="single-counter">
							<span class="ti-check-box sc_four"></span>
							<div>
								<h2 class="counter-num">{{ $produkTersedia ?? 5 }}</h2>
								<p>Produk ready stok</p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- END COUNTER -->
@endsection
