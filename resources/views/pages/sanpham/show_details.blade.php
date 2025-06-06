@extends('welcome')
@section('content')
@foreach($product_details as $key => $value)
<div class="product-details"><!--product-details-->
    <div class="col-sm-5">
        <div class="view-product">
            <img src="{{URL::to('uploads/product/'.$value->product_image)}}" alt="" />
           
        </div>
        {{-- <div id="similar-product" class="carousel slide" data-ride="carousel">
            
              <!-- Wrapper for slides -->
                <div class="carousel-inner">
                    <div class="item active">
                      <a href=""><img src="{{URL::to('frontend/images/similar1.jpg')}}" alt=""></a>
                      <a href=""><img src="{{URL::to('frontend/images/similar2.jpg')}}" alt=""></a>
                      <a href=""><img src="{{URL::to('frontend/images/similar3.jpg')}}" alt=""></a>
                    </div>
                    
                </div>

              <!-- Controls -->
              <a class="left item-control" href="#similar-product" data-slide="prev">
                <i class="fa fa-angle-left"></i>
              </a>
              <a class="right item-control" href="#similar-product" data-slide="next">
                <i class="fa fa-angle-right"></i>
              </a>
        </div> --}}

    </div>
    <div class="col-sm-7">
        <div class="product-information"><!--/product-information-->
            <img src="images/product-details/new.jpg" class="newarrival" alt="" />
            <h2>{{$value->product_name}}</h2>
            <p>Mã sản phẩm: {{$value->product_id}}</p>
            <img src="images/product-details/rating.png" alt="" />
            <form action="{{ URL::to('/save-cart') }}" method="POST">
                {{ csrf_field() }}
            
                <div class="product-action">
                    <div class="price">
                        {{ number_format($value->product_price) }}<sup>đ</sup>
                    </div>
            
                    <label>Số lượng:</label>
                    <input name="qty" type="number" min="1" value="1" class="quantity-input" />
            
                    <input name="productid_hidden" type="hidden" value="{{ $value->product_id }}" />
            
                    <button type="submit" class="btn-add-to-cart">
                        <i class="fa fa-shopping-cart"></i> Thêm vào giỏ hàng
                    </button>
                </div>
            </form>            
            <p><b>Tình trạng:</b> Còn hàng</p>
            <p><b>Trạng thái:</b> Hàng mới</p>
            <p><b>Danh mục:</b> {{$value->category_name}}</p>
            <p><b>Nhà xuất bản:</b> {{$value->brand_name}}</p>
            
            <a href=""><img src="images/product-details/share.png" class="share img-responsive"  alt="" /></a>
        </div><!--/product-information-->
    </div>
</div><!--/product-details-->

<div class="category-tab shop-details-tab"><div class="col-sm-12">
        <ul class="nav nav-tabs">
            <li class="active"><a href="#details" data-toggle="tab">Thông tin sách</a></li>
            <li><a href="#companyprofile" data-toggle="tab">Giới thiệu sách</a></li>
        </ul>
    </div>

    <div class="tab-content">  <div class="tab-pane fade in active" id="details">
            {{-- Sử dụng nl2br() để chuyển đổi ký tự xuống dòng thành <br> --}}
            <p>{!! nl2br(e($value->product_content)) !!}</p>
        </div>
        <div class="tab-pane fade" id="companyprofile"><div class="col-sm-12">
                {{-- Sử dụng nl2br() để chuyển đổi ký tự xuống dòng thành <br> --}}
                <p>{!! nl2br(e($value->product_desc)) !!}</p>
            </div>
        </div>
    </div>
</div>
@endforeach  
<div class="recommended_items"><!--recommended_items-->
    <h2 class="title text-center">Sản phẩm liên quan</h2>
    
    <div id="recommended-item-carousel" class="carousel slide" data-ride="carousel">
        <div class="carousel-inner">
            <div class="item active">	
            @foreach($relate as $key => $related)
                <div class="col-sm-4">
                    <div class="product-image-wrapper">
                        <div class="single-products">
                            <div class="productinfo text-center">
                                <img src="{{ URL::to('uploads/product/'.$related->product_image) }}" alt="{{ $related->product_name }}" />
                                <h2>{{ number_format($related->product_price, 0, ',', '.') }}đ</h2>
                                <p>{{ $related->product_name }}</p>
                                <a href="#" class="btn btn-default add-to-cart">
                                    <i class="fa fa-shopping-cart"></i>Thêm vào giỏ hàng
                                </a>
                            </div>
                        </div>
                    </div>
                </div>   
            @endforeach         
            </div>
        </div>
         <a class="left recommended-item-control" href="#recommended-item-carousel" data-slide="prev">
            <i class="fa fa-angle-left"></i>
          </a>
          <a class="right recommended-item-control" href="#recommended-item-carousel" data-slide="next">
            <i class="fa fa-angle-right"></i>
          </a>			
    </div>
</div><!--/recommended_items-->
@endsection
