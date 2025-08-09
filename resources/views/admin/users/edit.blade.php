
@extends('layouts.appAdmin')
@section('content')
                <div class="row">
                    <div class="col-md-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <i class="fa fa-users"></i> users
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

