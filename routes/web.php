<?php

use App\Http\Controllers\ProfileController;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function(){
    return view('home', ['title' => 'Home page']);
});
Route::get('/about', function(){
    return view('about', ['title' => 'about']);
})->name('about');
Route::get('/blog', function(){
    $posts = Post::latest()->filter(request(['search', 'category', 'author']))->paginate(5)->withQueryString();
    // if(request('search')){
    //     $posts->where('title', 'like', '%' . request('search') . '%');
    // }
    return view('blog', ['title' => 'blog', 'posts'=>$posts]);
})->name('blog');
Route::get('blog/{post:slug}', function(Post $post){
    if(!$post) abort('404');
    return view('post', ['title' => 'Single Post', 'post'=>$post]);
});
Route::get('/authors/{user:username}', function(User $user){
    return view('blog', ['title' => count($user->posts) .  ' Article By ' . $user->name, 'posts'=>$user->posts]);
});
Route::get('/categories/{category:slug}', function(Category $category){
    return view('blog', ['title' => 'Category : ' . $category->name, 'posts'=>$category->posts]);
});
Route::get('/contact', function(){
    return view('contact', ['title'=>'contact']);
})->name('contact');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
