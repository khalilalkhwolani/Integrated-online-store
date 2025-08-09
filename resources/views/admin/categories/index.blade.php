

@extends('layouts.appAdmin')

@section('content')


        <!-- /. NAV SIDE  -->
        <div id="page-wrapper">
            <div id="page-inner">
                <div class="row">
                    <div class="col-md-12">
                        <h2><i class="fa fa-tasks"></i> Categories</h2>

                        <div style="text-align: right;">
                            <a href="{{ route('categories.create') }}" class="btn btn-success ms-auto" style="display:inline_block;">Create Categories</a>

                        </div>




                    </div>
                </div>
                <hr />
                {{--
                <div class="row">
                    <div class="col-md-8">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <i class="fa fa-plus-circle"></i> Add New Category
                            </div>
                            <div class="panel-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <form role="form" enctype="multipart/form-data" method="POST">
                                            <div class="form-group">
                                                <input type="hidden" name="C_id" value="">
                                                <label>Name</label>
                                                <input type="text" placeholder="Please Enter your Name" class="form-control" name="name" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Category Image</label><br>
                                                <img src="../../../images/default.jpg" alt="Category Image" style="border: none; width: 100px; border-radius: 50px; height: 100px; object-fit: fill;">
                                                <input type="file" class="form-control" name="image">
                                            </div>
                                            <div style="float:right;">
                                                <button type="submit" class="btn btn-primary">Add Category</button>
                                                <button type="reset" class="btn btn-danger">Cancel</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <hr /> --}}


                <div class="row">
                    <div class="col-md-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <i class="fa fa-tasks"></i> Categories
                            </div>
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                                        <thead>
                                            <tr>
                                                <th>Number</th>
                                                <th>Name</th>
                                                <th>Image</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($category as $item )
                                            <tr>
                                                <td>{{$item['id']}}</td>
                                                <td>{{$item['name']}}</td>
                                                <td><img src="../img/default.jpg" align="center" style="border: none; width: 100px; border-radius: 50px; height: 60px; object-fit: fill;"></td>
                                                <td>
                                                    <a href="{{ route('categories.edit',$item['id'])}}" class='btn btn-success'>Edit</a>
                                                    <a href="delete_category.html" class='btn btn-danger'>Delete</a>
                                                    <a href="activate_category.html" class='btn btn-warning'>Activate</a>
                                                </td>
                                            </tr>  @endforeach
                                            <!-- More rows can be added here -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /. ROW  -->
                </div>
                <!-- /. PAGE INNER  -->
            </div>
            <!-- /. PAGE WRAPPER  -->
        </div>
    </div>
    @endsection
