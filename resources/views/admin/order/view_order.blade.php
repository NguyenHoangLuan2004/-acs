@extends('admin_layout')
@section('admin_content')
{{-- Thông tin khách hàng --}}
    <div class="table-agile-info">
        <div class="panel panel-default">
            <div class="panel-heading">
                Thông tin tài khoản khách hàng
            </div>        
            <div class="table-responsive">
                <?php
                $message = Session::get('message');
                if ($message) {
                    echo '<span class="text-alert">' . $message . '</span>';
                    Session::put('message', null);
                }
                ?>
                <table class="table table-striped b-t b-light">
                    <thead>
                        <tr>
                            <th>Họ và tên</th>
                            <th>E-mail</th>
                            <th>Ngày sinh</th>
                        </tr>
                    </thead>
                    <tbody>        
                        <tr>
                            <td>{{ $order_info->customer_name }}</td>
                            <td>{{ $order_info->customer_email }}</td>
                            <td>{{ $order_info->customer_birthday }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<br>
{{-- Thông tin vận chuyển --}}
    <div class="table-agile-info">
        <div class="panel panel-default">
            <div class="panel-heading">
                Thông tin vận chuyển
            </div>        
            <div class="table-responsive">
                <?php
                $message = Session::get('message');
                if ($message) {
                    echo '<span class="text-alert">' . $message . '</span>';
                    Session::put('message', null);
                }
                ?>
                <table class="table table-striped b-t b-light">
                    <thead>
                        <tr>
                            <th>Họ và tên</th>
                            <th>Số điện thoại</th>
                            <th>Địa chỉ</th>
                            <th>Tỉnh/Thành phố</th>
                            <th>Ghi chú</th>
                        </tr>
                    </thead>
                    <tbody>        
                        <tr>
                            <td>{{$order_info->shipping_name}} </td>
                            <td>{{$order_info->shipping_phone}} </td>
                            <td>{{$order_info->shipping_address}} </td>
                            <td>{{$order_info->shipping_provinces}} </td>     
                            <td>{{$order_info->shipping_notes}} </td>                   
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<br><br>
{{-- Chi tiết đơn hàng --}}
<div class="table-agile-info">
    <div class="panel panel-default">
        <div class="panel-heading">
            Liệt kê chi tiết đơn hàng
        </div>
        <div class="table-responsive">
            @if ($order_details_list->isNotEmpty()) 
            <table class="table table-striped b-t b-light">
                <thead>
                    <tr>
                        <th>Tên sản phẩm</th>
                        <th>Số lượng</th>
                        <th>Thành tiền</th>
                        <th class="text-right">Tổng tiền sản phẩm</th>
                </thead>
                <tbody>
                    @foreach($order_details_list as $detail) 
                    <tr>
                        <td>{{ $detail->product_name }}</td>
                        <td>{{ $detail->product_sales_quantity }}</td>
                        <td>{{ number_format($detail->product_price, 0, ',', '.') }}đ</td> 
                        <td class="text-right">{{ number_format($detail->product_price * $detail->product_sales_quantity, 0, ',', '.') }}đ</td>
                    @endforeach
                </tbody>
                
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-right"><strong>Tổng cộng:</strong></td>
                        <td class="text-right"><strong>{{ number_format($total_price, 0, ',', '.') }}đ</strong></td> 
                    </tr>
                    <tr>
                        <td colspan="3" class="text-right"><strong>Trạng thái đơn hàng:</strong></td>
                        <td class="text-right">
                            <form action="{{ url('/admin/order/update-status/' . $order_info->order_id) }}" method="POST" style="margin-bottom: 0;">
                                @csrf
                                {{-- Loại bỏ d-flex và justify-content-end ở đây để thử căn chỉnh bằng flexbox của td --}}
                                <select name="order_status" id="order_status" class="form-control form-control-sm" onchange="this.form.submit();" style="display: inline-block; width: auto; max-width: 100%;"> {# Thêm display: inline-block và max-width: 100% #}
                                    @php
                                        $currentStatus = $order_info->order_status ?? 'Đang xử lý';
                                    @endphp
                                    <option value="Đang xử lý" {{ $currentStatus == 'Đang xử lý' ? 'selected' : '' }}>Đang xử lý</option>
                                    <option value="Đã xử lý: Đã giao hàng" {{ $currentStatus == 'Đã xử lý: Đã giao hàng' ? 'selected' : '' }}>Đã xử lý: Đã giao hàng</option>
                                    <option value="Đã hủy" {{ $currentStatus == 'Đã hủy' ? 'selected' : '' }}>Đã hủy</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                </tfoot>
            </table>
            @else
                <p>Không có sản phẩm nào trong đơn hàng này.</p>
            @endif
        </div>
    </div>
</div>
@endsection
