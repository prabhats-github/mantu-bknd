<!--========================================================= 
Item Name: Mantu - eCommerce HTML Template
Author: Prabhat And Rohit 
Version: 1.0
Copyright 2026
============================================================-->
<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="keywords"
		content="ecommerce, store, mart, fashion, grocery, super store, market, organic food, super market">
	<meta name="description" content="Best multipurpose ecommerce html template for your online store.">
	<meta name="author" content="Maraviya Infotech">

	<title>Mantu - eCommerce HTML Template.</title>

	<!-- App favicon -->
	<link rel="shortcut icon" href="{{ asset('assets/frontend/img/favicon/favicon.png') }}">

	<!-- Icon CSS -->
	<link href="{{ asset('assets/frontend/css/vendor/materialdesignicons.min.css') }}" rel="stylesheet">
	<link href="{{ asset('assets/frontend/css/vendor/remixicon.css') }}" rel="stylesheet">

	<!-- Vendor -->
	<link href="{{ asset('assets/frontend/css/vendor/bootstrap.min.css') }}" rel="stylesheet">
	<link href="{{ asset('assets/frontend/css/vendor/animate.min.css') }}" rel="stylesheet">
	<link href="{{ asset('assets/frontend/css/vendor/owl.carousel.min.css') }}" rel="stylesheet">
	<link href="{{ asset('assets/frontend/css/vendor/slick.min.css') }}" rel="stylesheet">
	<link href="{{ asset('assets/frontend/css/vendor/swiper-bundle.min.css') }}" rel="stylesheet">
	<link href="{{ asset('assets/frontend/css/vendor/nouislider.css') }}" rel="stylesheet">

	<!-- Main CSS -->
	<link id="mainCss" href="{{ asset('assets/frontend/css/style.css') }}" rel="stylesheet">
</head>

<body data-mn-mode="light">

	<main class="wrapper sb-default">

		<!-- Loader -->
		<div id="mn-overlay">
			<div class="loader">
				<img src="{{ asset('assets/frontend/img/logo/loader.png') }}" alt="loader">
				<span class="shape"></span>
			</div>
		</div>

		<!-- Sidebar -->
		<div class="mn-sidebar-overlay"></div>
		<div class="mn-sidebar">
			<div class="mn-sidebar-body">
				<button type="button" class="side-close" title="Close"></button>
				<ul class="mn-sb-list">
					<li class="mn-sb-title condense"><span>Fashion</span></li>
					<li class="mn-sb-item sb-drop-item">
						<a href="javascript:void(0)" class="mn-drop-toggle">
							<img src="{{ asset('assets/frontend/img/icons/clothes-2.svg') }}" alt="clothes">
							<span class="condense">Clothes<i class="drop-arrow ri-arrow-down-s-line"></i></span>
						</a>
						<ul class="mn-sb-drop">
							<li class="list">
								<a href="shop-right-sidebar.html" class="mn-page-link drop">T-shirts</a>
							</li>
							<li class="list">
								<a href="shop-right-sidebar.html" class="mn-page-link drop">Shirts</a>
							</li>
							<li class="list">
								<a href="shop-right-sidebar.html" class="mn-page-link drop">gowns</a>
							</li>
							<li class="list">
								<a href="shop-right-sidebar.html" class="mn-page-link drop">Dresses</a>
							</li>
							<li class="list">
								<a href="shop-right-sidebar.html" class="mn-page-link drop">sharees</a>
							</li>
							<li class="list">
								<a href="shop-right-sidebar.html" class="mn-page-link drop">jeans</a>
							</li>
						</ul>
					</li>
					<li class="mn-sb-item sb-drop-item">
						<a href="shop-right-sidebar.html" class="mn-drop-toggle">
							<img src="{{ asset('assets/frontend/img/icons/shoes.svg') }}" alt="clothes">
							<span class="condense">Shoes</span>
						</a>
					</li>
					<li class="mn-sb-item sb-drop-item">
						<a href="shop-right-sidebar.html" class="mn-drop-toggle">
							<img src="{{ asset('assets/frontend/img/icons/glasses.svg') }}" alt="glasses">
							<span class="condense">glasses</span>
						</a>
					</li>
					<li class="mn-sb-item sb-drop-item">
						<a href="javascript:void(0)" class="mn-drop-toggle">
							<img src="{{ asset('assets/frontend/img/icons/bag.svg') }}" alt="bag">
							<span class="condense">Bags<i class="drop-arrow ri-arrow-down-s-line"></i></span>
						</a>
						<ul class="mn-sb-drop">
							<li class="list">
								<a href="shop-right-sidebar.html" class="mn-page-link drop">Purse</a>
							</li>
							<li class="list">
								<a href="shop-right-sidebar.html" class="mn-page-link drop">Bags</a>
							</li>
							<li class="list">
								<a href="shop-right-sidebar.html" class="mn-page-link drop">wallet</a>
							</li>
						</ul>
					</li>
					<li class="mn-sb-item sb-drop-item">
						<a href="shop-right-sidebar.html" class="mn-drop-toggle">
							<img src="{{ asset('assets/frontend/img/icons/hat.svg') }}" alt="hat">
							<span class="condense">Hat</span>
						</a>
					</li>
					<li class="mn-sb-item sb-drop-item">
						<a href="javascript:void(0)" class="mn-drop-toggle">
							<img src="{{ asset('assets/frontend/img/icons/makeup.svg') }}" alt="makeup">
							<span class="condense">Makeup<i class="drop-arrow ri-arrow-down-s-line"></i></span>
						</a>
						<ul class="mn-sb-drop">
							<li class="list">
								<a href="shop-right-sidebar.html" class="mn-page-link drop">Lipstick</a>
							</li>
							<li class="list">
								<a href="shop-right-sidebar.html" class="mn-page-link drop">eye liner</a>
							</li>
							<li class="list">
								<a href="shop-right-sidebar.html" class="mn-page-link drop">nail paint</a>
							</li>
							<li class="list">
								<a href="shop-right-sidebar.html" class="mn-page-link drop">Makeup kit</a>
							</li>
						</ul>
					</li>
					<li class="mn-sb-item sb-drop-item">
						<a href="javascript:void(0)" class="mn-drop-toggle">
							<img src="{{ asset('assets/frontend/img/icons/cosmetics.svg') }}" alt="cosmetics">
							<span class="condense">Cosmetics<i class="drop-arrow ri-arrow-down-s-line"></i></span>
						</a>
						<ul class="mn-sb-drop">
							<li class="list">
								<a href="shop-right-sidebar.html" class="mn-page-link drop">Shampoo</a>
							</li>
							<li class="list">
								<a href="shop-right-sidebar.html" class="mn-page-link drop">face wash</a>
							</li>
							<li class="list">
								<a href="shop-right-sidebar.html" class="mn-page-link drop">body wash</a>
							</li>
							<li class="list">
								<a href="shop-right-sidebar.html" class="mn-page-link drop">sunscreen</a>
							</li>
							<li class="list">
								<a href="shop-right-sidebar.html" class="mn-page-link drop">serum</a>
							</li>
						</ul>
					</li>
					<li class="mn-sb-title condense"><span>Bakery</span></li>
					<li class="mn-sb-item sb-drop-item">
						<a href="javascript:void(0)" class="mn-drop-toggle">
							<img src="{{ asset('assets/frontend/img/icons/cake.svg') }}" alt="Cake">
							<span class="condense">Cake<i class="drop-arrow ri-arrow-down-s-line"></i></span>
						</a>
						<ul class="mn-sb-drop">
							<li class="list">
								<a href="shop-right-sidebar.html" class="mn-page-link drop">cup cake</a>
							</li>
							<li class="list">
								<a href="shop-right-sidebar.html" class="mn-page-link drop">pastry</a>
							</li>
							<li class="list">
								<a href="shop-right-sidebar.html" class="mn-page-link drop">Cake</a>
							</li>
						</ul>
					</li>
					<li class="mn-sb-item sb-drop-item">
						<a href="shop-right-sidebar.html" class="mn-drop-toggle">
							<img src="{{ asset('assets/frontend/img/icons/bread.svg') }}" alt="Bread">
							<span class="condense">Bread</span>
						</a>
					</li>
					<li class="mn-sb-title condense"><span>Vegetables</span></li>
					<li class="mn-sb-item sb-drop-item">
						<a href="javascript:void(0)" class="mn-drop-toggle">
							<img src="{{ asset('assets/frontend/img/icons/tuber.svg') }}" alt="tuber">
							<span class="condense">tuber root<i class="drop-arrow ri-arrow-down-s-line"></i></span>
						</a>
						<ul class="mn-sb-drop">
							<li class="list">
								<a href="shop-right-sidebar.html" class="mn-page-link drop">Sweet Potato</a>
							</li>
							<li class="list">
								<a href="shop-right-sidebar.html" class="mn-page-link drop">Ginger</a>
							</li>
							<li class="list">
								<a href="shop-right-sidebar.html" class="mn-page-link drop">cassava</a>
							</li>
						</ul>
					</li>
					<li class="mn-sb-item sb-drop-item">
						<a href="shop-right-sidebar.html" class="mn-drop-toggle">
							<img src="{{ asset('assets/frontend/img/icons/tomato.svg') }}" alt="tomato">
							<span class="condense">Tomato</span>
						</a>
					</li>
					<li class="mn-sb-item sb-drop-item">
						<a href="shop-right-sidebar.html" class="mn-drop-toggle">
							<img src="{{ asset('assets/frontend/img/icons/lemon.svg') }}" alt="lemon">
							<span class="condense">Lemon</span>
						</a>
					</li>
					<li class="mn-sb-title condense"><span>Fruits</span></li>
					<li class="mn-sb-item sb-drop-item">
						<a href="shop-right-sidebar.html" class="mn-drop-toggle">
							<img src="{{ asset('assets/frontend/img/icons/avocado.svg') }}" alt="avocado">
							<span class="condense">avocado</span>
						</a>
					</li>
					<li class="mn-sb-item sb-drop-item">
						<a href="shop-right-sidebar.html" class="mn-drop-toggle">
							<img src="{{ asset('assets/frontend/img/icons/strawberry.svg') }}" alt="strawberry">
							<span class="condense">strawberry</span>
						</a>
					</li>
					<li class="mn-sb-item sb-drop-item">
						<a href="shop-right-sidebar.html" class="mn-drop-toggle">
							<img src="{{ asset('assets/frontend/img/icons/cherry.svg') }}" alt="cherry">
							<span class="condense">cherry</span>
						</a>
					</li>
					<li class="mn-sb-item sb-drop-item">
						<a href="shop-right-sidebar.html" class="mn-drop-toggle">
							<img src="{{ asset('assets/frontend/img/icons/lychee.svg') }}" alt="Lychee">
							<span class="condense">Lychee</span>
						</a>
					</li>
				</ul>
			</div>
		</div>

		<!-- Header -->
		@include('frontend.layouts.header')

		<!-- Main Content -->
		@yield('content')

		<!-- Footer -->
		@include('frontend.layouts.footer')

		

		<!-- Search Sidebar -->
		<div class="mn-side-search-overlay"></div>
		<div class="mn-side-search">
			<div class="mn-search-inner">
				<div class="mn-search-title">
					<span class="search_title">Search</span>
					<a href="javascript:void(0)" class="mn-search-close">
						<i class="ri-close-line"></i>
					</a>
				</div>
				<div class="mn-search">
					<form>
						<input type="text" placeholder="Search here...">
						<a href="javascript:void(0)"><i class="ri-search-line"></i></a>
					</form>
				</div>
				<div class="mn-search-list">
					<ul class="mn-search-pro-items">
						<li class="search-sidebar-list">
							<a href="{{ url('/product-details') }}" class="mn-pro-img"><img src="{{ asset('assets/frontend/img/product/9.jpg') }}"
									alt="product"></a>
							<div class="mn-pro-content">
								<a href="{{ url('/product-details') }}" class="search-pro-title">Sport Shoes</a>
								<a href="shop-right-sidebar.html" class="search-cat">Shoes</a>
								<ul class="mn-ratings">
									<li><i class="ri-star-fill"></i></li>
									<li><i class="ri-star-fill"></i></li>
									<li><i class="ri-star-fill"></i></li>
									<li><i class="ri-star-fill"></i></li>
									<li><i class="ri-star-fill grey"></i></li>
								</ul>
								<span class="search-price"><span>$255.00</span><span class="stock">- 11 in
										Stock</span></span>
								<a href="javascript:void(0)" class="search-remove-item">×</a>
							</div>
						</li>
						<li class="search-sidebar-list">
							<a href="{{ url('/product-details') }}" class="mn-pro-img"><img src="{{ asset('assets/frontend/img/product/15.jpg') }}"
									alt="product"></a>
							<div class="mn-pro-content">
								<a href="{{ url('/product-details') }}" class="search-pro-title">Leather bag</a>
								<a href="shop-right-sidebar.html" class="search-cat">Bags</a>
								<ul class="mn-ratings">
									<li><i class="ri-star-fill"></i></li>
									<li><i class="ri-star-fill"></i></li>
									<li><i class="ri-star-fill grey"></i></li>
									<li><i class="ri-star-fill grey"></i></li>
									<li><i class="ri-star-fill grey"></i></li>
								</ul>
								<span class="search-price"><span>$65.00</span><span class="stock">- 54 in
										Stock</span></span>
								<a href="javascript:void(0)" class="search-remove-item">×</a>
							</div>
						</li>
						<li class="search-sidebar-list">
							<a href="{{ url('/product-details') }}" class="mn-pro-img"><img src="{{ asset('assets/frontend/img/product/1.jpg') }}"
									alt="product"></a>
							<div class="mn-pro-content">
								<a href="{{ url('/product-details') }}" class="search-pro-title">T-shirt for girls</a>
								<a href="shop-right-sidebar.html" class="search-cat">Clothes</a>
								<ul class="mn-ratings">
									<li><i class="ri-star-fill"></i></li>
									<li><i class="ri-star-fill"></i></li>
									<li><i class="ri-star-fill"></i></li>
									<li><i class="ri-star-fill grey"></i></li>
									<li><i class="ri-star-fill grey"></i></li>
								</ul>
								<span class="search-price"><span>$59.00</span><span class="stock">- 4 in
										Stock</span></span>
								<a href="javascript:void(0)" class="search-remove-item">×</a>
							</div>
						</li>
					</ul>
				</div>
				<div class="mn-search-also m-t-15">
					<div class="mn-search-title">
						<span class="search_title">Recently searches</span>
					</div>
					<ul>
						<li><a href="shop-right-sidebar.html">T-shirts</a></li>
						<li><a href="shop-right-sidebar.html">watches</a></li>
						<li><a href="shop-right-sidebar.html">Bags</a></li>
						<li><a href="shop-right-sidebar.html">Belts</a></li>
					</ul>
				</div>
			</div>
		</div>

		<!-- Cart sidebar Start -->
		<div class="mn-side-cart-overlay"></div>
		<div id="mn-side-cart" class="mn-side-cart">
			<div class="mn-cart-inner">
				<div class="mn-cart-top">
					<div class="mn-cart-title">
						<span class="cart_title">My Cart</span>
						<a href="javascript:void(0)" class="mn-cart-close">
							<i class="ri-close-line"></i>
						</a>
					</div>
					<ul class="mn-cart-pro-items">
						<li class="cart-sidebar-list">
							<a href="{{ url('/product-details') }}" class="mn-pro-img"><img src="{{ asset('assets/frontend/img/product/11.jpg') }}"
									alt="product"></a>
							<div class="mn-pro-content">
								<a href="{{ url('/product-details') }}" class="cart-pro-title">Smart watch</a>
								<span class="cart-price"><span>$255.00</span> x 1</span>
								<div class="qty-plus-minus">
									<input class="qty-input" type="text" name="mn-qtybtn" value="1">
								</div>
								<a href="javascript:void(0)" class="cart-remove-item">×</a>
							</div>
						</li>
						<li class="cart-sidebar-list">
							<a href="{{ url('/product-details') }}" class="mn-pro-img"><img src="{{ asset('assets/frontend/img/product/5.jpg') }}"
									alt="product"></a>
							<div class="mn-pro-content">
								<a href="{{ url('/product-details') }}" class="cart-pro-title">T-Shirt for men</a>
								<span class="cart-price"><span>$64.00</span> x 1</span>
								<div class="qty-plus-minus">
									<input class="qty-input" type="text" name="mn-qtybtn" value="1">
								</div>
								<a href="javascript:void(0)" class="cart-remove-item">×</a>
							</div>
						</li>
						<li class="cart-sidebar-list">
							<a href="{{ url('/product-details') }}" class="mn-pro-img"><img src="{{ asset('assets/frontend/img/product/13.jpg') }}"
									alt="product"></a>
							<div class="mn-pro-content">
								<a href="{{ url('/product-details') }}" class="cart-pro-title">Leather Belt</a>
								<span class="cart-price"><span>$59.00</span> x 1</span>
								<div class="qty-plus-minus">
									<input class="qty-input" type="text" name="mn-qtybtn" value="1">
								</div>
								<a href="javascript:void(0)" class="cart-remove-item">×</a>
							</div>
						</li>
						<li class="cart-sidebar-list">
							<a href="{{ url('/product-details') }}" class="mn-pro-img"><img src="{{ asset('assets/frontend/img/product/2.jpg') }}"
									alt="product"></a>
							<div class="mn-pro-content">
								<a href="{{ url('/product-details') }}" class="cart-pro-title">T-Shirt for girls</a>
								<span class="cart-price"><span>$39.00</span> x 1</span>
								<div class="qty-plus-minus">
									<input class="qty-input" type="text" name="mn-qtybtn" value="1">
								</div>
								<a href="javascript:void(0)" class="cart-remove-item">×</a>
							</div>
						</li>
					</ul>
				</div>
				<div class="mn-cart-bottom">
					<div class="cart-sub-total">
						<table class="table cart-table">
							<tbody>
								<tr>
									<td class="text-left">Sub-Total :</td>
									<td class="text-right">$417.00</td>
								</tr>
								<tr>
									<td class="text-left">VAT (20%) :</td>
									<td class="text-right">$83.40</td>
								</tr>
								<tr>
									<td class="text-left">Total :</td>
									<td class="text-right primary-color">$500.40</td>
								</tr>
							</tbody>
						</table>
					</div>
					<div class="cart_btn">
						<a href="{{ url('/cart') }}" class="mn-btn-1"><span>Cart<i class="ri-arrow-right-s-line"></i></span></a>
						<a href="{{ url('/checkout') }}" class="mn-btn-2"><span>Checkout<i
									class="ri-arrow-right-s-line"></i></span></a>
					</div>
				</div>
			</div>
		</div>

		<!-- Wishlist sidebar Start -->
		<div class="mn-side-wishlist-overlay"></div>
		<div id="mn-side-wishlist" class="mn-side-wishlist">
			<div class="mn-wishlist-inner">
				<div class="mn-wishlist-top">
					<div class="mn-wishlist-title">
						<span class="wishlist_title">My Wishlist</span>
						<a href="javascript:void(0)" class="mn-wishlist-close">
							<i class="ri-close-line"></i>
						</a>
					</div>
					<ul class="mn-wishlist-pro-items">
						<li class="wishlist-sidebar-list">
							<a href="{{ url('/product-details') }}" class="mn-pro-img"><img src="{{ asset('assets/frontend/img/product/15.jpg') }}"
									alt="product"></a>
							<div class="mn-pro-content">
								<a href="{{ url('/product-details') }}" class="wishlist-pro-title">Leather bag</a>
								<span class="wishlist-price"><span>$499.00</span><span class="stock">- 9 in
										Stock</span></span>
								<a href="javascript:void(0)" class="wishlist-remove-item">×</a>
							</div>
						</li>
						<li class="wishlist-sidebar-list">
							<a href="{{ url('/product-details') }}" class="mn-pro-img"><img src="{{ asset('assets/frontend/img/product/13.jpg') }}"
									alt="product"></a>
							<div class="mn-pro-content">
								<a href="{{ url('/product-details') }}" class="wishlist-pro-title">Leather Belt</a>
								<span class="wishlist-price"><span>$59.00</span><span class="stock">- 4 in
										Stock</span></span>
								<a href="javascript:void(0)" class="wishlist-remove-item">×</a>
							</div>
						</li>
						<li class="wishlist-sidebar-list">
							<a href="{{ url('/product-details') }}" class="mn-pro-img"><img src="{{ asset('assets/frontend/img/product/5.jpg') }}"
									alt="product"></a>
							<div class="mn-pro-content">
								<a href="{{ url('/product-details') }}" class="wishlist-pro-title">T-Shirt for men</a>
								<span class="wishlist-price"><span>$65.00</span><span class="stock">- 54 in
										Stock</span></span>
								<a href="javascript:void(0)" class="wishlist-remove-item">×</a>
							</div>
						</li>
					</ul>
				</div>
				<div class="mn-wishlist-bottom">
					<div class="wishlist_btn">
						<a href="{{ url('/wishlist') }}" class="mn-btn-1"><span>View Wishlist<i
									class="ri-arrow-right-s-line"></i></span></a>
					</div>
				</div>
			</div>
		</div>
	</main>

	<!-- Vendor Custom -->
	<script src="{{ asset('assets/frontend/js/vendor/jquery-3.7.1.min.js') }}"></script>
	<script src="{{ asset('assets/frontend/js/vendor/bootstrap.bundle.min.js') }}"></script>
	<script src="{{ asset('assets/frontend/js/vendor/owl.carousel.min.js') }}"></script>
	<script src="{{ asset('assets/frontend/js/vendor/slick.min.js') }}"></script>
	<script src="{{ asset('assets/frontend/js/vendor/swiper-bundle.min.js') }}"></script>
	<script src="{{ asset('assets/frontend/js/vendor/countdownTimer.js') }}"></script>
	<script src="{{ asset('assets/frontend/js/vendor/infiniteslidev2.js') }}"></script>
	<script src="{{ asset('assets/frontend/js/vendor/nouislider.js') }}"></script>
	<script src="{{ asset('assets/frontend/js/vendor/smoothscroll.min.js') }}"></script>
	<script src="{{ asset('assets/frontend/js/vendor/jquery.zoom.min.js') }}"></script>

	<!-- Main Custom -->
	<script src="{{ asset('assets/frontend/js/main.js') }}"></script>
</body>

</html>