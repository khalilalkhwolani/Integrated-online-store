@extends('layouts.appAdmin')

@section('content')


        <!-- /. NAV SIDE  -->
        <div id="page-wrapper">
            <div id="page-inner">
                <div class="row">
                    <div class="col-md-12">
                        <h2><i class="fa fa-tasks"></i> Categories</h2>
                    </div>
                </div>
                <hr />
                <div class="row">
                    <div class="col-md-8">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <i class="fa fa-plus-circle"></i> edit Category
                            </div>
                            <div class="panel-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <form role="form" action={{route('categories.store') }}  enctype="multipart/form-data" method="POST">
                                            @csrf
                                            <div class="form-group">
                                                <input type="hidden" name="C_id" value="">
                                                <label>Name</label>
                                                <input type="text" placeholder="Please Enter your Name"value=" " class="form-control" name="" >
                                            </div>
                                            <div class="form-group">
                                                <label>Category Image</label><br>
                                                <img src="../../../images/default.jpg" alt="Category Image"
                                                style="border: none; width: 100px; border-radius: 50px; height: 100px; object-fit: fill;">
                                                <input type="file" class="form-control" name="image">
                                            </div>
                                            <div style="float:right;">
                                                <button type="submit" class="btn btn-primary">Edit Category</button>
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
                @endsection
