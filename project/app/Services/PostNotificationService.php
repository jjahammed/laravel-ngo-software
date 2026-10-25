<?php

namespace App\Services;

use App\Classes\GeniusMailer;
use App\Models\Admin;
use App\Models\Generalsettings;
use App\Models\Post;
use Illuminate\Support\Facades\Log;

class PostNotificationService
{
    public static function notifyPendingSubmission(Post $post): void
    {
        if ((int) $post->is_pending !== 1 || $post->status !== 'true') {
            return;
        }

        $post->loadMissing(['admin', 'user', 'category']);

        $siteTitle = self::siteTitle();
        $reporter = self::reporterDetails($post);
        $pendingUrl = url(route('pending.index', [], false));
        $postTitle = e($post->title);
        $reporterName = e($reporter['name']);
        $plainTitle = self::plain($post->title);
        $plainReporter = self::plain($reporter['name']);

        self::sendToRecipients(
            self::adminRecipients(),
            "{$siteTitle}: নতুন নিউজ অনুমোদনের জন্য অপেক্ষায়",
            self::wrapHtml(
                'নতুন পেন্ডিং নিউজ',
                "<p>রিপোর্টার <strong>{$reporterName}</strong> একটি নতুন নিউজ জমা দিয়েছেন যা অনুমোদনের অপেক্ষায় আছে।</p>
                <p><strong>শিরোনাম:</strong> {$postTitle}</p>
                <p><strong>ধরন:</strong> ".e($post->post_type ?? 'article')."</p>
                <p><a href=\"{$pendingUrl}\" style=\"display:inline-block;padding:10px 18px;background:#2563eb;color:#fff;text-decoration:none;border-radius:6px;\">পেন্ডিং নিউজ দেখুন</a></p>"
            ),
            "{$siteTitle}\n\nনতুন পেন্ডিং নিউজ\n\nরিপোর্টার: {$plainReporter}\nশিরোনাম: {$plainTitle}\nধরন: ".self::plain($post->post_type ?? 'article')."\n\nপেন্ডিং নিউজ দেখুন: {$pendingUrl}"
        );

        if ($reporter['email'] === '') {
            return;
        }

        self::sendToRecipients(
            [$reporter['email']],
            "{$siteTitle}: আপনার নিউজ জমা হয়েছে",
            self::wrapHtml(
                'নিউজ জমা সফল',
                "<p>প্রিয় {$reporterName},</p>
                <p>আপনার নিউজ <strong>{$postTitle}</strong> সফলভাবে জমা হয়েছে এবং এডমিনের অনুমোদনের অপেক্ষায় আছে।</p>
                <p>অনুমোদন হলে আপনাকে আবার ইমেইল জানানো হবে।</p>"
            ),
            "{$siteTitle}\n\nপ্রিয় {$plainReporter},\n\nআপনার নিউজ \"{$plainTitle}\" সফলভাবে জমা হয়েছে এবং এডমিনের অনুমোদনের অপেক্ষায় আছে।\n\nঅনুমোদন হলে আপনাকে আবার ইমেইল জানানো হবে।"
        );
    }

    public static function notifyPostApproved(Post $post): void
    {
        if ((int) $post->is_pending !== 0 || $post->status !== 'true') {
            return;
        }

        $post->loadMissing(['admin', 'user', 'category']);

        $reporter = self::reporterDetails($post);

        if ($reporter['email'] === '') {
            return;
        }

        $siteTitle = self::siteTitle();
        $postTitle = e($post->title);
        $reporterName = e($reporter['name']);
        $plainTitle = self::plain($post->title);
        $plainReporter = self::plain($reporter['name']);
        $viewUrl = self::postViewUrl($post);

        $linkHtml = $viewUrl
            ? "<p><a href=\"{$viewUrl}\" style=\"display:inline-block;padding:10px 18px;background:#16a34a;color:#fff;text-decoration:none;border-radius:6px;\">নিউজ দেখুন</a></p>"
            : '';
        $plainLink = $viewUrl ? "\n\nনিউজ দেখুন: {$viewUrl}" : '';

        self::sendToRecipients(
            [$reporter['email']],
            "{$siteTitle}: আপনার নিউজ প্রকাশের জন্য অনুমোদিত",
            self::wrapHtml(
                'নিউজ অনুমোদিত',
                "<p>প্রিয় {$reporterName},</p>
                <p>আপনার নিউজ <strong>{$postTitle}</strong> এডমিন অনুমোদন করেছেন এবং এখন সাইটে প্রকাশিত/প্রকাশযোগ্য অবস্থায় আছে।</p>
                {$linkHtml}"
            ),
            "{$siteTitle}\n\nপ্রিয় {$plainReporter},\n\nআপনার নিউজ \"{$plainTitle}\" এডমিন অনুমোদন করেছেন এবং এখন সাইটে প্রকাশিত/প্রকাশযোগ্য অবস্থায় আছে।{$plainLink}"
        );
    }

    /** @return array<int, string> */
    protected static function adminRecipients(): array
    {
        $emails = Admin::query()
            ->whereHas('role', function ($query) {
                $query->whereIn('name', ['admin', 'moderator']);
            })
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->pluck('email')
            ->all();

        $gs = Generalsettings::find(1);
        if ($gs && ! empty($gs->email) && filter_var($gs->email, FILTER_VALIDATE_EMAIL)) {
            $emails[] = $gs->email;
        }

        return array_values(array_unique(array_filter($emails)));
    }

    /** @return array{name:string,email:string} */
    protected static function reporterDetails(Post $post): array
    {
        if ((int) $post->admin_id > 0 && $post->admin && $post->admin->email) {
            return [
                'name' => $post->admin->name ?: 'Reporter',
                'email' => $post->admin->email,
            ];
        }

        if ((int) $post->user_id > 0 && $post->user && $post->user->email) {
            return [
                'name' => $post->user->name ?: 'Reporter',
                'email' => $post->user->email,
            ];
        }

        return ['name' => 'Reporter', 'email' => ''];
    }

    protected static function siteTitle(): string
    {
        $gs = Generalsettings::find(1);

        return $gs && $gs->title ? $gs->title : config('app.name', 'News Portal');
    }

    protected static function postViewUrl(Post $post): ?string
    {
        if (! $post->id) {
            return null;
        }

        try {
            return post_details_url($post);
        } catch (\Throwable $e) {
            return null;
        }
    }

    protected static function plain(string $value): string
    {
        return trim(strip_tags(html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8')));
    }

    protected static function wrapHtml(string $heading, string $content): string
    {
        $siteTitle = e(self::siteTitle());

        return <<<HTML
<!DOCTYPE html>
<html lang="bn">
<head><meta charset="UTF-8"><title>{$heading}</title></head>
<body style="margin:0;padding:0;background:#f3f4f6;font-family:Arial,sans-serif;">
  <table width="100%" cellpadding="0" cellspacing="0" style="background:#f3f4f6;padding:24px 0;">
    <tr>
      <td align="center">
        <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:8px;overflow:hidden;">
          <tr>
            <td style="background:#111827;color:#ffffff;padding:18px 24px;font-size:18px;font-weight:bold;">{$siteTitle}</td>
          </tr>
          <tr>
            <td style="padding:24px;color:#111827;line-height:1.6;">
              <h2 style="margin:0 0 16px;font-size:20px;">{$heading}</h2>
              {$content}
            </td>
          </tr>
          <tr>
            <td style="padding:16px 24px;background:#f9fafb;color:#6b7280;font-size:12px;">এটি একটি স্বয়ংক্রিয় ইমেইল। অনুগ্রহ করে সরাসরি উত্তর দেবেন না।</td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
HTML;
    }

    /** @param array<int, string> $recipients */
    protected static function sendToRecipients(array $recipients, string $subject, string $body, string $altBody): void
    {
        $recipients = array_values(array_unique(array_filter($recipients)));

        if ($recipients === []) {
            return;
        }

        $gs = Generalsettings::findOrFail(1);
        $mailer = ((int) $gs->is_smtp === 1) ? new GeniusMailer() : null;

        foreach ($recipients as $to) {
            if (! filter_var($to, FILTER_VALIDATE_EMAIL)) {
                continue;
            }

            try {
                if ($mailer) {
                    $mailer->sendCustomMail([
                        'to' => $to,
                        'subject' => $subject,
                        'body' => $body,
                        'alt_body' => $altBody,
                    ]);
                } else {
                    self::sendViaPhpMail($gs, $to, $subject, $body, $altBody);
                }
            } catch (\Throwable $e) {
                Log::warning('Post notification email failed', [
                    'to' => $to,
                    'subject' => $subject,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        $mailer?->smtpClose();
    }

    protected static function sendViaPhpMail(Generalsettings $gs, string $to, string $subject, string $htmlBody, string $textBody): void
    {
        $boundary = 'bnd_'.md5((string) microtime(true));
        $fromEmail = filter_var($gs->smtp_user, FILTER_VALIDATE_EMAIL) ? $gs->smtp_user : $gs->from_email;
        $fromName = $gs->from_name ?: $gs->title;

        $headers = "From: {$fromName} <{$fromEmail}>\r\n";
        $headers .= "Reply-To: ".($gs->email ?: $fromEmail)."\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: multipart/alternative; boundary=\"{$boundary}\"\r\n";

        $message = "--{$boundary}\r\n";
        $message .= "Content-Type: text/plain; charset=UTF-8\r\n\r\n";
        $message .= $textBody."\r\n\r\n";
        $message .= "--{$boundary}\r\n";
        $message .= "Content-Type: text/html; charset=UTF-8\r\n\r\n";
        $message .= $htmlBody."\r\n\r\n";
        $message .= "--{$boundary}--";

        mail($to, $subject, $message, $headers);
    }
}
