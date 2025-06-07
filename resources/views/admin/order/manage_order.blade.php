@extends('admin_layout')
@section('admin_content')
    <div class="table-agile-info">
        <div class="panel panel-default">
            <div class="panel-heading">
                Liệt kê đơn hàng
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
                            {{-- <th style="width:20px;">
                                <label class="i-checks m-b-none">
                                    <input type="checkbox"><i></i>
                                </label>
                            </th> --}}
                            <th>Tên khách đặt hàng</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                            <th style="text-align: center;">Hiển thị</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($all_order as $key => $order)
                            <tr>
                                {{-- <td><label class="i-checks m-b-none"><input type="checkbox" name="post[]"><i></i></label> --}}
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
        </div>
    </div>
@endsection
