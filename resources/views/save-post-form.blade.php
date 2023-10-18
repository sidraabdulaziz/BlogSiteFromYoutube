@extends('frontlayout')
@section('title','Save Post')
@section('main')
<div class="row">
    <div class="col-md-9 mb-5">
        <h3>Add Post</h3>
        @if($errors)
        @foreach($errors->all() as $error)
        <p class="text-danger">{{$error}}</p>
        @endforeach
        @endif

        @if(Session::has('success'))
        <p class="text-success">{{session('success')}}</p>
        @endif

        <form method="post" action="{{url('save-post-form')}}" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="category" class="form-label">Category<span class="text-danger">*</span></label>
                <select name="category" class="form-control" id="category">
                    @foreach($cats as $cat)
                    <option value="{{$cat->id}}">{{$cat->title}}</option>
                    @endforeach
                </select>
                <!-- <input type="text" class="form-control" id="category" name="category"> -->
            </div>
            <div class="mb-3">
                <label for="title" class="form-label">Title<span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="title" name="title">
            </div>
            <div class="mb-3">
                <label for="thumbnail" class="form-label">Thumbnail</label>
                <input type="file" class="form-control" name="post_thumb" id="post_thumb" src="" alt="">
            </div>
            <div class="mb-3">
                <label for="post_image" class="form-label">Full Image</label>
                <input type="file" class="form-control" name="post_image" id="post_image" src="" alt="">
            </div>
            <div class="mb-3">
                <label for="detail" class="form-label">Detail<span class="text-danger">*</span></label>
                <textarea name="detail" class="form-control" id="detail" cols="30" rows="3"></textarea>
            </div>
            <div class="mb-3">
                <label for="tags" class="form-label">Tags</label>
                <textarea name="tags" class="form-control" id="tags" cols="30" rows="3"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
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
@endsection('main')