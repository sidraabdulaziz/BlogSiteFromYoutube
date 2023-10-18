@extends('frontlayout')
@section('title','Manage Posts')
@section('main')

<link href="/css/styles.css" rel="stylesheet" />

<div class="row">
    <div class="col-md-9 mb-5">

        <h3 class="mb-4">Manage Posts</h3>

        <table id="datatablesSimple" class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Category</th>
                    <th>Title</th>
                    <th>Thumb Image</th>
                    <th>Full Image</th>
                    <!-- <th>Action</th> -->
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>#</th>
                    <th>Category</th>
                    <th>Title</th>
                    <th>Thumb Image</th>
                    <th>Full Image</th>
                    <!-- <th>Action</th> -->
                </tr>
            </tfoot>
            <tbody>
                @foreach($posts as $post)
                <tr>
                    <td>{{$post->id}}</td>
                    <th>{{$post->category->title}}</th>
                    <td>{{$post->title}}</td>
                    <td><img src="/images/thumb/{{$post->thumb}}" width="50" height="50" class="rounded" alt=""></td>
                    <td><img src="/images/full/{{$post->full_img}}" width="50" height="50" class="rounded" alt=""></td>
                </tr>
                @endforeach

            </tbody>
        </table>
    </div>
    <!-- Right SIdebar -->
    <div class="col-md-3">
        <!-- Search -->
        <div class="card mb-4">
            <h5 class="card-header">Search</h5>
            <div class="card-body">
                <form action="{{url('/')}}">
                    <div class="input-group">
                        <input type="text" name="q" class="form-control" />
                        <div class="input-group-append">
                            <button class="btn btn-dark" type="button" id="button-addon2">Search</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!-- Recent Posts -->
        <div class="card mb-4">
            <h5 class="card-header">Recent Posts</h5>
            <div class="list-group list-group-flush">
                @if($recent_posts)
                @foreach($recent_posts as $post)
                <a href="#" class="list-group-item">{{$post->title}}</a>
                @endforeach
                @endif
            </div>
        </div>
        <!-- Popular Posts -->
        <div class="card mb-4">
            <h5 class="card-header">Popular Posts</h5>
            <div class="list-group list-group-flush">
                @if($popular_posts)
                @foreach($popular_posts as $post)
                <a href="#" class="list-group-item">{{$post->title}} <span
                        class="badge bg-dark float-end">{{$post->views}}</span></a>
                @endforeach
                @endif
            </div>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
<script src="/js/datatables-simple-demo.js"></script>
@endsection('main')