@extends('admin.mainDesign')

<base href="/public">

@section('update_category')
    @if(session('updateCategory_message'))
        <div style="border: 1px solid blue; color: white; border-radius: 4px; padding: 10px; background-color: blue; margin-bottom: 10px;">
            {{ session('updateCategory_message') }}
        </div>
    @endif

<div class="container-fluid" style="padding: 20px;">
    <form action="{{ route('admin.postUpdateCategory',$category->id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div style="margin-bottom: 15px;">
            <label for="categoryName" style="display: block; margin-bottom: 5px;">Category Name</label>
            <input type="text" name="categoryName" id="categoryName" value="{{ $category->category_name }}" style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ddd;">
        </div>

        <div>
            <input type="submit" name="submit" value="Update Category" style="width: 100%; padding: 12px; background-color: #00bcd4; color: white; border-radius: 5px; border: none; cursor: pointer;">
        </div>
    </form>
</div>

@endsection
