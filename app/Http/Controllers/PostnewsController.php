<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use app\Http\Models\Post;

class PostnewsController extends Controller
{
    public function index(){
    $posts = Post::all();
    return response ()-> json($posts);
    }
    //
}
