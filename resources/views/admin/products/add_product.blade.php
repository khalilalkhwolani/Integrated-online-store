@extends('layouts.appAdmin')

@section('title', 'products')

@section('content')
    <div id="page-wrapper">
        <div id="page-inner">
            <div class="row">
                <div class="col-md-12">
                    <h2><i class="fa fa-bars"></i> Product</h2>

                </div>
            </div>
            <hr />
            <div class="row">
                <div class="col-md-8">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <i class="fa fa-plus-circle"></i> Add New product
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-md-12">

<form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <!-- الاسم -->
    <div class="form-group">
        <label>Product Name</label>
        <input type="text" class="form-control" name="name" required>
    </div>

    <!-- الصورة -->
    <div class="form-group">
        <label>Product Image</label>
        <input type="file" class="form-control" name="image">
    </div>

    <!-- السعر -->
    <div class="form-group">
        <label>Price</label>
        <input type="text" class="form-control" name="price" required>
    </div>

    <!-- التصنيف -->
    <div class="form-group">
        <label>Category</label>
        <select name="category_id" class="form-control" required>
            @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
    </div>

    <!-- الوصف -->
    <div class="form-group">
        <label>Description</label>
        <textarea class="form-control" name="description" rows="4"></textarea>
    </div>
    @if ($errors->any())
            <div class="alert alert-danger">
                    <ul>
                            @foreach ( $errors->all() as $error )
                            <li>{{$error}}</li>
                    </ul>

                @endforeach

            </div>
            @endif

    <button type="submit" class="btn btn-primary">Add Product</button>
</form>


                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <hr />
            {{-- <div class="row">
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
                                    @foreach ($product as $item)
                                        <tbody>


                                            <tr class="odd gradeX">
                                                <td>fgjhgfj</td>
                                                <td>kgjhgk</td>
                                                <td><img src="../img/image1.jpg" alt="image1"
                                                        style="border: none; width: 100px; border-radius: 50px; height: 100px; object-fit: fill; transition: none;">
                                                </td>
                                                <td>674$</td>
                                                <td>Category 1</td>
                                                <td>
                                                    <a href="#" class='btn btn-success'>Edit</a>
                                                    <a href="#" class='btn btn-danger'>Delete</a>
                                                    <a href="#" class='btn btn-warning'>Active</a>
                                                </td>
                                            </tr>
                                            <!-- More rows can be added here -->
                                        </tbody>
                                        <tr class="odd gradeX">
                                            <td>{{ $item['name'] }}</td>
                                            <td>{{ $item['Description'] }}</td>
                                            <td><img src="../img/image1.jpg" alt="image1"
                                                    style="border: none; width: 100px; border-radius: 50px; height: 100px; object-fit: fill; transition: none;">
                                            </td>
                                            <td>{{ $item['price'] }}$</td>
                                            <td>Category 1</td>
                                            <td>
                                                <a href="#" class='btn btn-success'>Edit</a>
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
            </div> --}}
        @endsection
