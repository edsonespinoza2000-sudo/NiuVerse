<?php

use App\Models\Post;
use App\Models\User;

it('permite al dueño eliminar su propia publicación', function () {
    $user = User::factory()->create();
    $post = Post::factory()->for($user)->create();

    $this->actingAs($user)
        ->delete(route('posts.destroy', $post))
        ->assertRedirect();

    expect($post->fresh()->trashed())->toBeTrue();
});

it('impide a otro usuario eliminar una publicación ajena', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $post = Post::factory()->for($owner)->create();

    $this->actingAs($other)
        ->delete(route('posts.destroy', $post))
        ->assertForbidden();
});

it('permite al admin eliminar cualquier publicación', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $post = Post::factory()->create();

    $this->actingAs($admin)
        ->delete(route('posts.destroy', $post))
        ->assertRedirect();

    expect($post->fresh()->trashed())->toBeTrue();
});

it('impide a un usuario baneado publicar', function () {
    $user = User::factory()->create(['is_banned' => true]);

    $this->actingAs($user)
        ->get(route('posts.create'))
        ->assertForbidden();
});