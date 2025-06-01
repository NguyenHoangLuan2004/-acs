@extends('welcome') {{-- Hoặc layout chính của trang người dùng của bạn --}}

@section('content')
<div class="container my-5">
    <h2 class="text-center mb-4">Lịch sử đơn hàng của bạn</h2>

    @if(Session::has('message'))
        <div class="alert alert-success text-center">
            {{ Session::get('message') }}
        </div>
    @endif
    @if(Session::has('error'))
        <div class="alert alert-danger text-center">
            {{ Session::get('error') }}
        </div>
    @endif

    @if($order_history->isEmpty())
        <div class="alert alert-info text-center" role="alert">
            Bạn chưa có đơn hàng nào.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Mã đơn hàng</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th>Ngày đặt</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order_history as $order)
                    <tr>
                        <td>#{{ $order->order_id }}</td>
                        <td>{{ number_format((float)$order->order_total, 0, ',', '.') }}đ</td>
                        <td>
                            <span class="badge {{ 
                                $order->order_status == 'Đang xử lý' ? 'bg-warning text-dark' : 
                                ($order->order_status == 'Đã xử lý: Đã giao hàng' ? 'bg-success text-white' : 
                                ($order->order_status == 'Đã hủy' ? 'bg-danger text-white' : 'bg-secondary text-white')) 
                            }}">
                                {{ $order->order_status }}
                            </span>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($order->created_at)->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('view.order.history.detail', ['order_id' => $order->order_id]) }}" class="btn btn-sm btn-info">
                                Xem chi tiết
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
