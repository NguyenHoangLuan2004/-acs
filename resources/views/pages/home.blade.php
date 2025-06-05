@extends('welcome')
@section('content')
<div class="features_items"><!--features_items-->
    <h2 class="title text-center"> SẢN PHẨM</h2>
    <div class="row">
        <div class="col-md-4">
            <label for="sort">Sắp xếp theo</label>
                <form style="margin-bottom: 22px;">
                    <select name="sort" id="sort" class="form-control" onchange="window.location.href=this.value;">
                        @php
                            $currentSortBy = request()->query('sort_by', 'none');
                        @endphp

                        <option value="{{ Request::url() }}?sort_by=none" {{ $currentSortBy == 'none' ? 'selected' : '' }}>
                            --Lọc--
                        </option>
                        <option value="{{ Request::url() }}?sort_by=tang_dan" {{ $currentSortBy == 'tang_dan' ? 'selected' : '' }}>
                            --Giá tăng dần--
                        </option>
                        <option value="{{ Request::url() }}?sort_by=giam_dan" {{ $currentSortBy == 'giam_dan' ? 'selected' : '' }}>
                            --Giá giảm dần--
                        </option>
                        <option value="{{ Request::url() }}?sort_by=kytu_az" {{ $currentSortBy == 'kytu_az' ? 'selected' : '' }}>
                            Theo tên A đến Z
                        </option>
                        <option value="{{ Request::url() }}?sort_by=kytu_za" {{ $currentSortBy == 'kytu_za' ? 'selected' : '' }}>
                            Theo tên Z đến A
                        </option>
                    </select>
                </form>
            </div>
        </div>
    <div class="row">
        @foreach($all_product as $key => $product)
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
                <div class="product-image-wrapper h-100 d-flex flex-column justify-content-between">
                    <div class="single-products">
                        <form action="{{ URL::to('/save-cart') }}" method="POST">
                            @csrf
                            <div class="productinfo text-center">
                                <a href="{{ route('details_product', ['product_id' => $product->product_id]) }}">
                                    <img src="{{ URL::to('uploads/product/'.$product->product_image) }}" alt="{{ $product->product_name }}" />
                                    <h4 style="color: rgba(73, 73, 73, 0.979)" >{{ $product->product_name }} </h4>
                                </a>
                                <h2>{{ number_format($product->product_price, 0, ',', '.') }}đ</h2>

                                <input type="hidden" name="qty" value="1" />
                                <input type="hidden" name="productid_hidden" value="{{ $product->product_id }}" />

                                <button type="submit" class="btn btn-default add-to-cart" style="margin-top: 10px;">
                                    <i class="fa fa-shopping-cart"></i> Thêm vào giỏ hàng
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="choose">
                        <ul class="nav nav-pills nav-justified">
                            <div class="text-center mt-2">
                                <form action="{{ route('save_favorite') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="productid_hidden" value="{{ $product->product_id }}">
                                    <input type="hidden" name="qty" value="1">
                            
                                    <button type="submit" class="btn btn-link" 
                                            style="padding: 0; color: rgb(237, 143, 28); font-size: 15px; text-decoration: none;">
                                        <i class="fa fa-plus-square"></i> Yêu thích
                                    </button>
                                </form>
                            </div>                     
                        </ul>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div><!--features_items-->
@endsection



