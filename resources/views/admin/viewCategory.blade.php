@extends('admin.mainDesign')

@section('view_category')

@if(session('deleteCategory_message'))
<div style="margin-buttom:10px;color:rgb(17, 16, 16);background-color:orangered;">
    {{ session('deleteCategory_message') }}
</div>
@endif
<table style="width: 100%; border-collapse: collapse; font-family: Arial, sans-serif;">
  <thead>
    <tr style="background-color: #f2f2f2;">
      <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">Category ID</th>
      <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">Category Name</th>
      <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">Action</th>
    </tr>
  </thead>
  <tbody>
    @foreach($categories as $category)
    <tr style="border-bottom: 1px solid #ddd;">
      <td style="padding: 12px;">{{ $category->id }}</td>
      <td style="padding: 12px;">{{ $category->category_name }}</td>
      <td style="padding: 12px;">
        <a href="{{ route('admin.updateCategory',$category->id) }}" style="color:green">Update</a>&nbsp;&nbsp;
        <a href="{{ route('admin.deleteCategory',$category->id) }}" onclick="return confirm('Are You Sure')">Delete</a>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>

@endsection
