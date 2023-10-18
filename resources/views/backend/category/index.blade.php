@extends('layout')
@section('meta_desc', $meta_desc)
@section('title', $title)
@section('content')
            <main>
                <div class="container-fluid px-4">
                    <!-- <h1 class="mt-4">Dashboard</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item active">Categories</li>
                    </ol> -->
                    <div class="card my-4">
                        <div class="card-header">
                            <div class="float-start">
                                <i class="fas fa-table me-1"></i>
                                Category List
                            </div>
                            <a href="{{url('admin/category/create')}}" class="btn btn-primary btn-sm float-end">Add Category</a>
                        </div>
                        <div class="card-body">
                            <table id="datatablesSimple">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Title</th>
                                        <th>Image</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                        <th>#</th>
                                        <th>Title</th>
                                        <th>Image</th>
                                        <th>Action</th>
                                    </tr>
                                </tfoot>
                                <tbody>
                                    @foreach($data as $cat)
                                    <tr>
                                        <td>{{$cat->id}}</td>
                                        <td>{{$cat->title}}</td>
                                        <td><img src="/images/{{$cat->image}}" width="50" height="50" class="rounded" alt=""></td>
                                        <td>
                                            <a href="{{url('admin/category/'.$cat->id.'/edit')}}" class="btn btn-info btn-sm">Update</a>
                                            <a onclick="return confirm('Are you sure you want to delete?')" href="{{url('admin/category/'.$cat->id.'/delete')}}" class="btn btn-danger btn-sm">Delete</a>
                                        </td>
                                    </tr>
                                    @endforeach
                                    
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
            @endsection