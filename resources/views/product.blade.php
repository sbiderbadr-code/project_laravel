@extends('layout.master')

@section('content')
<div class="product-section mt-150 mb-150">
    <div class="container">
        <div class="row">
            @foreach ($product as $item)
                <div class="col-lg-4 col-md-6 text-center strawberry">
                    <div class="single-product-item">
                        <div class="product-image">
                                <a href="{{ route('/product/{{$item->Catogory_id}}) }}">
                                 <img src="{{ asset($item->imgpath) }}" alt="">
                      </a>

                        </div>
                        <h3>{{ $item->name }}</h3>
                        <p class="product-price">
                            <span>{{ $item->quantity }}</span> {{ $item->price }}$
                        </p>
                        <a href="cart.html" class="cart-btn">
                            <i class="fas fa-shopping-cart"></i> Add to Cart
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
