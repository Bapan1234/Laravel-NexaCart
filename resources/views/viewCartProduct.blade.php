@extends('mainDesign')

@section('view_cart_product')
@if(session('order_message'))
<div style="margin-bottom: 10px;color:rgba(209, 79, 19, 0.479);background-color:rgb(94, 255, 0);">
    {{ session('order_message') }}
</div>
@endif
<div class="row" style="padding: 0px 60px">
    <div class="col-md-9">
        <table style="width: 100%; border-collapse: collapse; font-family: Arial, sans-serif;">
            <thead>
                <tr style="background-color: #f2f2f2;">
                <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">Product Title</th>
                <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">Product Price</th>
                <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">Product Image</th>
                <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">Action</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $price = 0;
                @endphp
                @foreach($carts as $cart)
                <tr style="border-bottom: 1px solid #ddd;">
                <td style="padding: 12px;">{{ $cart->product->product_title }}</td>
                <td style="padding: 12px;">{{ $cart->product->product_price }}</td>
                <td style="padding: 12px;"><img src="{{ asset('products/'.$cart->product->product_image) }}" style="width: 60px; height: auto; border-radius: 4px;"></td>
                <td style="padding: 12px;">
                    <a href="{{ route('deleteCartProduct',$cart->id) }}" onclick="return confirm('Are You Sure')" style="padding: 10px; background-color:red; color:white">Remove</a>
                </td>
                </tr>
                @php
                $price+=$cart->product->product_price;
                @endphp
                @endforeach
                <tr style="border-bottom: 1px solid #ddd; background-color:gray">
                    <td style="padding: 12px; color: green;" colspan="3">Total Price</td>
                    <td style="padding: 12px;">${{ $price }}</td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="col-md-3 form-container">
         <form action="{{ route('confirmOrder') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="address">From (Address):</label>
                <input type="text" id="address" name="address" placeholder="Enter your address" required>
            </div>

            <div class="form-group">
                <label for="phone">Phone Number:</label>
                <input type="tel" id="phone" name="phone" placeholder="Enter your phone number" required>
            </div>

            <div class="form-group">
                <button type="submit" class="btn-confirm">Order Confirm By COD</button>
            </div>
         </form>
         <div class="form-group">
            <a href="{{ route('stripe',$price) }}" style="display: inline-block; padding: 10px 20px; background-color: #007bff; color: white; text-align: center; border-radius: 5px; text-decoration: none; font-size: 16px;">
                Pay With Card
            </a>
         </div>
    </div>
</div>

@endsection
