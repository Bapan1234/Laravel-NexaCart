@extends('mainDesign')
<base href="/public">
@section('payment')
<div class="container">
    <div class="row">
        <div class="col-md-6 col-md-offset-3">
            <div class="panel panel-default credit-card-box">
                <div class="panel-heading display-table" >
                        <h3 class="panel-title" >Payment Details</h3>
                </div>
                <div class="panel-body">
                    @if (Session::has('success'))
                        <div class="alert alert-success text-center">
                            <a href="#" class="close" data-dismiss="alert" aria-label="close">×</a>
                            <p>{{ Session::get('success') }}</p>
                        </div>
                    @endif
                    <form action="{{ route('stripe.post') }}" method="post" class="payment-form" id="payment-form">
                        @csrf
                        <div class="form-row">
                            <label for="name_on_card">Name on Card</label>
                            <input type="text" id="name_on_card" name="name_on_card" required>
                        </div>
                        <div class="form-row">
                            <label for="address">Address</label>
                            <input type="text" id="address" name="address" required>
                        </div>
                        <div class="form-row">
                            <label for="phone">Phone</label>
                            <input type="text" id="phone" name="phone" required>
                        </div>
                        <div class="form-row">
                            <label for="card_number">Card Number</label>
                            <input type="text" id="card_number" name="card_number" class="card-number" required>
                        </div>
                        <div class="form-row">
                            <label for="card_cvc">CVC</label>
                            <input type="text" id="card_cvc" name="card_cvc" class="card-cvc" required>
                        </div>
                        <div class="form-row">
                            <label for="expiry_month">Expiration Month</label>
                            <input type="text" id="expiry_month" name="expiry_month" class="card-expiry-month" required>
                        </div>
                        <div class="form-row">
                            <label for="expiry_year">Expiration Year</label>
                            <input type="text" id="expiry_year" name="expiry_year" class="card-expiry-year" required>
                        </div>
                        <div class="error-message" style="display: none;">
                            <p>Please correct the errors and try again.</p>
                        </div>
                        <div class="form-row">
                            <button type="submit" class="submit-btn">Pay Now (${{ $prices }})</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>



</div>
@endsection
