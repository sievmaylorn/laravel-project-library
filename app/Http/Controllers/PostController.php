<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // Apply Sanctum middleware
    public function __construct()
    {
        $this->middleware('auth:sanctum')->except(['index', 'show']);
    }

    // Get all posts
    public function index()
    {
        return response()->json(Post::all(), 200);
    }

    // Create new post
    public function store(Request $request)
{
    $fields = $request->validate([
        'title' => 'required|string|max:255',
        'body' => 'required|string',
    ]);

    $post = $request->user()->posts()->create($fields);

    return response()->json([
        'success' => true,
        'message' => 'Post created successfully',
        'post' => $post
    ], 201);
}

    // Show single post
    public function show(Post $post)
    {
        return response()->json($post, 200);
    }

    // Update post
    public function update(Request $request, Post $post)
    {
        // Check ownership
        if ($request->user()->id !== $post->user_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $fields = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        $post->update($fields);

        return response()->json([
            'success' => true,
            'message' => 'Post updated successfully',
            'post' => $post
        ], 200);
    }

    // Delete post
    public function destroy(Request $request, Post $post)
    {
        if ($request->user()->id !== $post->user_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $post->delete();

        return response()->json([
            'success' => true,
            'message' => 'Post deleted successfully'
        ], 200);
    }
}
