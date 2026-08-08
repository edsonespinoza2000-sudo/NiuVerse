<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCollectionRequest;
use App\Models\Collection;
use App\Models\Post;
use Illuminate\Http\Request;

class CollectionController extends Controller
{
    public function index(Request $request)
    {
        $collections = $request->user()->collections()->withCount('posts')->get();
        return view('collections.index', compact('collections'));
    }

    public function create()
    {
        return view('collections.create');
    }

    public function store(StoreCollectionRequest $request)
    {
        $collection = $request->user()->collections()->create($request->validated());
        return redirect()->route('collections.show', $collection);
    }

    public function show(Collection $collection)
    {
        $collection->load('posts.images');
        return view('collections.show', compact('collection'));
    }

    public function edit(Collection $collection)
    {
        $this->authorize('update', $collection);
        return view('collections.edit', compact('collection'));
    }

    public function update(StoreCollectionRequest $request, Collection $collection)
    {
        $this->authorize('update', $collection);
        $collection->update($request->validated());
        return back()->with('status', 'Colección actualizada.');
    }

    public function destroy(Collection $collection)
    {
        $this->authorize('delete', $collection);
        $collection->delete();
        return redirect()->route('collections.index');
    }

    public function addPost(Request $request, Collection $collection, Post $post)
    {
        $this->authorize('addPost', $collection);
        $collection->posts()->syncWithoutDetaching([$post->id]);
        return back()->with('status', 'Publicación añadida a la colección.');
    }

    public function removePost(Collection $collection, Post $post)
    {
        $this->authorize('addPost', $collection); // misma regla: solo el dueño gestiona
        $collection->posts()->detach($post->id);
        return back()->with('status', 'Publicación quitada de la colección.');
    }
}