@extends('admin_layout')
@section('admin_content')
    <div class="table-agile-info">
        <div class="panel panel-default">
            <div class="panel-heading">
                Liệt kê sản phẩm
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
                            <th style="width:20px;">
                                <label class="i-checks m-b-none">
                                    <input type="checkbox"><i></i>
                                </label>
                            </th>
                            <th>Tên sản phẩm</th>
                            <th>Giá sản phẩm</th>
                            <th>Hình ảnh</th>
                            <th>Danh mục</th>
                            <th>Nhà xuất bản</th>
                            <th>Hiển thị</th>
                            <th style="text-align: center;">Chỉnh sửa</th>
                            <th style="width:30px;"></th>
                        </tr>`
                    </thead>
                    <tbody>
                        @foreach ($all_product as $key => $pro)
                            <tr>
                                <!-- Checkbox -->
                                <td style="text-align: center;">
                                    <label class="i-checks m-b-none">
                                        <input type="checkbox" name="post[]"><i></i>
                                    </label>
                                </td>
                                <!-- Tên sản phẩm -->
                                <td style="text-align: center;">{{ $pro->product_name }}</td>
                                <!-- Giá sản phẩm -->
                                <td style="text-align: center;">{{ number_format($pro->product_price, 0, ',', '.') }} đ</td>
                                <!-- Hình ảnh -->
                                <td style="text-align: center;">
                                    <img src="{{ asset('uploads/product/' . $pro->product_image) }}" width="70">
                                </td>
                                <!-- Danh mục -->
                                <td style="text-align: center;">{{ $pro->category_name }}</td>
                                <!-- Nhà xuất bản -->
                                <td style="text-align: center;">{{ $pro->brand_name }}</td>
                                <!-- Hiển thị -->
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
                                <!-- Chỉnh sửa + Xoá -->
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

                    {{-- <div class="col-sm-5 text-center">
                        <small class="text-muted inline m-t-sm m-b-sm"></small>
                    </div> --}}
                    <div class="text-center mt-4">
                        {!! $all_product->links() !!}
                    </div>
                    {{-- <div class="col-sm-7 text-right text-center-xs">
                        <ul class="pagination pagination-sm m-t-none m-b-none">
                            <li><a href=""><i class="fa fa-chevron-left"></i></a></li>
                            <li><a href="">1</a></li>
                            <li><a href="">2</a></li>
                            <li><a href="">3</a></li>
                            <li><a href="">4</a></li>
                            <li><a href=""><i class="fa fa-chevron-right"></i></a></li>
                        </ul>
                    </div> --}}
                </div>
            </footer>
        </div>
    </div>
    </section>
@endsection
