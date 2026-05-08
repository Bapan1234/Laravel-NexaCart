<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\ProductCart;
use App\Models\Order;
use App\Models\Contact;
use Session;
use Stripe;

class UserController extends Controller
{
    //check user is admin or normal user
    public function index(){
        if(Auth::check() && Auth::user()->user_type =='user'){
            return view('dashboard');
        }
        else if(Auth::check() && Auth::user()->user_type =='admin'){
            return view('admin.dashboard');
        }
    }

    //for index page
    public function home(){
        if(Auth::check()){
            $count = ProductCart::where('user_id',Auth::id())->count();
        }
        else{
            $count='';
        }
        $products = Product::latest()->take(2)->get();
        return view('index',compact('products','count'));
    }
    
    //for product details page
    public function productDetails($id){
        if(Auth::check()){
            $count = ProductCart::where('user_id',Auth::id())->count();
        }
        else{
            $count='';
        }
        $product = Product::findOrFail($id);
        return view('productDetails',compact('product','count'));
    }

    //for view all product page
    public function viewAllProduct(){
        if(Auth::check()){
            $count = ProductCart::where('user_id',Auth::id())->count();
        }
        else{
            $count='';
        }
        $products = Product::all();
        return view('viewAllProduct',compact('products','count'));
    }

    //for insert data into product_cart table
    public function addToCart($id){
        $product = Product::findOrFail($id);
        $product_cart=new ProductCart();
        $product_cart->user_id=Auth::id();
        $product_cart->product_id=$product->id;
        $product_cart->save();
        return redirect()->back()->with('cart_message','Added to The Cart');
    }

    //for view cart page product
    public function cartProducts(){
        if(Auth::check()){
            $count = ProductCart::where('user_id',Auth::id())->count();
            $carts = ProductCart::where('user_id',Auth::id())->get();
        }
        else{
            $count='';
        }
        return view('viewCartProduct',compact('count','carts'));
    }

    //for delete cart product
    public function deleteCartProduct($id){
        $cart = ProductCart::findOrFail($id);
        $cart->delete();
        return redirect()->back()->with('deleteCart_message','Deleted Sucessfully!');
    }

    //for insert data into orders table data
    public function confirmOrder(Request $request){
        $cartProducts = ProductCart::where('user_id',Auth::id())->get();
        $address =$request->address;
        $phone =$request->phone;
        foreach($cartProducts as $cartProduct)
        {
            $order = new Order();
            $order->user_id=Auth::id();
            $order->receiver_address= $address;
            $order->receiver_phone= $phone;
            $order->product_id=$cartProduct->product_id;
            $order->save();
        }
        $carts = ProductCart::where('user_id',Auth::id())->get();
        foreach($carts as $cart){
            $cartId = ProductCart::find($cart->id);
            $cartId->delete();
        }

        return redirect()->back()->with('order_message','Order Placed Sucessfully!');
    }

    //for my dashboard order list view
    public function myOrders(){
        $orders = Order::where('user_id',Auth::id())->get();
        return view('myOrders',compact('orders'));
    }

    //for payment page open
    public function stripe($price)
    {
        $prices = $price;
        if(Auth::check()){
            $count = ProductCart::where('user_id',Auth::id())->count();
            $carts = ProductCart::where('user_id',Auth::id())->get();
        }
        else{
            $count='';
        }
        return view('stripe',compact('count','prices'));
    }

    //for strip payment data insert orders table
    public function stripePost(Request $request)
    {
        Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
        Stripe\Charge::create ([

                "amount" => 100 * 100,

                "currency" => "usd",

                "source" => $request->stripeToken,

                "description" => "Test payment from itsolutionstuff.com."

        ]);
        $cartProducts = ProductCart::where('user_id',Auth::id())->get();
        $address =$request->address;
        $phone =$request->phone;
        foreach($cartProducts as $cartProduct)
        {
            $order = new Order();
            $order->user_id=Auth::id();
            $order->receiver_address= $address;
            $order->receiver_phone= $phone;
            $order->product_id=$cartProduct->product_id;
            $order->payment_status="Card Payment";
            $order->save();
        }
        $carts = ProductCart::where('user_id',Auth::id())->get();
        foreach($carts as $cart){
            $cartId = ProductCart::find($cart->id);
            $cartId->delete();
        }
        return redirect()->back()->with('success', 'Payment successful!');
    }

    //for contact message insert into contacs table
    public function contactMessage(Request $request){
        $contact = new Contact();
        $contact->user_name=$request->userName;
        $contact->email=$request->userEmail;
        $contact->phone=$request->userPhone;
        $contact->message=$request->message;
        $contact->save();
        return redirect()->back()->with('sendMessage', 'Message Sent successful!');
    }
}
