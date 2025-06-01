@extends('welcome')
@section('content')
<section id="favorite_items" class="py-4">
    <div class="container">
        <div class="breadcrumbs mb-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-light p-2 rounded">
                    <li class="breadcrumb-item"><a href="{{URL::to('/')}}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Sản phẩm yêu thích của bạn</li>
                </ol>
            </nav>
        </div>

        <div class="card shadow-sm mb-5">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Danh sách sản phẩm yêu thích</h4>
            </div>
            <div class="card-body">
                <?php
                    $favorite = Cart::content();             
                ?>
                
                @if(count($favorite) > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="thead-light">
                            <tr class="text-center">
                                <th width="15%">Hình ảnh</th>
                                <th width="25%">Mô tả</th>
                                <th width="15%">Giá</th>
                                <th width="20%">Thao tác</th>
                                <th width="15%">Thành tiền</th>
                                <th width="10%">Xóa</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($favorite as $p_favorite)
                            <tr class="align-middle">
                                <td class="text-center">
                                    <a href="{{ route('details_product', ['product_id' => $p_favorite->id]) }}">
                                        <img src="{{ URL::to('uploads/product/'.$p_favorite->options->image) }}" 
                                            class="img-thumbnail" style="max-width: 100px;" alt="{{ $p_favorite->name }}" />
                                    </a>
                                </td>
                                <td>
                                    <h5><a href="#" class="text-decoration-none">{{$p_favorite->name}}</a></h5>
                                    <p class="text-muted mb-0">Mã sản phẩm: {{$p_favorite->id}}</p>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-info text-dark fs-6 p-2">{{number_format($p_favorite->price).' đ'}}</span>
                                </td>
                                <td class="text-center">
                                    <form action="{{ url('/save-cart') }}" method="POST">
                                        {{ csrf_field() }}
                                        <input type="hidden" name="productid_hidden" value="{{ $p_favorite->id }}">
                                        <div class="input-group mb-2">
                                            <input type="number" name="qty" value="1" min="1" max="10" class="form-control text-center">
                                            <button type="submit" class="btn btn-success">
                                                <i class="fa fa-shopping-cart me-1"></i> Thêm vào giỏ
                                            </button>
                                        </div>
                                    </form>
                                </td>
                                <td class="text-center">
                                    <span class="fw-bold">{{ number_format($p_favorite->price * $p_favorite->qty) . ' đ' }}</span>
                                </td>                
                                <td class="text-center">
                                    <a href="{{url::to('/delete-favorite/'.$p_favorite->rowId)}}" class="btn btn-danger btn-sm">
                                        <i class="fa fa-times"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-end mt-3">
                    <a href="{{URL::to('/')}}" class="btn btn-secondary me-2">
                        <i class="fa fa-arrow-left me-1"></i> Tiếp tục mua sắm
                    </a>
                </div>
                @else
                <div class="text-center py-5">
                    <i class="fa fa-heart-o fa-4x text-muted mb-3"></i>
                    <h4>Bạn chưa có sản phẩm yêu thích nào</h4>
                    <p class="text-muted">Hãy thêm sản phẩm vào danh sách yêu thích để xem ở đây</p>
                    <a href="{{URL::to('/')}}" class="btn btn-warning mt-2">Khám phá sản phẩm ngay</a>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection