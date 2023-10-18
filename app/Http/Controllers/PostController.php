<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Post;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Post::orderBy('id', 'desc')->get();
        return view('backend.post.index', [
            'data' => $data,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cats = Category::all();
        return view('backend.post.add', ['cats' => $cats]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'category' => 'required',
            'detail' => 'required',
        ]);

        // Post Thumbnail
        if($request->hasFile('post_thumb')){
            $imageThumb = $request->file('post_thumb');
            $ThumbImageName = time().'.'.$imageThumb->getClientOriginalExtension();
            $destinationThumb = public_path('/images/thumb');
            $imageThumb->move($destinationThumb, $ThumbImageName);
        }else{
            $ThumbImageName = 'na';
        }

        // Post Full Image
        if($request->hasFile('post_image')){
            $imageFull = $request->file('post_image');
            $FullImageName = time().'.'.$imageFull->getClientOriginalExtension();
            $destinationFull = public_path('/images/full');
            $imageFull->move($destinationFull, $FullImageName);
        }else{
            $FullImageName = 'na';
        }

        $post = new Post;
        $post->user_id = 0;
        $post->cat_id = $request->category;
        $post->title = $request->title;
        $post->thumb = $ThumbImageName;
        $post->full_img = $FullImageName;
        $post->detail = $request->detail;
        $post->tags = $request->tags;
        $post->save();

        return redirect('admin/post/create')->with('success', 'Data has been added');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $cats = Category::all();
        $data = Post::find($id);
        return view('backend.post.update', ['cats' => $cats, 'data' => $data]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required',
            'category' => 'required',
            'detail' => 'required',
        ]);

        // Post Thumbnail
        if($request->hasFile('post_thumb')){
            $imageThumb = $request->file('post_thumb');
            $ThumbImageName = time().'.'.$imageThumb->getClientOriginalExtension();
            $destinationThumb = public_path('/images/thumb');
            $imageThumb->move($destinationThumb, $ThumbImageName);
        }else{
            $ThumbImageName = $request->post_thumb;
        }

        // Post Full Image
        if($request->hasFile('post_image')){
            $imageFull = $request->file('post_image');
            $FullImageName = time().'.'.$imageFull->getClientOriginalExtension();
            $destinationFull = public_path('/images/full');
            $imageFull->move($destinationFull, $FullImageName);
        }else{
            $FullImageName = $request->post_image;
        }

        $post = Post::find($id);
        $post->cat_id = $request->category;
        $post->title = $request->title;
        $post->thumb = $ThumbImageName;
        $post->full_img = $FullImageName;
        $post->detail = $request->detail;
        $post->tags = $request->tags;
        $post->save();

        return redirect('admin/post/'.$id.'/edit')->with('success', 'Data has been updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Post::where('id',$id)->delete();
        return redirect('admin/post');
    }
}
