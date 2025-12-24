<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:1024',
        ]);

        // Handle image uploads
        $image = $request->file('image');
        if (isset($image)) {
            $image_name = time() . '_' . Str::uuid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/blog_images'), $image_name);
        }

        $item = Post::create([
            'title' => $request->title,
            'content' => $request->content,
            'image' => $image_name ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Created successfully!',
            'data' => $item,
        ], 201);
    }


    /**
     * Display the specified resource.
     */
    public function show(Request $request)
    {
        $id = $request->input('id');
        $item = Post::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $item,
        ], 201);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:1024',
        ]);

        $post = Post::findOrFail($id);

        // Handle image uploads
        $image = $request->file('image');
        if (isset($image)) {
            $image_name = time() . '_' . Str::uuid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/blog_images'), $image_name);
            $post->image = $image_name;
        }

        $post->title = $request->title;
        $post->content = $request->content;
        $post->save();

        return response()->json([
            'success' => true,
            'message' => 'Updated successfully!',
            'data' => $post,
        ], 200);
    }

    public function adminUpdate(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,published,rejected',
        ]);

        $post = Post::findOrFail($id);

        $post->status = $request->status;
        $post->save();

        return response()->json([
            'success' => true,
            'message' => 'Updated successfully!',
            'data' => $post,
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        $post->delete();

        return response()->json([
            'success' => true,
            'message' => 'Deleted successfully!',
        ], 200);
    }
}
