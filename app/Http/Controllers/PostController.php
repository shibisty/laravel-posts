<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
 
class PostController extends Controller
{
    public function index()
    {
        return Post::published()
            ->latest('published_at')
            ->paginate(10);
    }

    public function show(Post $post)
    {
        if ($post->isUnvisible())
        {
            abort(404);
        }

        return $post;
    }

    public function store(StorePostRequest $request)
    {
        $post = Post::create($request->validationData());

        return response()->json($post, 201);
    }

    public function update(UpdatePostRequest $request, Post $post)
    {
        $post->update($request->validationData());

        return $post;
    }

    public function destroy(Post $post)
    {
        $post->delete();

        return response()->noContent();
    }
}
