<?php

namespace App\Notifications;

use App\Models\Generalsettings;
use App\Models\Post;
use App\Services\WebPushSettings;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use NotificationChannels\WebPush\WebPushChannel;
use NotificationChannels\WebPush\WebPushMessage;

class NewPostPublishedNotification extends Notification
{
    use Queueable;

    public function __construct(public Post $post)
    {
    }

    public function via(object $notifiable): array
    {
        return [WebPushChannel::class];
    }

    public function toWebPush(object $notifiable, Notification $notification): WebPushMessage
    {
        WebPushSettings::apply();

        $this->post->loadMissing(['category']);

        $gs = Generalsettings::find(1);
        $siteTitle = $gs && $gs->title ? $gs->title : config('app.name', 'News Portal');
        $plainTitle = trim(strip_tags(html_entity_decode($this->post->title, ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        $url = self::notificationUrl($this->post);
        $titlePrefix = config('webpush.notification_title', 'নতুন নিউজ');
        $siteIcon = self::notificationIcon($gs);
        $newsImage = self::notificationImage($this->post);
        $displayIcon = $newsImage ?: $siteIcon;

        $message = (new WebPushMessage)
            ->title($titlePrefix.': '.$siteTitle)
            ->body($plainTitle)
            ->icon($displayIcon)
            ->badge($siteIcon)
            ->tag('news-post-'.$this->post->id)
            ->renotify(true)
            ->action('নিউজ পড়ুন', 'open_post')
            ->data([
                'url' => $url,
                'post_id' => $this->post->id,
                'image' => $newsImage,
            ])
            ->options(['TTL' => 86400]);

        if ($newsImage) {
            $message->image($newsImage);
        }

        return $message;
    }

    protected static function notificationIcon(?Generalsettings $gs): string
    {
        $file = ($gs && $gs->favicon) ? $gs->favicon : 'noimage.png';

        return WebPushSettings::siteBaseUrl().'/assets/images/'.$file;
    }

    protected static function notificationImage(Post $post): ?string
    {
        $base = WebPushSettings::siteBaseUrl();

        if (! empty($post->image_big)) {
            return $base.'/assets/images/post/'.$post->image_big;
        }

        if (! empty($post->image_small)) {
            return $base.'/assets/images/post/'.$post->image_small;
        }

        if (! empty($post->rss_image)) {
            $url = trim((string) $post->rss_image);

            if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://')) {
                return $url;
            }
        }

        return null;
    }

    protected static function notificationUrl(Post $post): string
    {
        $path = route('frontend.post.details', $post->id, false);

        return WebPushSettings::siteBaseUrl().$path;
    }
}
