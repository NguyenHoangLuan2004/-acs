@extends('admin_layout')
@section('admin_content')
    <div class="table-agile-info">
        <div class="panel panel-default">
            <div class="panel-heading">
                Liệt kê danh mục sản phẩm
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
                           
                            <th>Tên danh mục</th>
                            <th>Hiển thị</th>
                            <th style="text-align: center;">Chỉnh sửa</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($all_category_product as $key => $category_pro)
                            <tr>
                                
                                </td>
                                <td>{{ $category_pro->category_name }} </td>
                                <td><span class="text-ellipsis">
                                        @if ($category_pro->category_status == 0)
                                            <a
                                                href="{{ URL::to('/unactive-category-product/' . $category_pro->category_id) }}">
                                                <span class="fa-eye-styling fa fa-eye"></span>
                                            </a>
                                        @else
                                            <a
                                                href="{{ URL::to('/active-category-product/' . $category_pro->category_id) }}">
                                                <span class="fa-eye-styling-slash fa fa-eye-slash "></span>
                                            </a>
                                        @endif
                                    </span></td>
                                <td style="text-align: center;">
                                    <a href="{{ URL::to('/edit-category-product/' . $category_pro->category_id) }}"
                                        title="Chỉnh sửa" style="margin-right: 8px;">
                                        <i class="fa fa-pencil-square-o text-success"></i>
                                    </a>
                                    <a href="{{ URL::to('/delete-category-product/' . $category_pro->category_id) }}"
                                        title="Xoá"
                                        onclick="return confirm('Bạn có chắc chắn muốn xoá danh mục này không?')">
                                        <i class="fa fa-times text-danger"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    </section>
    </div>
@endsection
