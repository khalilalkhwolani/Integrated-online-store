<?php
namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{



    public function index()
    {
        $products =  ['image' => 'product-1.jpg', 'title' => 'Product 1', 'price' => 123.00];
            // ['image' => 'product-2.jpg', 'title' => 'Product 2', 'price' => 234.00],
            // المزيد من المنتجات
        // ];
        // dd($products);

        return view('admin.index', ['products'=> $products]);
    }




    public function add_product()
    {
         $products=[
        ['id'=>'1','name'=>'shoiuuiurs','Description'=>'dderdescrption','price'=>'120'],
        ['id'=>'1','name'=>'kahii','Description'=>'dderdescrption','price'=>'120'],
        ['id'=>'1','name'=>'lins','Description'=>'uyiuy','price'=>'120'],
    ];
        return    view('admin.add_product',['product'=>$products]);
    }


    public function categories()
    {
        $category=[
            ['id'=>'1','name'=>'shoiuuiurs','number'=>'dderdescrption'],
            ['id'=>'1','name'=>'kahii','number'=>'dderdescrption'],
            ['id'=>'1','name'=>'lins','number'=>'uyiuy'],
        ];
        return  view('admin.categories',['categor'=>$category]);

    }


    public function users(){
        $users=[
            ['id'=>'1','name'=>'shoiuuiurs','email'=>'johndoe@example.com','pass'=>'2131',],
            ['id'=>'1','name'=>'kahii','email'=>'johndoe@example.com','pass'=>'1232'],
            ['id'=>'1','name'=>'lins','email'=>'johndoe@example.com','pass'=>'2132'],
        ];
        return  view('admin.users',['user'=>$users]);

    }







    // // تخزين المنتج
    public function store()
    {
        // $product = Product::create($request->all());
        // return redirect('/admin/products')->with('success', 'تمت الإضافة بنجاح');
  return ' in am stor ';
    }

}
