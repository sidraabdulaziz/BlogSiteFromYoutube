<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Comment;
use App\Models\Category;

class HomeController extends Controller
{
    // Home Page
    public function index(Request $request){

        if($request->has('q')){
            $q = $request->q;
            $posts = Post::where('title', 'like', '%'.$q .'%')->orderBy('id', 'desc')->paginate(5);
        }else{
            // $posts = Post::orderBy('id', 'desc')->simplePaginate(2); // desc -> descending order
            $posts = Post::orderBy('id', 'desc')->paginate(5);
        }
        return view('home', ['posts' => $posts]);
    }

    // Sigle Post Detail Page
    public function detail(Request $request, $slug, $postId){
        // Update Post Count
        Post::find($postId)->increment('views');
        $detail = Post::find($postId);
        return view('detail', ['detail' => $detail]);
    }

    // All Category
    public function all_category(){
        $categories = Category::orderBy('id', 'desc')->paginate(5);
        return view('categories', ['categories' => $categories]);
    }
    
    // All Posts According to Category
    public function category(Request $request, $cat_slug, $cat_id){
        $category = Category::find($cat_id);
        $posts = Post::where('cat_id', $cat_id)->orderBy('id', 'desc')->paginate(3);
        return view('category', ['posts'=>$posts, 'category'=>$category]);
    }

    // Save Comments
    public function save_comment(Request $request, $slug, $id){
        $request->validate([
            'comment' => 'required',
        ]);

        $data = new Comment;
        $data->user_id = $request->user()->id;
        $data->post_id = $id;
        $data->comment = $request->comment;
        $data->save();
        return redirect('detail/'. $slug . '/' . $id)->with('success', 'Comment has been submited');
    }

    // User Submit Posts
    public function save_post_form(Request $request){
        $cats = Category::all();
        return view('save-post-form', ['cats'=>$cats]);
    }

    // User Save Post data
    public function save_post_data(Request $request){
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
        $post->user_id = $request->user()->id;
        $post->cat_id = $request->category;
        $post->title = $request->title;
        $post->thumb = $ThumbImageName;
        $post->full_img = $FullImageName;
        $post->detail = $request->detail;
        $post->tags = $request->tags;
        $post->status = 1;
        $post->save();

        return redirect('save-post-form')->with('success', 'Post has been added');
    }

    // Manage Posts
    public function manage_posts(Request $request){
        $posts = Post::where('user_id', $request->user()->id)->orderBy('id', 'desc')->get();
        return view('manage-posts', ['posts'=>$posts]);
    }
}
