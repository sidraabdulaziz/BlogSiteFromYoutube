<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\User;
use App\Models\Post;
// use App\Models\Category;
use App\Models\Comment;

class AdminController extends Controller
{
    // login view
    public function login(){
        return view('backend.login');
    }
    
    // submit login
    public function submit_login(Request $request){
        // dd($request->all());

        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        $userCheck = Admin::where([
            'username' => $request->username,
            'password' => $request->password
        ])->count();
        
        if($userCheck>0){
            $adminData = Admin::where([
                            'username' => $request->username,
                            'password' => $request->password
                         ])->first();
            session(['adminData' => $adminData]);
            return redirect('admin/dashboard');
        }else{
            return redirect('admin/login')->with('error', 'Invalid Username/Password!!');
        }
    }

    // dashboard
    public function dashboard(){
        $posts = Post::orderBy('id', 'desc')->get();
        return view('backend.dashboard', ['posts' => $posts]);
    }

    // Show All Comments
    public function comments(){
        $comments = Comment::orderBy('id','desc')->get();
        return view('backend.comment.index', ['comments'=>$comments]);
    }
    public function delete_comment($id){
        Comment::where('id', $id)->delete();
        return redirect('/admin/comment');
    }

    // Show All Users
    public function users(){
        $users = User::orderBy('id', 'desc')->get();
        return view('backend.user.index', ['users'=>$users]);
    }
    public function delete_user($id){
        User::where('id', $id)->delete();
        return redirect('/admin/user');
    }

    // logout
    function logout(){
        session()->forget(['adminData']);
        return redirect('admin/login');
    }
}
