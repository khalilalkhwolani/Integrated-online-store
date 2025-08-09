
@extends('layouts.appAdmin')

@section('title', 'products')

@section('content')
    <div id="page-wrapper">
        <div id="page-inner">
            <div class="row">
                <div class="col-md-12">
                    <h2><i class="fa fa-bars"></i> Product</h2>
                       <div style="text-align: right;">
                            <a href="{{route('products.add_product') }}" class="btn btn-success ms-auto" style="display:inline_block;">Add product</a>

                        </div>

                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <i class="fa fa-bars"></i> Product
                        </div>
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Description </th>
                                            <th>Image</th>
                                            <th>Price</th>
                                            <th>Category</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($products as $item)
                                        <tr class="odd gradeX">

                                            <td>{{ $item['name'] }}</td>
                                            <td>{{ $item['description'] }}</td>
                                            <td><img src="../img/image1.jpg" alt="image1"
                                                    style="border: none; width: 100px; border-radius: 50px; height: 100px; object-fit: fill; transition: none;">
                                            </td>
                                            <td>{{ $item['price'] }}$</td>
                                            <td>{{ $item->category->name }}</td>
                                            <td>
                                                <a href="{{ route('products.edit',$item['id']) }}" class='btn btn-success'>Edit</a>
                                                <a href="#" class='btn btn-danger'>Delete</a>
                                                <a href="#" class='btn btn-warning'>Active</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>

                                </table>
                            </div>
                        </div>
                        <!-- More rows can be added here -->
                    </div>
                </div>
            </div>
        @endsection
