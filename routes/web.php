<?php

use App\Models\Post;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', ['title'=> 'Home Dot Page']);
});

Route::get('/posts', function(){
    // Eager loading example in route (using with) 
    /* using ['author', 'category'] is depend on relation in model post */
    // $posts = Post::with(['author', 'category'])->latest()->get();
    
    $posts = Post::latest()->filter(request(['search', 'category', 'author']))->paginate(9)->withQueryString();
    // filter() is query scope that written in Post Model (scopeFilter())

    // paginate() is use to show paginating 
    // withquerystring() is use to stick the query plus the pagination request 


    // request form search in posts view 
    // if(request('search'))
    // {
    //     $posts->where('title', 'like','%' . request('search') . '%');
    // }
    return view('posts', ['title'=> 'Blog Post', 'posts'=> $posts]);
});

Route::get('/posts/{post:slug}', function(Post $post){
    // using one of method of Route Model Binding called Implicit Binding, instead of using ID, return entire Object Model instead 
    // post:slug is using cause of customizing key 

    // dd($post);
    return view('post', ['title' => 'Single Post', 'post' => $post]);
});

Route::get('/about', function(){
    return view('about', ['title'=> 'About']);
});

Route::get('/contact', function(){
    return view('contact', ['title'=> 'Contact Us']);
});






/*this below route is not used anymore because we'll using post instead
// page post view by author  
Route::get('/authors/{user:username}', function(User $user){
    // Lazy Eager Loading example in route (using load()), this happen because user is child of post
    // using ['author', 'category'] is depend on relation in model post 
    $posts = $user->posts->load(['category', 'author']);
    
    return view('posts', ['title'=>  count($user->posts) .  ' Article by ' . $user->name, 'posts'=> $user->posts]);
});

// page post view by Category 
Route::get('/categories/{category:slug}', function(Category $category){
    // Lazy Eager Loading example in route (using load()), this happen because category is child of post
    // using ['author', 'category'] is depend on relation in model post 
    $posts = $category->posts->load(['category', 'author']);

    return view('posts', ['title'=>  count($category->posts) .  ' of ' . $category->name . ' category', 'posts'=> $category->posts] );
});
*/