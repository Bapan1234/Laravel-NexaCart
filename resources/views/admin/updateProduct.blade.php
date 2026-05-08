@extends('admin.mainDesign')
<base href="/public">
@section('update_product')
    @if(session('productUpdate_message'))
        <div style="border: 1px solid blue; color: white; border-radius: 4px; padding: 10px; background-color: blue; margin-bottom: 10px;">
            {{ session('productUpdate_message') }}
        </div>
    @endif

<div class="container-fluid" style="padding: 20px;">
    <form action="{{ route('admin.postUpdateProduct',$product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div style="margin-bottom: 15px;">
            <label for="product_category" style="display: block; margin-bottom: 5px;">Category</label>
            <select name="product_category" id="product_category" class="form-select" style="width: 100%; padding: 10px; border-radius: 5px;">
                <option value="">Select Category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->category_name }}"{{ $category->category_name==$product->product_category ? 'selected' : ''}}>{{ $category->category_name }}</option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom: 15px;">
            <label for="product_title" style="display: block; margin-bottom: 5px;">Product Title</label>
            <input type="text" name="product_title" id="product_title" value="{{ $product->product_title }}" placeholder="Enter Product Title" style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ddd;">
        </div>

        <div style="margin-bottom: 15px;">
            <label for="product_description" style="display: block; margin-bottom: 5px;">Product Description</label>
            <textarea name="product_description" id="product_description" placeholder="Product Description ..." style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ddd;">{{ $product->product_description }}</textarea>
        </div>

        <div style="margin-bottom: 15px;">
            <label for="product_quentity" style="display: block; margin-bottom: 5px;">Product Quantity</label>
            <input type="number" name="product_quentity" id="product_quentity" value="{{ $product->product_quentity }}" placeholder="Enter Product Quantity" style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ddd;">
        </div>

        <div style="margin-bottom: 15px;">
            <label for="Product_price" style="display: block; margin-bottom: 5px;">Product Price</label>
            <input type="number" name="product_price" id="product_price" value="{{ $product->product_price }}"placeholder="Enter Product Price" style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ddd;">
        </div>

        <div style="margin-bottom: 15px;">
            <label for="product_image">Old Image</label>
            <img src="{{ asset('products/'.$product->product_image) }}" style="width: 60px; height: auto; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label for="product_image">Product New Image</label>
            <input type="file" name="product_image" id="product_image" style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ddd;">
        </div>

        <div>
            <input type="submit" name="submit" value="Update Product" style="width: 100%; padding: 12px; background-color: #00bcd4; color: white; border-radius: 5px; border: none; cursor: pointer;">
        </div>
    </form>
</div>

@endsection
