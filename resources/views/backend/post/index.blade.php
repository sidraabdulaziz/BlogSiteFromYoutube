@extends('layout')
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
                                Post List
                            </div>
                            <a href="{{url('admin/post/create')}}" class="btn btn-primary btn-sm float-end">Add Post</a>
                        </div>
                        <div class="card-body">
                            <table id="datatablesSimple">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Category</th>
                                        <th>Title</th>
                                        <th>Thumb Image</th>
                                        <th>Full Image</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                        <th>#</th>
                                        <th>Category</th>
                                        <th>Title</th>
                                        <th>Thumb Image</th>
                                        <th>Full Image</th>
                                        <th>Action</th>
                                    </tr>
                                </tfoot>
                                <tbody>
                                    @foreach($data as $post)
                                    <tr>
                                        <td>{{$post->id}}</td>
                                        <th>{{$post->category->title}}</th>
                                        <td>{{$post->title}}</td>
                                        <td><img src="/images/thumb/{{$post->thumb}}" width="50" height="50" class="rounded" alt=""></td>
                                        <td><img src="/images/full/{{$post->full_img}}" width="50" height="50" class="rounded" alt=""></td>
                                        <td>
                                            <a href="{{url('admin/post/'.$post->id.'/edit')}}" class="btn btn-info btn-sm">Update</a>
                                            <a onclick="return confirm('Are you sure you want to delete?')" href="{{url('admin/post/'.$post->id.'/delete')}}" class="btn btn-danger btn-sm">Delete</a>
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