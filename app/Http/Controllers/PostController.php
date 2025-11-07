<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // ensures only logged-in users can access
    }

    public function index()
    {
        $userId = Auth::id();

        // Raw SQL: SELECT * FROM `posts` WHERE `user_id`=? ORDER BY `created_at` DESC;
$posts = Post::latest()->paginate(10);

        // Update post count in session
        session(['my_posts_count' => $posts->total()]);

        return view('posts.index', compact('posts'));
    }


    /**
     * Show the create post form.
     */
    public function create()
    {
        return view('posts.create');
    }

    /**
     * Store a newly created post in the database.
     */
    public function store(Request $request)
    {
        $userId = Auth::id();

        $request->validate([
            'title' => 'required|max:255',
            'body' => 'required|min:10',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Handle file upload if provided
        $path = $request->hasFile('image')
            ? $request->file('image')->store('posts', 'public')
            : null;

        // Create post entry
        Post::create([
            'user_id' => $userId,
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . Str::random(5),
            'body' => $request->body,
            'image_path' => $path,
        ]);
        // Raw SQL: INSERT INTO `posts` (`user_id`, `title`, `slug`, `body`, `image_path`, `created_at`, `updated_at`) VALUES (?, ?, ?, ?, ?, ?, ?);

        // Update session post count
        session(['my_posts_count' => Post::where('user_id', $userId)->count()]);
        // Raw SQL: SELECT COUNT(*) AS aggregate FROM `posts` WHERE `user_id` = ?;

        return redirect()->route('posts.index')->with('success', 'Post created successfully!');
    }

    /**
     * Show edit form for a post.
     */
    public function edit(Post $post)
    {
        // Authorization check (only the owner can edit)
        if ($post->user_id !== Auth::id()) {
            abort(403, 'You are not authorized to edit this post.');
        }

        return view('posts.edit', compact('post'));
    }

    /**
     * Update a specific post.
     */
    public function update(Request $request, Post $post)
    {
        // Authorization check
        if ($post->user_id !== Auth::id()) {
            abort(403, 'You are not authorized to update this post.');
        }

        $request->validate([
            'title' => 'required|max:255',
            'body' => 'required|min:10',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Handle image replacement
        if ($request->hasFile('image')) {
            if ($post->image_path && Storage::disk('public')->exists($post->image_path)) {
                Storage::disk('public')->delete($post->image_path);
            }
            $post->image_path = $request->file('image')->store('posts', 'public');
        }

        // Update post
        $post->update([
            'title' => $request->title,
            'body' => $request->body,
        ]);
        // Raw SQL: UPDATE `posts` SET `title`=?, `body`=?, `updated_at`=? WHERE `id`=?;

        // Update post count in session
        session(['my_posts_count' => Post::where('user_id', Auth::id())->count()]);
        // Raw SQL: SELECT COUNT(*) AS aggregate FROM `posts` WHERE `user_id` = ?;

        return redirect()->route('posts.index')->with('success', 'Post updated successfully!');
    }

    /**
     * Delete a post from the database.
     */
    public function destroy(Post $post)
    {
        // Authorization check
        if ($post->user_id !== Auth::id()) {
            abort(403, 'You are not authorized to delete this post.');
        }

        // Delete image if exists
        if ($post->image_path && Storage::disk('public')->exists($post->image_path)) {
            Storage::disk('public')->delete($post->image_path);
        }

        // Raw SQL: DELETE FROM `posts` WHERE `id` = ?;
        $post->delete();

        // Update post count in session
        session(['my_posts_count' => Post::where('user_id', Auth::id())->count()]);
        // Raw SQL: SELECT COUNT(*) AS aggregate FROM `posts` WHERE `user_id` = ?;

        return redirect()->route('posts.index')->with('success', 'Post deleted successfully!');
    }
}
