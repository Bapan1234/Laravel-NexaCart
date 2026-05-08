@extends('mainDesign')
<base href="/public">
@section('product_details')
    @if(session('cart_message'))
        <div style="border: 1px solid blue; color: white; border-radius: 4px; padding: 10px; background-color: blue; margin-bottom: 10px;">
            {{ session('cart_message') }}
        </div>
    @endif
<div class="container">
    <div class="heading_container heading_center">
        <h2>
            Product Details
        </h2>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="img-box">
                <img src="{{ asset('products/' . $product->product_image) }}" alt="{{ $product->product_title }}">
            </div>
        </div>
        <div class="col-md-6">
            <div class="detail-box">
                <h3>{{ $product->product_title }}</h3>
                <h4>Price: ${{ $product->product_price }}</h4>
                <p>{{ $product->product_description }}</p>
                <div class="btn-box">
                    <a href="{{ route('addToCart',$product->id) }}">
                        Add to Cart
                    </a><br>
                    <a href="{{ route('viewAllProduct') }}" style="margin-left: 22px;">
                    View All Products
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
