@extends('welcome')
@section('content')
<section id="cart_items">
    <div class="container">
        <div class="review-payment">
            <h2 class="text-center" >XÁC NHẬN ĐẶT HÀNG</h2>
            <h3 class="text-center">Cảm ơn bạn đã tin tưởng và đặt hàng tại FriendsBook</h3>
            <h4 class="text-center">Chúng tôi sẽ liên hệ với bạn trong thời gian sớm nhất</h4>
        </div>
    </div>
    <a href="{{URL::to('/')}}" class="btn btn-secondary">
        <i class="fa fa-arrow-left me-1"></i> Tiếp tục mua sắm
    </a>
</section>
@endsection