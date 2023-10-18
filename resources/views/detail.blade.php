@extends('frontlayout')
@section('title', $detail->title)
@section('main')
<div class="row">
    <div class="col-md-9">
        @if(Session::has('success'))
        <p class="text-success">{{session('success')}}</p>
        @endif
        <div class="card">
            <h5 class="card-header">
                {{$detail->title}}
                <span class="float-end">Total Views={{$detail->views}}</span>
            </h5>
            <img src="{{url('images/full/'.$detail->full_img)}}" height="500" class="card-image-top"
                alt="{{$detail->full_img}}">
            <div class="card-body">
                {{$detail->detail}}
            </div>
            <div class="card-footer">
                Category of Post is <a href="{{url('category/'.Str::slug($detail->category->title).'/'.$detail->category->id)}}">{{$detail->category->title}}</a>
            </div>
        </div>
        @auth
        <!-- Add Comment -->
        <div class="card my-5">
            <h5 class="card-header">Add Comment</h5>
            <div class="card-body">
                <form method="post" action="{{url('save-comment/'.Str::slug($detail->title).'/'.$detail->id)}}">
                    @csrf
                    <textarea name="comment" id="" cols="30" rows="3" class="form-control"></textarea>
                    <input type="submit" value="Submit" class="btn btn-dark mt-2">
                </form>
            </div>
        </div>
        @endauth
        <!-- Fetch Comments -->
        <div class="card my-4">
            <h5 class="card-header">Comments <span class="badge bg-dark">{{count($detail->comments)}}</span></h5>
            <div class="card-body">
                @if($detail->comments)
                @foreach($detail->comments as $comment)
                <figure>
                    <blockquote class="blockquote">
                        <p>{{$comment->comment}}</p>
                    </blockquote>
                    @if($comment->user_id == 0)
                    <figcaption class="blockquote-footer">Admin</figcaption>
                    @else
                    <figcaption class="blockquote-footer">{{$comment->user->name}}</figcaption>
                    @endif
                </figure>
                <hr>
                @endforeach
                @endif
            </div>
        </div>
    </div>
    <!-- Right Side Bar -->
    <div class="col-md-3">
        <!-- Search -->
        <div class="card mb-4">
            <h5 class="card-header">Search</h5>
            <div class="card-body">
                <form action="{{url('/')}}">
                    <div class="input-group">
                        <input type="text" name="q" class="form-control" />
                        <button class="btn btn-dark" type="submit" id="button-addon2">Search</button>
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
                <!-- <a href="#" class="list-group-item">Post 1</a>
                        <a href="#" class="list-group-item">Post 2</a> -->
            </div>
        </div>
        <!-- Popular Posts -->
        <div class="card mb-4">
            <h5 class="card-header">Popular Posts</h5>
            <div class="list-group list-group-flush">
                @if($popular_posts)
                @foreach($popular_posts as $post)
                <a href="#" class="list-group-item">{{$post->title}} <span class="badge bg-dark float-end">{{$post->views}}</span></a>
                @endforeach
                @endif
            </div>
        </div>
    </div>
</div>
@endsection