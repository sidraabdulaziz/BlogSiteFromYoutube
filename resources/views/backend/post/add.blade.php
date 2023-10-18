@extends('layout')
@section('content')
            <main>
                <div class="container-fluid px-4">
                    <div class="card my-4">
                        <div class="card-header">
                        <div class="float-start">
                                <i class="fas fa-table me-1"></i>
                                Add New Post
                            </div>
                            <a href="{{url('admin/post')}}" class="btn btn-primary btn-sm float-end">All Post</a>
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

                                <form method="post" action="{{url('admin/post')}}" enctype="multipart/form-data">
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
                        </div>
                    </div>
                </div>
            </main>
@endsection  