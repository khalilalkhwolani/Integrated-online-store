@extends('layouts.appAdmin')
@section('content')

        <div id="page-wrapper">
            <div id="page-inner">
                <div class="row">
                    <div class="col-md-12">
                        <h2><i class="fa fa-users"></i> Users</h2>
                    </div>
                </div>
                <hr />
                <div class="row">
                    <div class="col-md-8">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <i class="fa fa-plus-circle"></i> Add New User
                            </div>
                            <div class="panel-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <form role="form" enctype="multipart/form-data" method="POST">
                                            <div class="form-group">
                                                <input type="hidden" name="user_id" value="">
                                                <label>Name</label>
                                                <input type="text" placeholder="Please Enter your Name" class="form-control" name="name" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Email</label>
                                                <input type="email" placeholder="Please Enter your Email" class="form-control" name="email" required>
                                            </div>
                                            <div class="form-group">
                                                <label>User Image</label><br>
                                                <img src="../../../images/default.jpg" alt="User Image" style="border: none; width: 100px; border-radius: 50px; height: 100px; object-fit: fill;">
                                                <input type="file" class="form-control" name="image">
                                            </div>
                                            <div class="form-group">
                                                <label>Password</label>
                                                <input type="password" class="form-control" placeholder="Please Enter password" name="password" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Address</label>
                                                <input type="text" class="form-control" placeholder="Please Enter address" name="address" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Phone</label>
                                                <input type="tel" class="form-control" placeholder="Please Enter your phone" name="phone" required>
                                            </div>
                                            <div class="form-group">
                                                <label>User Type</label>
                                                <select class="form-control" name="role_id">
                                                    <option value="1">Admin</option>
                                                    <option value="2">User</option>
                                                </select>
                                            </div>
                                            <div style="float:right;">
                                                <button type="submit" class="btn btn-primary">Add User</button>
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
                                <i class="fa fa-users"></i> Users
                            </div>
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Image</th>
                                                <th>Email</th>
                                                <th>Password</th>
                                                <th>Address</th>
                                                <th>Phone</th>
                                                <th>Role</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($user as $item )

                                            <tr class="odd gradeX">
                                                <td>{{$item['id']}}</td>
                                                <td><img src="../img/default.jpg" alt="User Image" style="border: none; width: 100px; border-radius: 50px; height: 100px; object-fit: fill;"></td>
                                                <td>{{$item['email']}}</td>
                                                <td>{{$item['pass']}}</td>
                                                <td>123 Main St</td>
                                                <td>5551234567</td>
                                                <td>Admin</td>
                                                <td>
                                                    <a href="#" class='btn btn-success'>Edit</a>
                                                    <a href="#" class='btn btn-danger'>Delete</a>
                                                    <a href="#" class='btn btn-warning'>Active</a>
                                                </td>
                                            </tr>
                                            @endforeach
                                            <!-- More rows can be added here -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endsection

