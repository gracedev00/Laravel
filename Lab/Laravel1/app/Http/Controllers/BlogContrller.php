<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogContrller extends Controller
{
    public function index():View{
        $posts = Post::paginate(25);
        return view("blog.index" );
    }
    public function show(String $slug, String $id): RedirectResponse
    {
        $post = Post::findOrFail($id);
        if($post-> slug == $slug){
            return to_route('blog.show', ['slug'=> $post->slug,'id' => $post->id]);
        }
    return $post ;
    }
}
