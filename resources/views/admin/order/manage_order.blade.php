@extends('admin_layout')
@section('admin_content')
    <div class="table-agile-info">
        <div class="panel panel-default">
            <div class="panel-heading">
                Liệt kê đơn hàng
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
                           
                            <th>Tên khách đặt hàng</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                            <th style="text-align: center;">Hiển thị</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($all_order as $key => $order)
                            <tr>
                                
                                </td>
                                <td> {{ $order->customer_name }}</td>                                                                                       
                                <td>{{ number_format($order->order_total, 0, '', '.') }} đ</td>
                                <td>{{ $order->order_status }}</td>
                                <td class="text-center">
                                    <a href="{{ URL::to('/view-order/' . $order->order_id) }}" class="text-success" title="Chi tiết" style="display: inline-block; width: 20px; text-align: center; margin-right: 5px;">
                                        <i class="fa fa-pencil-square-o"></i>
                                    </a>
                                    <a href="{{ URL::to('/delete-order/' . $order->order_id) }}" class="text-danger" title="Xoá" style="display: inline-block; width: 20px; text-align: center; margin-left: 5px;"
                                        onclick="return confirm('Bạn có chắc chắn muốn xoá đơn hàng này không?')">
                                        <i class="fa fa-times"></i>
                                    </a>
                                </td>                             
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
