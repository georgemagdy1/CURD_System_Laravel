<?php
namespace App\Http\Controllers;

use App\Models\Post;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;

class PostController extends Controller {

    // GET /posts — list all
    public function index() {
        $posts = Post::latest()->paginate(10);
        return view('posts.index', compact('posts'));
    }

    // GET /posts/create — show create form
    public function create() {
        return view('posts.create');
    }

    // POST /posts — save new record
    public function store(StorePostRequest $request) {
        Post::create($request->validated());
        return redirect()->route('posts.index')->with('success', 'Post created.');
    }

    // GET /posts/{post} — show single record
    public function show(Post $post) {
        return view('posts.show', compact('post'));
    }

    // GET /posts/{post}/edit — show edit form
    public function edit(Post $post) {
        return view('posts.edit', compact('post'));
    }

    // PUT /posts/{post} — update record
    public function update(UpdatePostRequest $request, Post $post) {
        $post->update($request->validated());
        return redirect()->route('posts.index')->with('success', 'Post updated.');
    }

    // DELETE /posts/{post} — delete record
    public function destroy(Post $post) {
        $post->delete();
        return redirect()->route('posts.index')->with('success', 'Post deleted.');
    }
}