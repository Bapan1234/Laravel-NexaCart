@extends('admin.mainDesign')

@section('view_product')

@if(session('deleteProduct_message'))
<div style="margin-bottom: 10px;color:rgb(17, 16, 16);background-color:orangered;">
    {{ session('deleteProduct_message') }}
</div>
@endif
<div class="list-inline-item">
    <form action="{{ route('admin.searchProduct') }}" method="POST">
        @csrf
        <div class="form-group">
        <input type="search" name="search" placeholder="What are you searching for...">
        <button type="submit" class="submit">Search</button>
        </div>
    </form>
</div>
<table style="width: 100%; border-collapse: collapse; font-family: Arial, sans-serif;">
  <thead>
    <tr style="background-color: #f2f2f2;">
      <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">Product ID</th>
      <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">Product Category</th>
      <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">Product Title</th>
      <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">Product Description</th>
      <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">Product Quentity</th>
      <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">Product Price</th>
      <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">Product Image</th>
      <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">Action</th>
    </tr>
  </thead>
  <tbody>
    @foreach($products as $product)
    <tr style="border-bottom: 1px solid #ddd;">
      <td style="padding: 12px;">{{ $product->id }}</td>
      <td style="padding: 12px;">{{ $product->product_category }}</td>
      <td style="padding: 12px;">{{ $product->product_title }}</td>
      <td style="padding: 12px;">{{ Str::limit($product->product_description,50,'.....') }}</td>
      <td style="padding: 12px;">{{ $product->product_quentity }}</td>
      <td style="padding: 12px;">${{ $product->product_price }}</td>
      <td style="padding: 12px;"><img src="{{ asset('products/'.$product->product_image) }}" style="width: 60px; height: auto; border-radius: 4px;"></td>
      <td style="padding: 12px;">
        <a href="{{ route('admin.updateProduct',$product->id) }}" style="color:green">Update</a>&nbsp;&nbsp;
        <a href="{{ route('admin.deleteProduct',$product->id) }}" onclick="return confirm('Are You Sure')">Delete</a>
      </td>
    </tr>
    @endforeach
    {{ $products->links() }}
  </tbody>
</table>

@endsection
