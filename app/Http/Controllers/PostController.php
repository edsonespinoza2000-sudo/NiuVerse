<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with(['user', 'images', 'category'])
            ->withCount(['reactions', 'comments'])
            ->latest()
            ->paginate(20);

        return view('posts.index', compact('posts'));
    }

    public function show(Post $post)
    {
        $post->load(['user', 'images', 'tags', 'category', 'comments.user', 'comments.replies.user']);

        return view('posts.show', compact('post'));
    }

    public function create()
    {
        $this->authorize('create', Post::class); // usa Gate genérico de "usuario autenticado"
        return view('posts.create');
    }

    public function store(StorePostRequest $request)
    {
        $post = $request->user()->posts()->create([
            'title' => $request->validated('title'),
            'slug' => Str::slug($request->validated('title')) . '-' . Str::random(6),
            'description' => $request->validated('description'),
            'category_id' => $request->validated('category_id'),
        ]);

        foreach ($request->file('images', []) as $index => $image) {
            $uploaded = cloudinary()->upload($image->getRealPath(), ['folder' => 'niuverse/posts']);
            $post->images()->create([
                'image_url' => $uploaded->getSecurePath(),
                'cloudinary_public_id' => $uploaded->getPublicId(),
                'order' => $index,
            ]);
        }

        $post->tags()->sync($request->validated('tags', []));

        return redirect()->route('posts.show', $post)->with('status', 'Publicación creada.');
    }

    public function edit(Post $post)
    {
        $this->authorize('update', $post);
        return view('posts.edit', compact('post'));
    }

    public function update(UpdatePostRequest $request, Post $post)
    {
        $post->update($request->only(['title', 'description', 'category_id']));
        $post->tags()->sync($request->validated('tags', []));

        return redirect()->route('posts.show', $post)->with('status', 'Publicación actualizada.');
    }

    // Eliminación propia O por administrador (autorizado vía Policy)
    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);

        // Al usar soft delete, las imágenes en Cloudinary NO se borran aquí:
        // solo se limpian en un job/observer cuando se hace forceDelete().
        $post->delete();

        return back()->with('status', 'Publicación eliminada.');
    }
}