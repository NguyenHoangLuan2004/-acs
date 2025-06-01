@extends('welcome')
@section('content')
<section id="form"><!--form-->
    
    <div class="container">
        <div class="row">
            <div class="col-sm-4 col-sm-offset-1">
                <div class="login-form"><!--login form-->
                    @if (session()->has('message'))
                <div class="alert alert-success">
                    {!! session()->get('message') !!}
                </div>
                @elseif (session()->has('error'))
                <div class="alert alert-danger">
                    {!! session()->get('error') !!}
                </div>
                @endif
                    <h2>Đăng nhập</h2>
                    <form action="{{URL::to('/login-cus')}}" method="POST">
                         {{ csrf_field() }}
                        <input type="text" name="customer_email" placeholder="E-mail" />
                        <input type="password" name="customer_password" id="customer_password" placeholder="Mật khẩu" />
                        <span>
                            <input type="checkbox" class="checkbox" id="togglePassword">
                            Hiện mật khẩu
                            <a href="{{ URL::to('/forget-password') }}" style="margin-left: 15px;">Quên mật khẩu?</a>
                        </span>
                        <script>
                            document.getElementById('togglePassword').addEventListener('change', function () {
                                const passwordInput = document.getElementById('customer_password');
                                passwordInput.type = this.checked ? 'text' : 'password';
                            });
                        </script>
                        <button type="submit" class="btn btn-default">Đăng nhập</button>
                    </form>
                </div><!--/login form-->
            </div>
            <div class="col-sm-1">
                <h2 class="or">HOẶC</h2>
            </div>
            <div class="col-sm-4">
                <div class="signup-form"><!--sign up form-->
                    <h2>Đăng ký thành viên mới</h2>
                    <form action="{{URL::to('/add-customer')}}" method="POST">
                        {{ csrf_field() }}
                        <input type="text" name="customer_name" placeholder="Họ và tên" />
                        <input type="email" name="customer_email" placeholder="E-mail" />
                        <input type="password" name="customer_password" placeholder="Mật khẩu" />
                        <input type="text" name="customer_phone" placeholder="Số điện thoại" />
                        <input type="text" name="customer_birthday" placeholder="Ngày sinh: dd/mm/yyyy" />
                        <button type="submit" class="btn btn-default">Đăng ký</button>
                    </form>
                </div><!--/sign up form-->
            </div>
        </div>
    </div>
</section><!--/form-->
@endsection