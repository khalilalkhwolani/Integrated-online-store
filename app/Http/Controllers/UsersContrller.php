<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UsersContrller extends Controller
{

       public function index(){
        $users=[
            ['id'=>'1','name'=>'shoiuuiurs','email'=>'johndoe@example.com','pass'=>'2131',],
            ['id'=>'1','name'=>'kahii','email'=>'johndoe@example.com','pass'=>'1232'],
            ['id'=>'1','name'=>'lins','email'=>'johndoe@example.com','pass'=>'2132'],
        ];
        return  view('admin.users.index',['user'=>$users]);

    }
    public function create()
    {
        return view("admin.users.create");

    }

     public function store()
    {
        return "i am stor users";

    }
       public function edit($id)
    {

        return view('admin.users.edit',['id'=> $id]);
    }
}
