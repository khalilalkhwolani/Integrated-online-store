<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    //
     public function index()
    {
        $category=[
            ['id'=>'1','name'=>'shoiuuiurs','number'=>'dderdescrption'],
            ['id'=>'2','name'=>'kahii','number'=>'dderdescrption'],
            ['id'=>'3','name'=>'lins','number'=>'uyiuy'],
        ];

        return  view('admin.categories.index',['category'=>$category]);


    }
    public function create()
    {
        $category=[];
        return view('admin.categories.create');
    }

     public function store()
    {

        return ' i am store ';
    }

    public function edit($id)
    {

        return view('admin.categories.edit',['id'=> $id]);
    }
}

