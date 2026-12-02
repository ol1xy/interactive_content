<?php

namespace App\Listeners;

use App\Events\CommentSubmitted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class NotifyModeratorOfNewComment
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(CommentSubmitted $event): void
    {
        Log::info('Новый комментарий', 
        [
            'comment_id' => $event->comment->id,
            'post_id' => $event->comment->post_id,
            'author_name' => $event->comment->author_name
        ]);
    }
}
