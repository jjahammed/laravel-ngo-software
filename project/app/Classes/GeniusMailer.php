<?php
/**
 * Created by PhpStorm.
 * User: ShaOn
 * Date: 11/29/2018
 * Time: 12:49 AM
 */

namespace App\Classes;

use App\{
    Models\Order,
    Models\EmailTemplate,
    Models\Generalsettings
};
use PDF;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class GeniusMailer
{

    public $mail;
    public $gs;

    public function __construct()
    {
        $this->gs = Generalsettings::findOrFail(1);

        $this->mail = new PHPMailer(true);

        if ($this->gs->is_smtp == 1) {
            $this->mail->isSMTP();
            $this->mail->Host = $this->gs->smtp_host;
            $this->mail->SMTPAuth = true;
            $this->mail->Username = $this->gs->smtp_user;
            $this->mail->Password = $this->gs->smtp_pass;
            $this->mail->Port = (int) $this->gs->smtp_port;

            $encryption = strtolower(trim((string) $this->gs->email_encryption));
            if (in_array($encryption, ['tls', 'ssl'], true)) {
                $this->mail->SMTPSecure = $encryption;
            }

            $this->mail->SMTPKeepAlive = true;
        }
    }

    protected function applySender(): void
    {
        $fromName = trim((string) ($this->gs->from_name ?: $this->gs->title ?: 'News Portal'));
        $fromEmail = trim((string) $this->gs->from_email);
        $smtpUser = trim((string) $this->gs->smtp_user);

        if ($smtpUser !== '' && filter_var($smtpUser, FILTER_VALIDATE_EMAIL)) {
            if ($fromEmail === '' || strcasecmp($fromEmail, $smtpUser) !== 0) {
                if ($fromEmail !== '' && filter_var($fromEmail, FILTER_VALIDATE_EMAIL)) {
                    $this->mail->addReplyTo($fromEmail, $fromName);
                }
                $fromEmail = $smtpUser;
            }
        }

        $this->mail->setFrom($fromEmail, $fromName);

        $siteEmail = trim((string) $this->gs->email);
        if ($siteEmail !== '' && filter_var($siteEmail, FILTER_VALIDATE_EMAIL) && strcasecmp($siteEmail, $fromEmail) !== 0) {
            $this->mail->addReplyTo($siteEmail, $fromName);
        }
    }

    public function smtpClose(): void
    {
        if ($this->gs->is_smtp == 1 && $this->mail->SMTPKeepAlive) {
            $this->mail->smtpClose();
        }
    }


    public function sendAutoMail(array $mailData)
    {

        $temp = EmailTemplate::where('email_type','=',$mailData['type'])->first();

        try{

            $body = preg_replace("/{customer_name}/", $mailData['cname'] ,$temp->email_body);
            $body = preg_replace("/{order_amount}/", $mailData['oamount'] ,$body);
            $body = preg_replace("/{admin_name}/", $mailData['aname'] ,$body);
            $body = preg_replace("/{admin_email}/", $mailData['aemail'] ,$body);
            $body = preg_replace("/{order_number}/", $mailData['onumber'] ,$body);
            $body = preg_replace("/{website_title}/", $this->gs->title ,$body);

            $this->applySender();
            $this->mail->addAddress($mailData['to']);

            $this->mail->isHTML(true);
            $this->mail->CharSet = 'UTF-8';
            $this->mail->Encoding = 'base64';
            $this->mail->Subject = $temp->email_subject;
            $this->mail->Body = $body;
            $this->mail->AltBody = strip_tags(str_replace(['<br>', '<br/>', '<br />'], "\n", $body));

            $this->mail->send();

        }
        catch (Exception $e){

        }

        return true;

    }

    public function sendCustomMail(array $mailData)
    {
        try {
            $this->mail->clearAddresses();
            $this->mail->clearReplyTos();
            $this->mail->clearAttachments();
            $this->mail->clearCustomHeaders();

            $this->applySender();
            $this->mail->addAddress($mailData['to']);

            $this->mail->isHTML(true);
            $this->mail->CharSet = 'UTF-8';
            $this->mail->Encoding = 'base64';
            $this->mail->Subject = $mailData['subject'];
            $this->mail->Body = $mailData['body'];
            $this->mail->AltBody = $mailData['alt_body'] ?? $this->plainTextFromHtml($mailData['body']);
            $this->mail->addCustomHeader('X-Auto-Response-Suppress', 'OOF, DR, RN, NRN, AutoReply');

            $this->mail->send();
        } catch (Exception $e) {
            Log::warning('GeniusMailer sendCustomMail failed', [
                'to' => $mailData['to'] ?? null,
                'subject' => $mailData['subject'] ?? null,
                'error' => $e->getMessage(),
            ]);
        }

        return true;
    }

    protected function plainTextFromHtml(string $html): string
    {
        $text = preg_replace('/<a[^>]+href=["\']([^"\']+)["\'][^>]*>(.*?)<\/a>/i', '$2 ($1)', $html);
        $text = strip_tags(str_replace(['<br>', '<br/>', '<br />', '</p>', '</div>'], "\n", (string) $text));
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace("/\n{3,}/", "\n\n", $text));
    }

}