<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function createPost(Request $request)
    {
        $incomingFields = $request->validate([
            'title' => 'required|max:255',
            'body' => 'required',
        ]);

        $incomingFields['title'] = strip_tags($incomingFields['title']);
        $incomingFields['body'] = strip_tags($incomingFields['body']);
        $incomingFields['user_id'] = auth()->id();
        Post::create($incomingFields);
        return redirect('/')->with('success', 'Post created successfully!');
    }

    public function showEditPost(Post $post)
    {
        if ($post->user_id !== auth()->id()) {
            return redirect('/')->with('error', 'You do not have permission to edit this post.');
        }

        return view('edit-post', ['post' => $post]);
    }  
    
    public function updatePost(Request $request, Post $post)
    {
        if ($post->user_id !== auth()->id()) {
            return redirect('/')->with('error', 'You do not have permission to edit this post.');
        }

        $incomingFields = $request->validate([
            'title' => 'required|max:255',
            'body' => 'required',
        ]);

        $incomingFields['title'] = strip_tags($incomingFields['title']);
        $incomingFields['body'] = strip_tags($incomingFields['body']);

        $post->update($incomingFields);
        return redirect('/')->with('success', 'Post updated successfully!');
    }

    public function deletePost(Post $post)
    {
        if ($post->user_id !== auth()->id()) {
            return redirect('/')->with('error', 'You do not have permission to delete this post.');
        }

        $post->delete();
        return redirect('/')->with('success', 'Post deleted successfully!');
    }
}
