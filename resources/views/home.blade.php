@extends('frontlayout')
@section('title', 'Home Page')
@section('main')
<div class="row">
    <div class="col-md-9">
        <div class="row">
            @if(count($posts)>0)
            @foreach($posts as $post)
            <div class="col-md-4 mb-4">
                <div class="card">
                    <!-- <img src="{{url('images/thumb')}}/{{$post->thumb}}" class="card-img-top" width="50" alt="{{$post->thumb}}"> -->
                    <a href="{{url('detail/'.Str::slug($post->title).'/'.$post->id)}}">
                        <img src="{{url('images/thumb/'.$post->thumb)}}" class="card-img-top" height="250"
                            alt="{{$post->thumb}}">
                    </a>
                    <div class="card-body">
                        <h5 class="card-title">
                            <a href="{{url('detail/'.Str::slug($post->title).'/'.$post->id)}}">{{$post->title}}</a>
                        </h5>
                    </div>
                </div>
            </div>
            @endforeach
            @else
            <p class="alert alert-danger">No Posts Founds</p>
            @endif
        </div>
        <!-- Pagination -->
        {{$posts->links()}}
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
                <a href="#" class="list-group-item">{{$post->title}} <span
                        class="badge bg-dark float-end">{{$post->views}}</span></a>
                @endforeach
                @endif
            </div>
        </div>
    </div>
</div>
@endsection