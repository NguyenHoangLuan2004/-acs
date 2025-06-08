@extends('admin_layout')
@section('admin_content')
    <div class="table-agile-info">
        <div class="panel panel-default">
            <div class="panel-heading">
                Liệt kê sản phẩm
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
                            
                            <th>Tên sản phẩm</th>
                            <th>Giá sản phẩm</th>
                            <th>Hình ảnh</th>
                            <th>Danh mục</th>
                            <th>Nhà xuất bản</th>
                            <th>Hiển thị</th>
                            <th style="text-align: center;">Chỉnh sửa</th>
                            
                        </tr>`
                    </thead>
                    <tbody>
                        @foreach ($all_product as $key => $pro)
                            <tr>
                                
                                <td style="text-align: center;">{{ $pro->product_name }}</td>
                               
                                <td style="text-align: center;">{{ number_format($pro->product_price, 0, ',', '.') }} đ</td>
                                
                                <td style="text-align: center;">
                                    <img src="{{ asset('uploads/product/' . $pro->product_image) }}" width="70">
                                </td>
                                
                                <td style="text-align: center;">{{ $pro->category_name }}</td>
                               
                                <td style="text-align: center;">{{ $pro->brand_name }}</td>
                              
                                <td style="text-align: center;">
                                    @if ($pro->product_status == 0)
                                        <a href="{{ URL::to('/unactive-product/' . $pro->product_id) }}"
                                            title="Ẩn sản phẩm">
                                            <i class="fa fa-eye-slash text-danger"></i>
                                        </a>
                                    @else
                                        <a href="{{ URL::to('/active-product/' . $pro->product_id) }}"
                                            title="Hiển thị sản phẩm">
                                            <i class="fa fa-eye text-success"></i>
                                        </a>
                                    @endif
                                </td>
                                
                                <td style="text-align: center;">
                                    <a href="{{ URL::to('/edit-product/' . $pro->product_id) }}" title="Chỉnh sửa"
                                        style="margin-right: 8px;">
                                        <i class="fa fa-pencil-square-o text-primary"></i>
                                    </a>
                                    <a href="{{ URL::to('/delete-product/' . $pro->product_id) }}" title="Xoá"
                                        onclick="return confirm('Bạn có chắc chắn muốn xoá sản phẩm này không?')">
                                        <i class="fa fa-times text-danger"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
            <footer class="panel-footer">
                <div class="row">

                    <div class="text-center mt-4">
                        {!! $all_product->links() !!}
                    </div>
                    
                </div>
            </footer>
        </div>
    </div>
    </section>
@endsection
