<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::withTrashed()->with('user')->latest()->paginate(30);
        return view('admin.posts.index', compact('posts'));
    }

    // Reutiliza la misma Policy que el usuario dueño: el admin también pasa la regla
    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);
        $post->delete();
        return back()->with('status', 'Publicación eliminada por infracción.');
    }

    public function restore(int $id)
    {
        $post = Post::withTrashed()->findOrFail($id);
        $this->authorize('restore', $post);
        $post->restore();
        return back()->with('status', 'Publicación restaurada.');
    }
}