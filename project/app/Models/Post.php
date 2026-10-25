<?php

namespace App\Models;

use App\Jobs\SendPostPendingNotification;
use App\Services\PostImageWatermarkService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected static function booted(): void
    {
        static::created(function (Post $post) {
            SendPostPendingNotification::dispatch($post->id)->afterResponse();
        });

        static::deleting(function (Post $post) {
            PostImageWatermarkService::deletePostImageFiles($post->image_big, $post->image_small);
        });
    }

    protected $fillable = [
        'language_id',
        'title',
        'slug',
        'short_description',
        'images_caption',
        'meta_tag',
        'show_right_column',
        'is_feature',
        'is_slider',
        'is_trending',
        'is_videoGallery',
        'tags',
        'description',
        'image_big',
        'rss_image',
        'image_small',
        'video',
        'audio',
        'category_id',
        'subcategories_id',
        'admin_id',
        'user_id',
        'status',
        'schedule_post',
        'schedule_post_date',
        'is_pending',
        'post_type',
        'slider_left',
        'slider_right',
        'rss_link',
        'embed_video'
    ];

    protected $table = 'posts';

    protected $casts = [
        'schedule_post_date' => 'datetime',
    ];

    // 🔹 Relationships
    public function category()
    {
        return $this->belongsTo('App\Models\Category', 'category_id')->withDefault(function ($data) {
            foreach ($data->getFillable() as $dt) {
                $data[$dt] = __('Deleted');
            }
        });
    }

    public function language()
    {
        return $this->belongsTo(Language::class)->withDefault();
    }

    public function admin()
    {
        return $this->belongsTo('App\Models\Admin')->withDefault();
    }

    public function user()
    {
        return $this->belongsTo('App\Models\User')->withDefault();
    }


    public function views()
    {
        return $this->hasMany('App\Models\View', 'post_id');
    }

    public function trafficStats()
    {
        return $this->hasMany(PostTrafficStat::class, 'post_id');
    }

    public function tquizs()
    {
        return $this->hasMany('App\Models\TriviaQuestion', 'post_id');
    }

    public function tresults()
    {
        return $this->hasMany('App\Models\TriviaResult', 'post_id');
    }

    public function pquizs()
    {
        return $this->hasMany('App\Models\PersonalityQuestion', 'post_id');
    }

    public function presults()
    {
        return $this->hasMany('App\Models\PersonalityResult', 'post_id');
    }

    public function sorts()
    {
        return $this->hasMany('App\Models\ShortList', 'post_id');
    }

    // 🔹 Helper — প্রকাশের তারিখ (admin + frontend একই ফরম্যাট)
    public function createdAt(): string
    {
        return bn_date($this->created_at);
    }
}
