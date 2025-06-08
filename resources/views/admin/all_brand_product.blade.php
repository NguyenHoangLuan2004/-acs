@extends('admin_layout')
@section('admin_content')
    <div class="table-agile-info">
        <div class="panel panel-default">
            <div class="panel-heading">
                Liệt kê nhà xuất bản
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
                            {{-- <th style="width:20px;">
                                <label class="i-checks m-b-none">
                                    <input type="checkbox"><i></i>
                                </label>
                            </th> --}}
                            <th>Tên nhà xuất bản</th>
                            <th>Hiển thị</th>
                            <th style="text-align: center;">Chỉnh sửa</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($all_brand_product as $key => $brand_pro)
                            <tr>
                                {{-- <td><label class="i-checks m-b-none"><input type="checkbox" name="post[]"><i></i></label> --}}
                                </td>
                                <td>{{ $brand_pro->brand_name }} </td>
                                <td><span class="text-ellipsis">
                                        @if ($brand_pro->brand_status == 0)
                                            <a
                                                href="{{ URL::to('/unactive-brand-product/' . $brand_pro->brand_id) }}">
                                                <span class="fa-eye-styling fa fa-eye"></span>
                                            </a>
                                        @else
                                            <a
                                                href="{{ URL::to('/active-brand-product/' . $brand_pro->brand_id) }}">
                                                <span class="fa-eye-styling-slash fa fa-eye-slash"></span>
                                            </a>
                                        @endif
                                    </span></td>
                                <td style="text-align: center;">
                                    <a href="{{ URL::to('/edit-brand-product/' . $brand_pro->brand_id) }}"
                                        title="Chỉnh sửa" style="margin-right: 8px;">
                                        <i class="fa fa-pencil-square-o text-success"></i>
                                    </a>
                                    <a href="{{ URL::to('/delete-brand-product/' . $brand_pro->brand_id) }}"
                                        title="Xoá"
                                        onclick="return confirm('Bạn có chắc chắn muốn xoá nhà xuất bản này không?')">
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
