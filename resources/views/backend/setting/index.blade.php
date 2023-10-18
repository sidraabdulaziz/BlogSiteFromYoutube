@extends('layout')
@section('content')
            <main>
                <div class="container-fluid px-4">
                    <div class="card my-4">
                        <div class="card-header">
                        <div class="float-start">
                                <i class="fas fa-table me-1"></i>
                                Manage Settings
                            </div>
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

                                <form method="post" action="{{url('admin/setting')}}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="mb-3">
                                      <label for="comment_auto" class="form-label">Comment Auto Approve</label>
                                      <input @if($setting) value="{{$setting->comment_auto}}" @endif type="text" class="form-control" id="comment_auto" name="comment_auto">
                                    </div>
                                    <div class="mb-3">
                                      <label for="user_auto" class="form-label">User Auto Approve</label>
                                      <input @if($setting) value="{{$setting->user_auto}}" @endif type="text" class="form-control" id="user_auto" name="user_auto">
                                    </div>
                                    <div class="mb-3">
                                      <label for="recent_limit" class="form-label">Recent Post Limit</label>
                                      <input @if($setting) value="{{$setting->recent_limit}}" @endif type="text" class="form-control" id="recent_limit" name="recent_limit">
                                    </div>
                                    <div class="mb-3">
                                      <label for="popular_limit" class="form-label">Popular Post Limit</label>
                                      <input @if($setting) value="{{$setting->popular_limit}}" @endif type="text" class="form-control" id="popular_limit" name="popular_limit">
                                    </div>
                                    <div class="mb-3">
                                      <label for="recent_comment_limit" class="form-label">Recent Comments Limit</label>
                                      <input @if($setting) value="{{$setting->recent_comment_limit}}" @endif type="text" class="form-control" id="recent_comment_limit" name="recent_comment_limit">
                                    </div>
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                  </form>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </main>
@endsection  