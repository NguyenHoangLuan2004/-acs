    @extends('welcome') {{-- Hoặc layout chính của trang người dùng của bạn --}}

    @section('content')
    <div class="container my-5">
        <h2 class="text-center mb-4">Chi tiết đơn hàng #{{ $order_detail->order_id }}</h2>

        <div class="row">
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        Thông tin khách hàng
                    </div>
                    <div class="card-body">
                        <p><strong>Họ và tên:</strong> {{ $order_detail->customer_name }}</p>
                        <p><strong>Email:</strong> {{ $order_detail->customer_email }}</p>
                        <p><strong>Số điện thoại:</strong> {{ $order_detail->customer_phone }}</p>
                        {{-- Thêm các thông tin khách hàng khác nếu có --}}
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-info text-white">
                        Thông tin vận chuyển
                    </div>
                    <div class="card-body">
                        <p><strong>Người nhận:</strong> {{ $order_detail->shipping_name }}</p>
                        <p><strong>Số điện thoại:</strong> {{ $order_detail->shipping_phone }}</p>
                        <p><strong>Địa chỉ:</strong> {{ $order_detail->shipping_address }}, {{ $order_detail->shipping_provinces }}</p>
                        <p><strong>Ghi chú:</strong> {{ $order_detail->shipping_notes ?? 'Không có' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                Chi tiết sản phẩm trong đơn hàng
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Ảnh</th>
                                <th>Tên sản phẩm</th>
                                <th>Giá</th>
                                <th>Số lượng</th>
                                <th>Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $total_order_amount = 0; @endphp
                            @foreach($order_products as $product)
                            <tr>
                                <td>
                                    <img src="{{ URL::to('uploads/product/'.$product->product_image) }}" alt="{{ $product->product_name }}" style="width: 50px; height: 50px; object-fit: cover;">
                                </td>
                                <td>{{ $product->product_name }}</td>
                                <td>{{ number_format((float)$product->product_base_price, 0, ',', '.') }}đ</td>
                                <td>{{ $product->product_sales_quantity }}</td>
                                <td>{{ number_format((float)$product->product_base_price * $product->product_sales_quantity, 0, ',', '.') }}đ</td>
                            </tr>
                            @php $total_order_amount += (float)$product->product_base_price * $product->product_sales_quantity; @endphp
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4" class="text-right"><strong>Tổng cộng:</strong></td>
                                <td><strong>{{ number_format((float)$total_order_amount, 0, ',', '.') }}đ</strong></td>
                            </tr>
                            <tr>
                                <td colspan="4" class="text-right"><strong>Phương thức thanh toán:</strong></td>
                                <td><strong>{{ $order_detail->payment_method }}</strong></td>
                            </tr>
                            <tr>
                                <td colspan="4" class="text-right"><strong>Trạng thái đơn hàng:</strong></td>
                                <td>
                                    <strong>
                                        <span class="badge {{ 
                                            $order_detail->order_status == 'Đang xử lý' ? 'bg-warning text-dark' : 
                                            ($order_detail->order_status == 'Đã xử lý: Đã giao hàng' ? 'bg-success text-white' : 
                                            ($order_detail->order_status == 'Đã hủy' ? 'bg-danger text-white' : 'bg-secondary text-white')) 
                                        }}">
                                            {{ $order_detail->order_status }}
                                        </span>
                                    </strong>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
            <a href="{{ route('history') }}" class="btn btn-secondary">Quay lại lịch sử đơn hàng</a>
        </div>
    </div>
    @endsection
