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
            <i class="fa fa-info-circle me-2"></i> Vui lòng đăng nhập hoặc đăng kí để thanh toán giỏ hàng và xem lại lịch sử mua hàng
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
                                <div class="card-body">
                                    <div class="form-check mb-4">
                                        <input class="form-check-input" type="radio" name="payment_option" id="payment1" value="1" required>
                                        <label class="form-check-label" for="payment1">
                                            <i class="fa-solid fa-handshake"></i> Thanh toán khi nhận hàng
                                        </label>
                                    </div> 
                                    <form action="{{ url('/momo-payment') }}" method="POST" id="momoForm">
                                        @csrf
                                        <input type="hidden" name="total_momo" value="{{ $total_after }}">
                                        <div class="form-check mb-4">
                                            <input class="form-check-input" type="radio" name="payment_option" id="payment2" value="2">
                                            <label class="form-check-label" for="payment2">
                                                <i class="fa fa-money-check-dollar"></i> Thanh toán qua Momo
                                            </label>
                                        </div>
                                    </form>
                                     {{-- <form action="{{ url('/momo_payment') }}" method="post">
                                        @csrf
                                        <input type="hidden" name="total_momo" value="{{ $total_after }}">
                                        <input class="form-check-input" type="hidden" name="payment_option" id="payment2" value="2">
                                        <button type="submit" class="btn btn-default check_out" name="payUrl" for="payment2">Thanh toán MOMO</button>
                                    </form> --}}
                                    <button type="submit" name="send_order_place" class="btn btn-warning w-100 py-3 mt-3">
                                        <i class="fa fa-check-circle me-2"></i> Xác nhận đặt hàng
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const payment2Radio = document.getElementById('payment2');
                        const momoForm = document.getElementById('momoForm');

                        if (payment2Radio && momoForm) {
                            payment2Radio.addEventListener('change', function() {
                                // Kiểm tra nếu radio button "Thanh toán qua Momo" được chọn
                                if (this.checked) {
                                    // Gửi form momoForm bằng phương thức POST
                                    // Form sẽ được gửi đến action="{{ url('/momo_payment') }}" với method="POST"
                                    momoForm.submit();
                                }
                            });
                        }
                    });
                </script>
            </div>
        </div>
    </div>
</section>
@endsection