<?php

namespace App\Observers;

use App\Models\{Post,HomeFeed};

class PostObserver
{
    /**
     * Handle the Post "created" event.
     */
    public function created(Post $post): void
    {
        $author     = $post->author;
        $agency_id  = $post->author_id;
        if($author->user_type==3){
            $agency_id  = $author->agency_id;
        }
        if($post->status==1){
            HomeFeed::create([
                'post_id'=>$post->id,
                'type'=>2,
                'agency_id'=>$agency_id,
            ]);
        }
    }

    /**
     * Handle the Post "updated" event.
     */
    public function updated(Post $post): void
    {
        //
    }

    /**
     * Handle the Post "deleted" event.
     */
    public function deleted(Post $post): void
    {
        //
    }

    /**
     * Handle the Post "restored" event.
     */
    public function restored(Post $post): void
    {
        //
    }

    /**
     * Handle the Post "force deleted" event.
     */
    public function forceDeleted(Post $post): void
    {
        //
    }
}
