<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    //
    public function store(Request $request , $id){
        // id post
        // dd($request);
        $request->validate([
            'content'=>'required|string|max:255'
        ]);

        $post = Post::findOrFail($id);
        // $post->comments()    => Comment::create
        $post->comments()->create([
            'content'=> $request->content,
            'user_id' => 2,
            // 'post_id' =>$id
        ]);

        return back()->with('success',"تم اضافة تعليق بنجاح");

    }

    public function destroy ($id){

        $comment = Comment::findOrFail($id);
        $comment->delete();
        return back()->with('success',"تم حذف التعليق بنجاح");


    }
}
