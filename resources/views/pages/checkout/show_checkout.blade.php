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
                            <h5 class="mb-3 border-bottom pb-2">Thông tin giao hàng</h5>

                            <div class="row g-3">
                                <div class="col-md-6 mb-3">
                                    <label for="shipping_name" class="form-label" style="margin-top: 15px">Họ và tên</label>
                                    <input type="text" class="form-control" id="shipping_name" name="shipping_name" placeholder="Nhập họ và tên" required value="{{ old('shipping_name') }}">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="shipping_email" class="form-label" style="margin-top: 15px">Email</label>
                                    <input type="email" class="form-control" id="shipping_email" name="shipping_email" placeholder="example@email.com" required value="{{ old('shipping_email') }}">
                                </div>

                                {{-- CÁC DROPDOWN CHỌN ĐỊA CHỈ --}}
                                <div class="col-md-4 mb-3">
                                    <label for="shipping_provinces" class="form-label fw-semibold" style="margin-top: 15px">Tỉnh / Thành phố</label>
                                    <select class="form-select" id="tinh" required>
                                        <option value="0">Chọn Tỉnh Thành</option>
                                    </select>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="shipping_address" class="form-label fw-semibold" style="margin-top: 15px">Quận / Huyện</label>
                                    <select class="form-select" id="quan" required>
                                        <option value="0">Chọn Quận Huyện</option>
                                    </select>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="shipping_address" class="form-label fw-semibold" style="margin-top: 15px">Phường / Xã</label>
                                    <select class="form-select" id="phuong" required>
                                        <option value="0">Chọn Phường Xã</option>
                                    </select>
                                </div>
                                {{-- HẾT CÁC DROPDOWN CHỌN ĐỊA CHỈ --}}

                                <div class="col-md-6 mb-3">
                                    <label for="shipping_phone" class="form-label" style="margin-top: 15px">Số điện thoại</label>
                                    <input type="tel" class="form-control" id="shipping_phone" name="shipping_phone" placeholder="0xxxxxxxxx" required value="{{ old('shipping_phone') }}">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="shipping_address" class="form-label" style="margin-top: 15px">Địa chỉ chi tiết</label>
                                    <input type="text" class="form-control" id="shipping_address_detail" name="shipping_address_detail" placeholder="Số nhà, đường" required value="{{ old('shipping_address_detail') }}">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="country" class="form-label" style="margin-top: 15px">Quốc gia</label>
                                    <input type="text" class="form-control bg-light" id="country" name="country" value="Việt Nam" readonly>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="shipping_notes" class="form-label" style="margin-top: 15px">Ghi chú</label>
                                    <textarea class="form-control" id="shipping_notes" name="shipping_notes" rows="3" placeholder="Ghi chú về đơn hàng của bạn">{{ old('shipping_notes') }}</textarea>
                                </div>

                                {{-- CÁC TRƯỜNG ẨN ĐỂ LƯU GIÁ TRỊ GỘP --}}
                                <input type="hidden" id="final_address" name="shipping_address">
                                <input type="hidden" id="final_province" name="shipping_provinces">
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <!-- Payment method -->
                            <div class="card h-100">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0" style="margin-top: 50px">Phương thức thanh toán</h5>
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

@push('scripts')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<script>
$(document).ready(function() {

    // Hàm gộp địa chỉ và tỉnh
    function updateFinalAddressFields() {
        var detailAddress = $('#shipping_address_detail').val().trim();
        var phuongText = $('#phuong option:selected').text();
        var quanText = $('#quan option:selected').text();
        var tinhText = $('#tinh option:selected').text();

        // GỘP shipping_address: địa chỉ chi tiết + phường + quận
        let addressParts = [];
        if (detailAddress !== '') addressParts.push(detailAddress);
        if (phuongText && phuongText !== 'Chọn Phường Xã') addressParts.push(phuongText);
        if (quanText && quanText !== 'Chọn Quận Huyện') addressParts.push(quanText);
        $('#final_address').val(addressParts.join(', '));

        // Gán Tỉnh/Thành phố vào shipping_provinces
        if (tinhText && tinhText !== 'Chọn Tỉnh Thành') {
            $('#final_province').val(tinhText);
        } else {
            $('#final_province').val('');
        }
    }

    // Gọi khi input thay đổi
    $('#tinh').change(updateFinalAddressFields);
    $('#quan').change(updateFinalAddressFields);
    $('#phuong').change(updateFinalAddressFields);
    $('#shipping_address_detail').on('input', updateFinalAddressFields);

    // Load Tỉnh/Thành phố khi load trang
    $.getJSON('https://esgoo.net/api-tinhthanh/1/0.htm', function(data_tinh){
        if (data_tinh.error == 0) {
            $("#tinh").html('<option value="0">Chọn Tỉnh Thành</option>');
            $.each(data_tinh.data, function (key, val) {
                $("#tinh").append('<option value="'+val.id+'">'+val.full_name+'</option>');
            });

            // Giữ lại giá trị sau khi validate lỗi
            var oldTinh = '{{ old('tinh') }}';
            if (oldTinh && oldTinh != "0") {
                $("#tinh").val(oldTinh).trigger('change');
            } else {
                updateFinalAddressFields();
            }
        }
    });

    // Load Quận/Huyện khi chọn Tỉnh
    $('#tinh').change(function() {
        var idtinh = $(this).val();
        if (idtinh == "0") {
            $("#quan").html('<option value="0">Chọn Quận Huyện</option>');
            $("#phuong").html('<option value="0">Chọn Phường Xã</option>');
            updateFinalAddressFields();
            return;
        }

        $.getJSON('https://esgoo.net/api-tinhthanh/2/'+idtinh+'.htm', function(data_quan){
            if (data_quan.error == 0) {
                $("#quan").html('<option value="0">Chọn Quận Huyện</option>');
                $("#phuong").html('<option value="0">Chọn Phường Xã</option>');
                $.each(data_quan.data, function (key, val) {
                    $("#quan").append('<option value="'+val.id+'">'+val.full_name+'</option>');
                });

                var oldQuan = '{{ old('quan') }}';
                if (oldQuan && idtinh == '{{ old('tinh') }}') {
                    $("#quan").val(oldQuan).trigger('change');
                } else {
                    updateFinalAddressFields();
                }
            }
        });
    });

    // Load Phường/Xã khi chọn Quận
    $('#quan').change(function() {
        var idquan = $(this).val();
        if (idquan == "0") {
            $("#phuong").html('<option value="0">Chọn Phường Xã</option>');
            updateFinalAddressFields();
            return;
        }

        $.getJSON('https://esgoo.net/api-tinhthanh/3/'+idquan+'.htm', function(data_phuong){
            if (data_phuong.error == 0) {
                $("#phuong").html('<option value="0">Chọn Phường Xã</option>');
                $.each(data_phuong.data, function (key, val) {
                    $("#phuong").append('<option value="'+val.id+'">'+val.full_name+'</option>');
                });

                var oldPhuong = '{{ old('phuong') }}';
                if (oldPhuong && idquan == '{{ old('quan') }}') {
                    $("#phuong").val(oldPhuong);
                }
                updateFinalAddressFields();
            }
        });
    });

    // Cập nhật lại address & province trước khi submit
    $('form').submit(function() {
        updateFinalAddressFields();
    });

});
</script>
@endpush
