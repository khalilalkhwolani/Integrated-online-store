<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ShopController extends Controller
{


private static function getData(){
    return [
         ['id'=>'1' ,'image'=> 'product-1.jpg', 'title' => 'Product 1', 'price' => 123.00],
         ['id'=>'2' ,'image' => 'product-1.jpg', 'title' => 'Product 1', 'price' => 123.00],
          ['id'=>'1' ,'image'=> 'product-1.jpg', 'title' => 'Product 1', 'price' => 123.00],
         ['id'=>'2' ,'image' => 'product-1.jpg', 'title' => 'Product 1', 'price' => 123.00],
         ['id'=>'1' ,'image'=> 'product-1.jpg', 'title' => 'Product 1', 'price' => 123.00],
         ['id'=>'2' ,'image' => 'product-1.jpg', 'title' => 'Product 1', 'price' => 123.00],
         ['id'=>'1' ,'image'=> 'product-1.jpg', 'title' => 'Product 1', 'price' => 123.00],
         ['id'=>'2' ,'image' => 'product-1.jpg', 'title' => 'Product 1', 'price' => 123.00],
    ];
}



   public function index()
    {
$products = [  ['id'=>'1' ,'image'=> 'product-1.jpg', 'title' => 'Product 1', 'price' => 123.00],
         ['id'=>'2' ,'image' => 'product-1.jpg', 'title' => 'Product 1', 'price' => 123.00],
          ['id'=>'1' ,'image'=> 'product-1.jpg', 'title' => 'Product 1', 'price' => 123.00],
         ['id'=>'2' ,'image' => 'product-1.jpg', 'title' => 'Product 1', 'price' => 123.00],
         ['id'=>'1' ,'image'=> 'product-1.jpg', 'title' => 'Product 1', 'price' => 123.00],
         ['id'=>'2' ,'image' => 'product-1.jpg', 'title' => 'Product 1', 'price' => 123.00],
         ['id'=>'1' ,'image'=> 'product-1.jpg', 'title' => 'Product 1', 'price' => 123.00],
         ['id'=>'2' ,'image' => 'product-1.jpg', 'title' => 'Product 1', 'price' => 123.00],
        ];
        // dd($products);
$pro='jhfjhhf';
        // $products = Product::all();
        return view('shops.index', ['products' => $products]);
// return view('shops.index', ['pro' =>$pro]);

    }






      public function shop() {
        // $product = Product::findOrFail($id);
        // return view('shops.detail', compact('product'));
        return view('shops.shop');
    }

    // // عرض تفاصيل منتج
    public function detail() {

              return view('shops.detail');
    }



     public function cart() {

              return view('shops.cart');
    }

  public function checkout() {

     return view('shops.checkout');
    }



}
