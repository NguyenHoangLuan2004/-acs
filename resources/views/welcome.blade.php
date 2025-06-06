<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Home | FriendsBook</title>
    <link href="{{ asset('Frontend/css/bootstrap.min.css')}}" rel="stylesheet">
    <link href="{{ asset('Frontend/css/font-awesome.min.css')}}" rel="stylesheet">
    <link href="{{ asset('Frontend/css/prettyPhoto.css')}}" rel="stylesheet">
    <link href="{{ asset('Frontend/css/price-range.css')}}" rel="stylesheet">
    <link href="{{ asset('Frontend/css/animate.css')}}" rel="stylesheet">
	<link href="{{ asset('Frontend/css/main.css')}}" rel="stylesheet">
	<link href="{{ asset('Frontend/css/resonsive.css')}}" rel="stylesheet">
    <!--[if lt IE 9]>
    <script src="js/html5shiv.js"></script>
    <script src="js/respond.min.js"></script>
    <![endif]-->       
    <link rel="shortcut icon" href="{{('Frontend/images/ico/favicon.ico')}}">
    <link rel="apple-touch-icon-precomposed" sizes="144x144" href="images/ico/apple-touch-icon-144-precomposed.png">
    <link rel="apple-touch-icon-precomposed" sizes="114x114" href="images/ico/apple-touch-icon-114-precomposed.png">
    <link rel="apple-touch-icon-precomposed" sizes="72x72" href="images/ico/apple-touch-icon-72-precomposed.png">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
	<link rel="apple-touch-icon-precomposed" href="images/ico/apple-touch-icon-57-precomposed.png">
</head><!--/head-->

<body>
	<header id="header"><!--header-->
		<div class="header_top"><!--header_top-->
			<div class="container">
				<div class="row">
					<div class="col-sm-6">
						<div class="contactinfo">
							<ul class="nav nav-pills">
								<li><a href="#"><i class="fa fa-phone"></i>  19001900</a></li>
								<li><a href="#"><i class="fa fa-envelope"></i>  friendsbook@gmail.com</a></li>
							</ul>
						</div>
					</div>
					{{-- <div class="col-sm-6">
						<div class="social-icons pull-right">
							<ul class="nav navbar-nav">
								<li><a href="#"><i class="fa-brands fa-facebook"></i></a></li>
								<li><a href="#"><i class="fa-brands fa-instagram"></i></i></a></li>
								<li><a href="#"><i class="fa-brands fa-twitter"></i></i></a></li>
								<li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
								<li><a href="#"><i class="fa-brands fa-google"></i></i></a></li>
							</ul>
						</div>
					</div> --}}
				</div>
			</div>
		</div><!--/header_top-->
		
		<div class="header-middle">
			<div class="container">
				<div class="row align-items-center" style="display: flex;">
					<!-- Logo -->
					<div class="col-sm-3 d-flex align-items-center">
						<div class="logo">
							<a href="{{ url('/Trang-chu') }}">
								<img src="{{ asset('frontend/images/logo.png') }}" alt="Friends Book Logo" />
							</a>
						</div>
					</div>

					<!-- USA + DOLLAR -->
					{{-- <div class="col-sm-3 d-flex align-items-center">
						<div class="btn-group" style="margin-right: 10px;">
							<button type="button" class="btn btn-default dropdown-toggle usa" data-toggle="dropdown">
								USA <span class="caret"></span>
							</button>
							<ul class="dropdown-menu">
								<li><a href="#">Canada</a></li>
								<li><a href="#">UK</a></li>
							</ul>
						</div>
						<div class="btn-group">
							<button type="button" class="btn btn-default dropdown-toggle usa" data-toggle="dropdown">
								DOLLAR <span class="caret"></span>
							</button>
							<ul class="dropdown-menu">
								<li><a href="#">Canadian Dollar</a></li>
								<li><a href="#">Pound</a></li>
							</ul>
						</div>	
					</div> --}}
		
					<!-- Menu bên phải -->
					<div class="col-sm-12 text-right">
						<div class="shop-menu">
							@php
								$customer_id = Session::get('customer_id');
							@endphp

							<ul class="nav navbar-nav top-menu-horizontal">
								@if($customer_id != NULL)
									<li><a href="{{ URL::to('/show-user') }}"><i class="fa fa-user"></i> Tài khoản</a></li>
								@endif

								<li><a href="{{ URL::to('/show-favorite') }}"><i class="fa fa-heart"></i> Yêu Thích</a></li>		
								<li><a href="{{ URL::to('/show-cart') }}"><i class="fa fa-shopping-cart"></i> Giỏ hàng</a></li>

								@if($customer_id != NULL)
									<li><a href="{{ URL::to('/logout-checkout') }}"><i class="fa fa-sign-out-alt"></i> Đăng xuất</a></li>
								@else
									<li><a href="{{ URL::to('/login-user') }}"><i class="fa fa-sign-in-alt"></i> Đăng nhập</a></li>
								@endif
							</ul>				
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="header-bottom"><!--header-bottom-->
			<div class="container">
				<div class="row">
					<div class="col-sm-6">
						<div class="navbar-header">
							<button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
								<span class="sr-only">Toggle navigation</span>
								<span class="icon-bar"></span>
								<span class="icon-bar"></span>
								<span class="icon-bar"></span>
							</button>
						</div>
						<div class="mainmenu pull-left">
							<ul class="nav navbar-nav collapse navbar-collapse">
								<li><a href="{{ URL::to('/Trang-chu')}}" class="{{ Request::is('Trang-chu') ? 'active' : '' }}">Trang chủ</a></li>
								{{-- <li class="dropdown"><a href="#">Nhà xuất bản<i class="fa fa-angle-down"></i></a>
                                    <ul role="menu" class="sub-menu">
                                        <li><a href="shop.html">NXB Trẻ</a></li>
										<li><a href="product-details.html">NXB Kim Đồng</a></li>
										<li><a href="checkout.html">NXB Tổng  hợp Tp.Hồ Chí Minh</a></li>
										<li><a href="cart.html">NXB Hội Nhà văn</nav></a></li>
										<li><a href="login.html">NXB Chính trị Quốc gia Sự thật</a></li>
										<li><a href="registration.html">NXB Phụ nữ Việt Nam</a></li>
										<li><a href="404.html">NXB Lao Động</a></li>
										<li><a href="blog.html">NXB Thanh Niên</a></li>
                                    </ul>
                                </li>  --}}
								<li><a href="{{ URL::to('/history')}}" class="{{ Request::is('history') ? 'active' : '' }}">Lịch sử mua hàng</a></li>
								<li class="dropdown"><a href="#">Liên hệ<i class="fa fa-angle-down"></i></a>
                                    <ul role="menu" class="sub-menu">
                                        <li><span style="color: white;">SĐT: 0906638040 / 19002004</span></li>
										<li><span style="color: white;">E-mail: FriendsBook@gmail.com</span></li>
                                    </ul>
                                </li> 
							</ul>
						</div>
					</div>
					<div class="search-container">
						<form action="{{URL::to('/Tim-kiem')}}" method="POST" class="search-form">
							{{ csrf_field() }}
							<input type="text" name="keywords_submit" class="search-input" placeholder="Tìm kiếm sản phẩm...">
							<button type="submit" class="search-btn">
								<i class="fa fa-search"></i>
							</button>
						</form>
					</div>					
				</div>
			</div>
		</div><!--/header-bottom-->
	</header><!--/header-->
	
	@if(Route::currentRouteName() == 'index')
		<section id="slider"><!--slider-->
			<div class="container">
				<div class="row">
					<div class="col-sm-15">
						<div id="slider-carousel" class="carousel slide" data-ride="carousel">
							<ol class="carousel-indicators">
								<li data-target="#slider-carousel" data-slide-to="0" class="active"></li>
								<li data-target="#slider-carousel" data-slide-to="1"></li>
								<li data-target="#slider-carousel" data-slide-to="2"></li>
							</ol>

								<div class="carousel-inner">
									<div class="item active">
										<div class="col-sm-6">
											<h1><span>Friends</span>Book</h1>
											<h2>Hiệu sách trực tuyến dành cho bạn</h2>
											<p>FriendsBook cung cấp hàng ngàn đầu sách hay, đa dạng thể loại, phù hợp mọi lứa tuổi. Giao diện dễ dùng, mua sắm tiện lợi mọi lúc, mọi nơi.</p>
										</div>
										<div class="col-sm-6">
											<img src="{{ asset('Frontend/images/1.png')}}" class="girl img-responsive" alt="" />
										</div>
									</div>
									<div class="item">
										<div class="col-sm-6">
											<h1><span>Friends</span>Book</h1>
											<h2>Giao hàng nhanh, đổi trả dễ</h2>
											<p>Cam kết chất lượng sách, hỗ trợ khách hàng tận tình. Giao hàng toàn quốc, đổi trả linh hoạt, thanh toán an toàn.</p>
										</div>
										<div class="col-sm-6">
											<img src="{{ asset('Frontend/images/2.png')}}" class="girl img-responsive" alt="" />
										</div>
									</div>

									<!-- Slide 3: Ưu đãi -->
									<div class="item">
										<div class="col-sm-6">
											<h1><span>Friends</span>Book</h1>
											<h2>Ưu đãi mỗi tuần</h2>
											<p>Khuyến mãi hấp dẫn, mã giảm giá thường xuyên. Tham gia cộng đồng yêu sách và nhận nhiều quà tặng thú vị !</p>
										</div>
										<div class="col-sm-6">
											<img src="{{ asset('Frontend/images/4.png')}}" class="girl img-responsive" alt="" />
										</div>
									</div>
								</div>

							<a href="#slider-carousel" class="left control-carousel hidden-xs" data-slide="prev">
								<i class="fa fa-angle-left"></i>
							</a>
							<a href="#slider-carousel" class="right control-carousel hidden-xs" data-slide="next">
								<i class="fa fa-angle-right"></i>
							</a>
						</div>
						
					</div>
				</div>
			</div>
		</section><!--/slider-->
	@endif
	
		<section>
			<div class="container">
				<div class="row">
					<div class="col-sm-3">
						<div class="left-sidebar">
							<h2>DANH MỤC SÁCH</h2>
							<div class="panel-group category-products" id="accordian"><!--category-products-->
								@foreach($category_product as $key => $cate)
								<div class="panel panel-default">
									<div class="panel-heading">
										<h4 class="panel-title">
											<a href="{{URL::to('Danh-muc-san-pham/'.$cate->category_id)}}">{{ $cate->category_name }}</a>
										</h4>
									</div>
								</div>
								@endforeach
							</div><!--/category-products-->	
							<h2>NHÀ XUẤT BẢN</h2>
							<div class="panel-group category-products" id="accordian"><!---products-->
								@foreach($brand_product as $key => $brand)
								<div class="panel panel-default">
									<div class="panel-heading">
										<h4 class="panel-title">
											<a href="{{URL::to('Nha-xuat-ban/'.$brand->brand_id)}}">{{ $brand->brand_name }}</a>
										</h4>
									</div>
								</div>
								@endforeach
							</div><!--/brand-products-->			

							{{-- <div class="shipping text-center"><!--shipping-->
								<img src="{{('Fronted/images/shipping.jpg')}}" alt="" />
							</div><!--/shipping--> --}}
						
						</div>
					</div>
					
					<div class="col-sm-9 padding-right">										
						@yield('content')					
					</div>
				</div>
			</div>
		</section>
	
	<footer id="footer"><!--Footer-->
		<div class="footer-top">
			<div class="container">
				<div class="row">
					<div class="col-sm-3">
						<div class="companyinfo">
							<h2><span>Friends</span>Book</h2>
							<span>Hiệu sách trực tuyến với hàng ngàn đầu sách hay, phục vụ mọi lứa tuổi. Giao hàng toàn quốc, tận tâm đồng hành cùng bạn đọc.</span>
						</div>
					</div>
					<div class="col-sm-5">
						<div class="col-sm-4">
							<div class="video-gallery text-center">
								<a href="#">
									<div class="iframe-img">
										<img src="{{ asset('frontend/images/shipping.png')}}" alt="" />
									</div>
								</a>
								<span>Miễn phí vận chuyển</span>
								<p>Cho đơn hàng trên 300,000 VNĐ</p>
							</div>
						</div>
						
						<div class="col-sm-4">
							<div class="video-gallery text-center">
								<a href="#">
									<div class="iframe-img">
										<img src="{{ asset('frontend/images/shipcod.png')}}" alt="" />
									</div>
								</a>
								<span>Ship COD toàn quốc</span>
								<p>Thanh toán khi nhận sách</p>
							</div>
						</div>
						<div class="col-sm-4">
							<div class="video-gallery text-center">
								<a href="#">
									<div class="iframe-img">
										<img src="{{ asset('frontend/images/doitra.png')}}" alt="" />
									</div>
								</a>
								<span>Miễn phí đổi trả hàng</span>
								<p>Trong vòng 7 ngày</p>
							</div>
						</div>				
					</div>
					<div class="col-sm-4">
						<div class="address">
							<img src="{{ asset('frontend/images/map.png')}}" alt="" />
							<span>ĐC: 123 Xa Lộ Hà Nội, Phường Hiệp Phú, Tp.Thủ Đức, Tp.Hồ Chí Minh</span>
						</div>
					</div>
				</div>
			</div>
		</div>
	<div class="footer-bottom">
		<div class="container">
			<div class="row">
				<p class="pull-left">© 2025 FriendsBook. Đã đăng ký bản quyền.</p>
				<p class="pull-right">Thiết kế bởi <span><a target="_blank" href="http://www.themeum.com">Themeum</a></span></p>
			</div>
		</div>
	</div>
</footer><!--/Footer-->

    <script src="{{ asset('Frontend/js/jquery.js')}}"></script>
	<script src="{{ asset('Frontend/js/bootstrap.min.js')}}"></script>
	<script src="{{ asset('Frontend/js/jquery.scrollUp.min.js')}}"></script>
	<script src="{{ asset('Frontend/js/price-range.js')}}"></script>
    <script src="{{ asset('Frontend/js/jquery.prettyPhoto.js')}}"></script>
    <script src="{{ asset('Frontend/js/main.js')}}"></script>
	@stack('scripts')
</body>
</html>