<?php

namespace App\Observers;

use App\Models\PostImage;

class PostImageObserver
{
    /**
     * Handle the PostImage "created" event.
     */
    public function created(PostImage $postImage): void
    {
        //
    }

    /**
     * Handle the PostImage "updated" event.
     */
    public function updated(PostImage $postImage): void
    {
        //
    }

    /**
     * Handle the PostImage "deleted" event.
     */
    public function deleting(PostImage $postImage): void
    {
        app(\App\Support\CloudinaryUploader::class)->destroy($postImage->cloudinary_public_id);
    }

    /**
     * Handle the PostImage "restored" event.
     */
    public function restored(PostImage $postImage): void
    {
        //
    }

    /**
     * Handle the PostImage "force deleted" event.
     */
    public function forceDeleted(PostImage $postImage): void
    {
        //
    }
}
