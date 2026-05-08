<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Invoice</title>
</head>
<body>
    <h1>Invoice</h1>
    <center>
        Customer Name    : {{ $data->user->name }}<br><br><br>
        Customer Phone   : {{ $data->receiver_phone }}<br><br><br>
        Customer Adress  : {{ $data->receiver_address }}<br><br><br>
        Product          : {{ $data->product->product_title }}<br><br><br>
        Product Price    : {{ $data->product->product_price }}<br><br><br>

    </center>
</body>
</html>
