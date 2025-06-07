
<!DOCTYPE html>
<head>
<title>Trang admin webbansach</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="keywords" content="Visitors Responsive web template, Bootstrap Web Templates, Flat Web Templates, Android Compatible web template, 
Smartphone Compatible web template, free webdesigns for Nokia, Samsung, LG, SonyEricsson, Motorola web design" />
<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
<!-- bootstrap-css -->
<link rel="stylesheet" href="css/bootstrap.min.css" >
<!-- //bootstrap-css -->
<!-- Custom CSS -->
<link href="{{ asset('backend/css/style.css')}}" rel='stylesheet' type='text/css' />
<link href="{{ asset('backend/css/style-responsive.css')}}" rel="stylesheet"/>
<!-- font CSS -->
<link href='//fonts.googleapis.com/css?family=Roboto:400,100,100italic,300,300italic,400italic,500,500italic,700,700italic,900,900italic' rel='stylesheet' type='text/css'>
<!-- font-awesome icons -->
<link rel="stylesheet" href="css/font.css" type="text/css"/>
<link href="{{ asset('backend/css/font-awesome.css')}}" rel="stylesheet"> 
<!-- //font-awesome icons -->
<script src="{{ asset('backend/js/jquery2.0.3.min.js')}}"></script>
</head>
<body>
<div class="log-w3">
<div class="w3layouts-main">
	<h2>Đăng nhập Admin</h2>
	<?php
    $message = Session::get('message');
    if($message){
        echo '<span class="text-alert">'.$message.'</span>';
        Session::put('message',null);
    }
	?>
		<form action="{{URL::to('/Admin-dashboard')}}" method="post">
			{{ csrf_field() }}			

			<input type="email" class="ggg" name="admin_email" placeholder="E-MAIL" required="">

			<input type="password" class="ggg" name="admin_password" placeholder="MẬT KHẨU" id="passwordInput" required="">

			<span style="display: flex; align-items: center; gap: 8px; margin-top: 8px;">
				<input type="checkbox" id="togglePassword">
				<label for="togglePassword" style="margin: 0;">Hiện mật khẩu</label>
			</span>

			<div class="clearfix"></div>
			<input type="submit" value="Đăng nhập" name="login">
		</form>

		<script>
			document.getElementById('togglePassword').addEventListener('change', function () {
				const passwordField = document.getElementById('passwordInput');
				passwordField.type = this.checked ? 'text' : 'password';
			});
		</script>
    {{--<p>Bạn không có tài khoản?<a href="registration.html">Tạo tài khoản</a></p>--}}
</div>              
</div>
<script src="{{ asset('js/bootstrap.js')}}"></script>
<script src="{{ asset('js/jquery.dcjqaccordion.2.7.js')}}"></script>
<script src="{{ asset('js/scripts.js')}}"></script>
<script src="{{ asset('js/jquery.slimscroll.js')}}"></script>
<script src="{{ asset('js/jquery.nicescroll.js')}}"></script>
<!--[if lte IE 8]><script language="javascript" type="text/javascript" src="js/flot-chart/excanvas.min.js"></script><![endif]-->
<script src="{{ asset('js/jquery.scrollTo.js')}}"></script>
</body>
</html>
