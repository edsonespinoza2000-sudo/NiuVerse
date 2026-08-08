<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class ReactionController extends Controller
{
    public function toggle(Request $request, Post $post)
    {
        $data = $request->validate([
            'type' => ['required', 'in:like,love,wow,fire'],
        ]);

        $existing = $post->reactions()->where('user_id', $request->user()->id)->first();

        if ($existing && $existing->type === $data['type']) {
            $existing->delete(); // repetir la misma reacción la quita (toggle)
            return response()->json(['status' => 'removed']);
        }

        $post->reactions()->updateOrCreate(
            ['user_id' => $request->user()->id],
            ['type' => $data['type']]
        );

        return response()->json(['status' => 'reacted', 'type' => $data['type']]);
    }
}