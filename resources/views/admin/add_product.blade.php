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

                                    <form role="form" action="{{route('admin.store')}}" method="POST" >
                                        @method('POST')
                                        @csrf
                                        <div class="form-group">
                                            <input type="hidden" name="user_id" value="">

                                            <label>Thai Name</label>
                                            <input type="text" placeholder="Please Enter your Name" class="form-control"
                                                name="name" >
                                        </div>



                                        <div class="form-group">
                                            <label>Product Image 1</label><br>
                                            <input type="file" class="form-control" name="image">
                                        </div>

                                        <div class="form-group">
                                            <label>price</label>
                                            <input type="text" class="form-control" placeholder="Please Enter Cost"
                                                name="price" >
                                        </div>


                                        <div class="form-group">
                                            <label>Product Category</label>
                                            <select class="form-control" name="category_id">
                                                <option value="1">Category 1</option>
                                                <option value="2">Category 2</option>
                                            </select>
                                        </div>
                                        <label for="decription" class="form-label">Decraption</label>
                                        <textarea class="form-control" id="description" name="description" cols="30" rows="10"></textarea>

                                        <div style="float:right;">
                                            <button type="submit" class="btn btn-primary">Add Product</button>
                                            <button type="reset" class="btn btn-danger">Cancel</button>
                                        </div>
                                    </form>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <hr />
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
            </div>
        @endsection
