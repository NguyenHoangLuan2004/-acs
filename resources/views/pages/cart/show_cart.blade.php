@extends('welcome')
@section('content')
<section id="cart_items" class="py-4">
    <div class="container">
        <div class="breadcrumbs mb-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-light p-2 rounded">
                    <li class="breadcrumb-item"><a href="{{URL::to('/')}}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Giỏ hàng của bạn</li>
                </ol>
            </nav>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fa fa-shopping-cart me-2"></i>Giỏ hàng của bạn</h4>
                    </div>
                    <div class="card-body">
                        <?php
                            $content = Cart::content();
                        ?>
                        
                        @if(count($content) > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="thead-light">
                                    <tr class="text-center">
                                        <th width="15%">Hình ảnh</th>
                                        <th width="25%">Mô tả</th>
                                        <th width="15%">Giá</th>
                                        <th width="15%">Số lượng</th>
                                        <th width="15%">Thành tiền</th>
                                        <th width="10%">Xóa</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($content as $v_content)
                                    <tr class="align-middle">
                                        <td class="text-center">
                                            <a href="{{ route('details_product', ['product_id' => $v_content->id]) }}">
                                                <img src="{{ URL::to('uploads/product/'.$v_content->options->image) }}" 
                                                    class="img-thumbnail" style="max-width: 100px;" alt="{{ $v_content->name }}" />
                                            </a>
                                        </td>
                                        <td>
                                            <h5><a href="#" class="text-decoration-none">{{$v_content->name}}</a></h5>
                                            <p class="text-muted mb-0">Mã sản phẩm: {{$v_content->id}}</p>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-info text-dark fs-6 p-2">{{number_format($v_content->price).' đ'}}</span>
                                        </td>
                                        <td class="text-center">
                                            <form action="{{url::to('/update-cart')}}" method="POST" class="d-flex align-items-center justify-content-center">
                                                {{ csrf_field() }}
                                                <div class="input-group" style="max-width: 140px;">
                                                    <input class="form-control text-center" type="number" name="quantity" value="{{$v_content->qty}}" min="1">
                                                    <input type="hidden" value="{{$v_content->rowId}}" name="rowId_cart">
                                                    <input type="submit" value="Cập nhật" name="update_qty" class="btn btn-warning btn-sm">
                                                </div>
                                            </form>
                                        </td>
                                        <td class="text-center">
                                            <span class="fw-bold">{{ number_format($v_content->price * $v_content->qty) . ' đ' }}</span>
                                        </td>                
                                        <td class="text-center">
                                            <a href="{{url::to('/delete-to-cart/'.$v_content->rowId)}}" class="btn btn-danger btn-sm">
                                                <i class="fa fa-times"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-between mt-3">
                            <a href="{{URL::to('/')}}" class="btn btn-secondary">
                                <i class="fa fa-arrow-left me-1"></i> Tiếp tục mua sắm
                            </a>
                            {{-- <a href="#" class="btn btn-danger">
                                <i class="fa fa-trash me-1"></i> Xóa tất cả
                            </a> --}}
                        </div>
                        @else
                        <div class="text-center py-5">
                            <i class="fa fa-shopping-cart fa-4x text-muted mb-3"></i>
                            <h4>Giỏ hàng của bạn đang trống</h4>
                            <p class="text-muted">Hãy thêm sản phẩm vào giỏ hàng để tiến hành thanh toán</p>
                            <a href="{{URL::to('/')}}" class="btn btn-warning mt-2">Mua sắm ngay</a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0"><i class="fa fa-money me-2"></i>Tổng thanh toán</h4>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush mb-4">
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>Giá</span>
                                <span class="text-primary fw-bold">{{ number_format((int) str_replace(',', '', Cart::subtotal())) . ' đ' }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>Thuế</span>
                                <span class="text-primary fw-bold">{{ number_format((int) str_replace(',', '', Cart::tax())) . ' đ' }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>Phí vận chuyển</span>
                                <span class="text-success fw-bold">Miễn phí</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center bg-light">
                                <span class="fw-bold">Tổng tiền</span>
                                <span class="text-danger fs-5 fw-bold">{{ number_format($total_after) . ' đ' }}</span>
                            </li>
                        </ul>

                        <?php
                            $customer_id = Session::get('customer_id');
                            if($customer_id != NULL) {
                        ?>
                            <div class="d-grid gap-2">
                                <a class="btn btn-success btn-lg" href="{{url::to('/checkout')}}">
                                    <i class="fa fa-credit-card me-1"></i> Tiến hành thanh toán
                                </a>
                            </div>
                        <?php
                            } else {
                        ?>
                            <div class="d-grid gap-2">
                                <a class="btn btn-danger btn-lg" href="{{url::to('/login-checkout')}}">
                                    <i class="fa fa-sign-in me-1"></i> Đăng nhập để thanh toán
                                </a>
                            </div>
                        <?php
                            }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection