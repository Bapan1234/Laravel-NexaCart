<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
class AdminController extends Controller
{
    //for add category page open
  public function addCategory(){
    return view('admin.addCategory');
  }

    //for insert category data into categories table
  public function postAddCategory(Request $request){
    $category = new Category();
    $category->category_name = $request->categoryName;
    $category->save();
    return redirect()->back()->with('category_message','Category added Successfully');
  }

    //for view category
  public function viewCategory(){
    $categories = Category::all();
    return view('admin.viewCategory',compact('categories'));
  }

    //for delete category
  public function deleteCategory($id){
    $category = Category::findOrFail($id);
    $category->delete();
    return redirect()->back()->with('deleteCategory_message','Deleted Sucessfully!');
  }

    //for view update category page
  public function updateCategory($id){
    $category = Category::findOrFail($id);
    return view('admin.updateCategory',compact('category'));
  }

    //for update category into categories table
  public function postUpdateCategory(Request $request,$id){
    $category = Category::findOrFail($id);
    $category->category_name=$request->categoryName;
    $category->save();
    return redirect()->back()->with('updateCategory_message','Updated Sucessfully!');
  }

    //for view add product page
  public function addProduct(){
    $categories = Category::all();
    return view('admin.addProduct',compact('categories'));
  }

  //for insert product data into products table
  public function postAddProduct(Request $request){
   $product =new Product();
   $product->product_category=$request->product_category;
   $product->product_title=$request->product_title;
   $product->product_description=$request->product_description;
   $product->product_quentity=$request->product_quentity;
   $product->product_price=$request->product_price;

   $image=$request->product_image;
   if($image){
    $imageName = time().'.'.$image->getClientOriginalExtension();
    $product->product_image=$imageName;
   }
   $product->save();

   if($image && $product->save()){
    $request->product_image->move('products',$imageName);
   }
    return redirect()->back()->with('product_message','Product Added Sucessfully!');
  }
  //for view list product
  public function viewProduct(){
    $products = Product::paginate(1);
    return view('admin.viewProduct',compact('products'));
  }

  //for delete product and aslo image delete folder
  public function deleteProduct($id){
    $product = Product::findOrFail($id);
    $imagePath = public_path('products/'.$product->product_image);
    if(file_exists($imagePath)){
        unlink($imagePath);
    }
    $product->delete();
    return redirect()->back()->with('deleteProduct_message','Deleted Sucessfully!');
  }

  //for view update product page
  public function updateProduct($id){
    $product= Product::findOrFail($id);
    $categories = Category::all();
    return view('admin.updateProduct',compact('product','categories'));
  }

  //for update product into products table
  public function postUpdateProduct(Request $request,$id){
    $product = Product::findOrFail($id);
    $product->product_category=$request->product_category;
    $product->product_title=$request->product_title;
    $product->product_description=$request->product_description;
    $product->product_quentity=$request->product_quentity;
    $product->product_price=$request->product_price;

    $image=$request->product_image;
    if($image){
    $imageName = time().'.'.$image->getClientOriginalExtension();
    $product->product_image=$imageName;
    }
    $product->save();

    if($image && $product->save()){
    $request->product_image->move('products',$imageName);
    }
    return redirect()->back()->with('productUpdate_message','Product Updated Sucessfully!');
  }

  //for search in the view product page
  public function searchProduct(Request $request){
    $products = Product::where('product_title','Like','%'.$request->search.'%')->orWhere('product_description','LIKE','%'.$request->search.'% ')->orWhere('product_price','LIKE','%'.$request->search.'%')->orWhere('product_quentity','LIKE','%'.$request->search.'%')->paginate(1);
    return view('admin.viewProduct',compact('products'));
  }

  //for view list order page
  public function viewOrder(){
    $orders = Order::paginate(2);
    return view('admin.viewOrder',compact('orders'));
  }

  //for update order status
  public function changeStatus(Request $request,$id){
    $order = Order::findOrFail($id);
    $order->status = $request->statusChange;
    $order->save();
    return redirect()->back()->with('update_order','Updated Sucessfully!');
  }

  //for download pdf
  public function downloadPdf($id){
    $data = Order::findOrFail($id);
    $pdf = Pdf::loadView('admin.invoice',compact('data'));
    return $pdf->download('invoice.pdf');
  }
}
