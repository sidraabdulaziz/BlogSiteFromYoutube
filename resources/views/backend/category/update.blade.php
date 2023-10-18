@extends('layout')
@section('content')
<main>
    <div class="container-fluid px-4">
        <div class="card my-4">
            <div class="card-header">
                <div class="float-start">
                    <i class="fas fa-table me-1"></i>
                    Add New Category
                </div>
                <a href="{{url('admin/category')}}" class="btn btn-primary btn-sm float-end">All Data</a>
            </div>
            <div class="card-body">
                <div class="container">
                    <!-- Stack the columns on mobile by making one full-width and the other half-width -->

                    @if($errors)
                    @foreach($errors->all() as $error)
                    <p class="text-danger">{{$error}}</p>
                    @endforeach
                    @endif

                    @if(Session::has('success'))
                    <p class="text-success">{{session('success')}}</p>
                    @endif

                    <form method="post" action="{{url('admin/category/'.$data->id)}}" enctype="multipart/form-data">
                        @csrf
                        @method('put')
                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" value="{{$data->title}}" class="form-control" id="title" name="title"
                                aria-describedby="emailHelp">
                        </div>
                        <div class="mb-3">
                            <label for="detail" class="form-label">Detail</label>
                            <textarea name="detail" class="form-control" id="detail" cols="30"
                                rows="3">{{$data->detail}}</textarea>
                        </div>
                        <div class="mb-3">
                            <label for="image" class="form-label">Image</label>
                            <p class="my-2">
                                <img src="/images/{{$data->image}}" width="120" alt="">
                            </p>
                            <input type="hidden" value="{{$data->image}}" name="cat_image">
                            <input type="file" class="form-control" name="cat_image" id="cat_image" src="" alt="">

                        </div>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</main>
@endsection