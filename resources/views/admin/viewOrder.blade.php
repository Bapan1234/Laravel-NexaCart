@extends('admin.mainDesign')

@section('view_order')
@if(session('update_order'))
<div style="margin-bottom: 10px;color:rgb(17, 16, 16);background-color:rgb(94, 255, 0);">
    {{ session('update_order') }}
</div>
@endif
<table style="width: 100%; border-collapse: collapse; font-family: Arial, sans-serif;">
  <thead>
    <tr style="background-color: #f2f2f2;">
      <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">Customer Name</th>
      <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">Customer Contact</th>
      <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">Customer Address</th>
      <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">Product Title</th>
      <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">Product Price</th>
      <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">Product Image</th>
      <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">Status</th>
      <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">Action</th>
    </tr>
  </thead>
  <tbody>
    @foreach($orders as $order)
    <tr style="border-bottom: 1px solid #ddd;">
      <td style="padding: 12px;">{{ $order->user->name }}</td>
      <td style="padding: 12px;">{{ $order->receiver_phone }}</td>
      <td style="padding: 12px;">{{ $order->receiver_address }}</td>
      <td style="padding: 12px;">{{ $order->product->product_title }}</td>
      <td style="padding: 12px;">${{ $order->product->product_price }}</td>
      <td style="padding: 12px;"><img src="{{ asset('products/'.$order->product->product_image) }}" style="width: 60px; height: auto; border-radius: 4px;"></td>
      <td style="padding: 12px;">
        <form action="{{ route('admin.changeStatus',$order->id) }}" method="POST">
            @csrf
            <select name="statusChange">
                <option value="pending"{{ $order->status =="pending"?'selected':'' }}>Pending</option>
                <option value="delieverd"{{ $order->status =="delieverd"?'selected':'' }}>Deleverd</option>
            </select>
            <input type="submit" name="submit" value="Submit" onclick="return confirm('Are You Sure ?')">
        </form>
      </td>
      <td style="padding: 12px;">
        <a href="{{ route('admin.downloadPdf',$order->id) }}" class="btn btn-primary">Download PDF</a>
      </td>
    </tr>
    @endforeach
    {{ $orders->links() }}
  </tbody>
</table>
@endsection
