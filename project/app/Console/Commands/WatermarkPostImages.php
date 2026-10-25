<?php

namespace App\Console\Commands;

use App\Models\Post;
use App\Services\PostImageWatermarkService;
use Illuminate\Console\Command;

class WatermarkPostImages extends Command
{
    protected $signature = 'news:watermark-post-images
                            {--rss-only : শুধু RSS/Prothom Alo পোস্ট}';

    protected $description = 'সকল পোস্টের ছবিতে সাইট লোগো watermark যোগ করে';

    public function handle(): int
    {
        $query = Post::query()
            ->whereNotNull('image_big')
            ->where('image_big', '!=', '');

        if ($this->option('rss-only')) {
            $query->whereNotNull('rss_link')->where('rss_link', '!=', '');
        }

        $posts = $query->get();

        if ($posts->isEmpty()) {
            $this->info('কোনো পোস্টে ছবি নেই।');

            return self::SUCCESS;
        }

        if (!PostImageWatermarkService::resolveLogoPath()) {
            $this->error('সাইট লোগো পাওয়া যায়নি। Admin → General Settings → Logo আপলোড করুন।');

            return self::FAILURE;
        }

        $updated = 0;

        foreach ($posts as $post) {
            $this->line("#{$post->id}: {$post->title}");

            $newFile = PostImageWatermarkService::processExistingFilename($post->image_big);

            if (!$newFile || $newFile === $post->image_big) {
                $this->warn('  → watermark করা যায়নি');
                continue;
            }

            $post->image_big = $newFile;
            $post->image_small = $newFile;
            $post->save();
            $updated++;
            $this->info("  → {$newFile}");
        }

        $this->info("মোট {$updated}টি পোস্টের ছবিতে লোগো যোগ হয়েছে।");

        return self::SUCCESS;
    }
}
