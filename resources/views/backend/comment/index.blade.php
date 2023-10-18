@extends('layout')
@section('meta_desc', 'All Comments')
@section('title', 'All Comments')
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
                                Comments
                            </div>
                        </div>
                        <div class="card-body">
                            <table id="datatablesSimple">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>User</th>
                                        <th>Comment</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                        <th>#</th>
                                        <th>User</th>
                                        <th>Comment</th>
                                        <th>Action</th>
                                    </tr>
                                </tfoot>
                                <tbody>
                                    @foreach($comments as $comment)
                                    <tr>
                                        <td>{{$comment->id}}</td>
                                        <td>@if(!empty($comment->user_id)) {{$comment->user->email}} @endif</td>
                                        <td>{{$comment->comment}}</td>
                                        <td>
                                            <a onclick="return confirm('Are you sure you want to delete?')" href="{{url('admin/comment/'.$comment->id.'/delete')}}" class="btn btn-danger btn-sm">Delete</a>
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