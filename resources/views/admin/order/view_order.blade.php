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
                            <td>{{$order_by_id->customer_name}} </td>
                            <td>{{$order_by_id->customer_email}} </td>
                            <td>{{$order_by_id->customer_birthday}} </td>                     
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
                            <td>{{$order_by_id->shipping_name}} </td>
                            <td>{{$order_by_id->shipping_phone}} </td>
                            <td>{{$order_by_id->shipping_address}} </td>
                            <td>{{$order_by_id->shipping_provinces}} </td>     
                            <td>{{$order_by_id->shipping_notes}} </td>                   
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
            {{-- <div class="row w3-res-tb">
                <div class="col-sm-5 m-b-xs">
                    <select class="input-sm form-control w-sm inline v-middle">
                        <option value="0">Bulk action</option>
                        <option value="1">Delete selected</option>
                        <option value="2">Bulk edit</option>
                        <option value="3">Export</option>
                    </select>
                    <button class="btn btn-sm btn-default">Apply</button>
                </div>
                <div class="col-sm-4">
                </div>
                <div class="col-sm-3">
                    <div class="input-group">
                        <input type="text" class="input-sm form-control" placeholder="Search">
                        <span class="input-group-btn">
                            <button class="btn btn-sm btn-default" type="button">Go!</button>
                        </span>
                    </div>
                </div>
            </div> --}}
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
                            <th>Tên sản phẩm</th>
                            <th>Số lượng</th>
                            <th>Thành tiền</th>
                            <th>Tổng tiền</th>
                        </tr>
                    </thead>
                    <tbody>       
                            <tr>                         
                                </td>
                                <td>{{$order_by_id->product_name}} </td>
                                <td>{{$order_by_id->product_sales_quantity}} </td>
                                <td>{{ number_format($order_by_id->product_price, 0, ',', '.') . ' đ' }}
                                </td>
                                <td>{{ number_format($order_by_id->product_price * $order_by_id->product_sales_quantity, 0, ',', '.') }} đ</td>                 
                            </tr>            
                    </tbody>
                </table>    
            </div>
            {{-- <footer class="panel-footer">
                <div class="row">

                    <div class="col-sm-5 text-center">
                        <small class="text-muted inline m-t-sm m-b-sm">showing 20-30 of 50 items</small>
                    </div>
                    <div class="col-sm-7 text-right text-center-xs">
                        <ul class="pagination pagination-sm m-t-none m-b-none">
                            <li><a href=""><i class="fa fa-chevron-left"></i></a></li>
                            <li><a href="">1</a></li>
                            <li><a href="">2</a></li>
                            <li><a href="">3</a></li>
                            <li><a href="">4</a></li>
                            <li><a href=""><i class="fa fa-chevron-right"></i></a></li>
                        </ul>
                    </div>
                </div>
            </footer> --}}
            <tfoot>
        <tr>
            <td colspan="3" class="text-right"><strong>Tổng cộng:</strong></td>
            <td><strong>{{ number_format($total_price, 0, ',', '.') }}đ</strong></td>
        </tr>
    <tr>
        <td colspan="3" class="text-right"><strong>Trạng thái đơn hàng:</strong></td>
        <td>
            <form action="{{ url('/admin/order/update-status/' . $order->order_id) }}" method="POST">
                @csrf
                <div class="d-flex align-items-center">
                    <select name="order_status" class="form-select form-control-sm me-2" onchange="this.form.submit()">
                        <option value="Đang xử lý" {{ $order->order_status == 'Đang xử lý' ? 'selected' : '' }}>Đang xử lý</option>
                        <option value="Đã xử lý: Đã giao hàng" {{ $order->order_status == 'Đã xử lý: Đã giao hàng' ? 'selected' : '' }}>Đã xử lý: Đã giao hàng</option>
                        <option value="Đã hủy" {{ $order->order_status == 'Đã hủy' ? 'selected' : '' }}>Đã hủy</option>
                    </select>
                </div>
            </form>
            {{-- Bạn vẫn có thể giữ phần hiển thị badge nếu muốn, nhưng nó sẽ được cập nhật sau khi submit form --}}
            {{-- <span class="badge {{ 
                $order->order_status == 'Đang xử lý' ? 'bg-warning text-dark' : 
                ($order->order_status == 'Đã xử lý: Đã giao hàng' ? 'bg-success text-white' : 
                ($order->order_status == 'Đã hủy' ? 'bg-danger text-white' : 'bg-secondary text-white')) 
            }}">
                {{ $order->order_status }}
            </span> --}}
        </td>
    </tr>
</tfoot>
        </div>
    </div>
@endsection
