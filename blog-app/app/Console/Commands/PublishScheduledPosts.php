<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Models\Post;
use App\Events\PostPublished;

#[Signature('posts:publish-scheduled')]
#[Description('Publish scheduled blog posts whose time has arrived')]
class PublishScheduledPosts extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $posts = Post::readyToPublish()->get();    
        
        if ($posts->isEmpty()) {
            $this->info('Нет отложенных публикаций.');
            return self::SUCCESS;
        }

        foreach ($posts as $post) {
            $post->update(['status' => Post::STATUS_PUBLISHED]);
            PostPublished::dispatch($post, 'scheduler');
            $this->info("Опубликован пост #{$post->id}: {$post->title}");
        }

        return self::SUCCESS;
    }
}
