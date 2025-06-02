@extends('welcome')
@section('content')
<section id="checkout">
    <div class="container py-4">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-light p-3 rounded">
                <li class="breadcrumb-item">
                    <a href="{{URL::to('/')}}" style="color: rgb(254, 149, 3);">Trang chủ</a>
                </li>            
                <li class="breadcrumb-item active">Thanh toán</li>
            </ol>
        </nav>

        <!-- Login notification -->
        <div class="alert alert-info" role="alert">
            <i class="fa fa-info-circle me-2"></i> Vui lòng nhập thông tin giao hàng và chọn phương thức thanh toán
        </div>

        <!-- Checkout form -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="fa fa-shopping-cart me-2"></i>Thông tin thanh toán</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{URL::to('/order-place')}}" id="orderForm">
                    {{ csrf_field() }}
                    
                    <div class="row">
                        <div class="col-md-8">
                            <!-- Shipping information -->
                            <h5 class="mb-3 border-bottom pb-2">Thông tin giao hàng</h5>
                            
                            <div class="row g-3">
                                <div class="col-md-6 mb-3">
                                    <label for="shipping_name" class="form-label">Họ và tên</label>
                                    <input type="text" class="form-control" id="shipping_name" name="shipping_name" placeholder="Nhập họ và tên" required>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="shipping_email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="shipping_email" name="shipping_email" placeholder="example@email.com" required>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="shipping_phone" class="form-label" style="margin-top: 10px">Số điện thoại</label>
                                    <input type="tel" class="form-control" id="shipping_phone" name="shipping_phone" placeholder="0xxxxxxxxx" required>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="shipping_provinces" class="form-label" style="margin-top: 10px">Tỉnh/Thành phố</label>
                                    <input type="text" class="form-control" id="shipping_provinces" name="shipping_provinces" required>
                                </div>
                                
                                <div class="col-10 mb-3">
                                    <label for="shipping_address" class="form-label" style="margin-top: 10px">Địa chỉ</label>
                                    <input type="text" class="form-control" id="shipping_address" name="shipping_address" placeholder="Số nhà, đường, phường/xã" required>
                                </div>
                                <div class="row" style="margin-top: 10px">
                                    <!-- Quốc gia -->
                                    <div class="col-md-6 mb-3">
                                        <label for="country" class="form-label mt-2">Quốc gia</label>
                                        <input type="text" class="form-control bg-light" id="country" name="country" value="Việt Nam" readonly>
                                    </div>
                                
                                    <!-- Ghi chú -->
                                    <div class="col-md-6 mb-3">
                                        <label for="shipping_notes" class="form-label mt-2">Ghi chú</label>
                                        <textarea class="form-control" id="shipping_notes" name="shipping_notes" rows="5" placeholder="Ghi chú về đơn hàng của bạn"></textarea>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <!-- Payment method -->
                            <div class="card h-100">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">Phương thức thanh toán</h5>
                                </div>
                                <div action="{{ url('/order_place') }}" class="card-body">
                                    <form method="POST" id="checkoutForm">
                                        @csrf
                                        <input type="hidden" name="payment_option" id="payment1" value="1">
                                        <!-- Nút Thanh toán khi nhận hàng -->
                                        <button type="submit" class="animated-button" for="payment1" style="margin-bottom: 20px; margin-top: 20px;">
                                            <svg viewBox="0 0 24 24" class="arr-2"><path d="M16.1716 10.9999L10.8076 5.63589L12.2218 4.22168L20 11.9999L12.2218 19.778L10.8076 18.3638L16.1716 12.9999H4V10.9999H16.1716Z"></path></svg>
                                            <span class="text">Thanh toán khi nhận hàng</span>
                                            <span class="circle"></span>
                                            <svg viewBox="0 0 24 24" class="arr-1"><path d="M16.1716 10.9999L10.8076 5.63589L12.2218 4.22168L20 11.9999L12.2218 19.778L10.8076 18.3638L16.1716 12.9999H4V10.9999H16.1716Z"></path></svg>
                                        </button>
                                    </form>
                                        <!-- Nút Thanh toán bằng Momo -->
                                    <form action="{{ url('/momo_payment') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="total_momo" value="{{ $total_after }}" >
                                        <button type="submit" class="animated-button mt-3" name="payUrl">
                                            <svg viewBox="0 0 24 24" class="arr-2"><path d="M16.1716 10.9999L10.8076 5.63589L12.2218 4.22168L20 11.9999L12.2218 19.778L10.8076 18.3638L16.1716 12.9999H4V10.9999H16.1716Z"></path></svg>
                                            <span class="text">Thanh toán qua Momo</span>
                                            <span class="circle"></span>
                                            <svg viewBox="0 0 24 24" class="arr-1"><path d="M16.1716 10.9999L10.8076 5.63589L12.2218 4.22168L20 11.9999L12.2218 19.778L10.8076 18.3638L16.1716 12.9999H4V10.9999H16.1716Z"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection