<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
Route::get('/', [UserController::class,'home'])->name('index');
//for perticular product details
Route::get('/productDetails/{id}', [UserController::class,'productDetails'])->name('productDetails');
//for view all product
Route::get('/allProduct', [UserController::class,'viewAllProduct'])->name('viewAllProduct');
//for insert message data into the contacts table
Route::post('/contactMessage',[UserController::class,'contactMessage'])->name('userMessage');


Route::get('/dashboard',[UserController::class,'index'] )->middleware(['auth', 'verified'])->name('dashboard');
//for add to cart and insert into products table
Route::get('/addToCart/{id}',[UserController::class,'addToCart'] )->middleware(['auth', 'verified'])->name('addToCart');
//for view list cart product
Route::get('/viewCart',[UserController::class,'cartProducts'] )->middleware(['auth', 'verified'])->name('cartProducts');
//for delete cart product
Route::get('/viewCart/{id}',[UserController::class,'deleteCartProduct'] )->middleware(['auth', 'verified'])->name('deleteCartProduct');
//for confirm order insert into orders table
Route::post('/confirmOrder',[UserController::class,'confirmOrder'] )->middleware(['auth', 'verified'])->name('confirmOrder');
//for view user list order page
Route::get('/myOrders',[UserController::class,'myOrders'] )->middleware(['auth', 'verified'])->name('myOrders');

Route::controller(UserController::class)->middleware(['auth', 'verified'])->group(function(){

    //for payment page open
    Route::get('stripe/{price}', 'stripe')->name('stripe');
    //for payment data insert into order table
    Route::post('stripe', 'stripePost')->name('stripe.post');

});

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::middleware('admin')->group(function () {
    //for add category page open
    Route::get('/addCategory', [AdminController::class, 'addCategory'])->name('admin.addCategory');
    //for insert category data into categories table
    Route::post('/addCategory', [AdminController::class, 'postAddCategory'])->name('admin.addCategory');
     //for view list category page
    Route::get('/viewCategory', [AdminController::class, 'viewCategory'])->name('admin.viewCategory');
    //for delete category
    Route::get('/deleteCategory/{id}', [AdminController::class, 'deleteCategory'])->name('admin.deleteCategory');
    //for view update category page
    Route::get('/updateCategory/{id}', [AdminController::class, 'updateCategory'])->name('admin.updateCategory');
    //for update category into categories table
    Route::post('/postUpdateCategory/{id}', [AdminController::class, 'postUpdateCategory'])->name('admin.postUpdateCategory');
    //for view add product page
    Route::get('/addProduct', [AdminController::class, 'addProduct'])->name('admin.addProduct');
    //for insert product data into products table
    Route::post('/addProduct',[AdminController::class,'postAddProduct'])->name('admin.postAddProduct');
    //for view list product page
    Route::get('/viewProduct', [AdminController::class, 'viewProduct'])->name('admin.viewProduct');
    //for delete product and aslo image delete folder
    Route::get('/deleteProduct/{id}', [AdminController::class, 'deleteProduct'])->name('admin.deleteProduct');
    //for view update product page
    Route::get('/updateProduct/{id}', [AdminController::class, 'updateProduct'])->name('admin.updateProduct');
    //for update product into products table
    Route::post('/updateProduct/{id}', [AdminController::class, 'postUpdateProduct'])->name('admin.postUpdateProduct');
    //for search product
    Route::post('/viewProduct',[AdminController::class,'searchProduct'])->name('admin.searchProduct');
    //for view order page
    Route::get('/viewOrder',[AdminController::class,'viewOrder'])->name('admin.viewOrder');
    //for change status of orders table
    Route::post('/viewOrder/{id}', [AdminController::class, 'changeStatus'])->name('admin.changeStatus');
    //for download pdf of order
    Route::get('/viewOrder/{id}', [AdminController::class, 'downloadPdf'])->name('admin.downloadPdf');

});

require __DIR__.'/auth.php';
