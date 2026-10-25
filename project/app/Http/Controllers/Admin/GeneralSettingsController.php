<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\GeneralSettings;
use App\Models\Language;
use App\Models\Post;
use App\Models\PushSubscriber;
use App\Services\SocialMedia\SocialPostingSettings;
use App\Services\WebPushNotificationService;
use App\Services\WebPushSettings;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Schema;
use NotificationChannels\WebPush\PushSubscription;
use Validator;

class GeneralSettingsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    protected $rules =
    [
        'logo'              => 'mimes:jpeg,jpg,png,svg,webp,gif',
        'photo_card'        => 'mimes:jpeg,jpg,png,svg,webp,gif',
        'photo_card_logo'   => 'mimes:jpeg,jpg,png,svg,webp,gif',
        'photo_card_ads'    => 'mimes:jpeg,jpg,png,svg,webp,gif',
        'favicon'           => 'mimes:jpeg,jpg,png,svg,ico,webp,gif',
        'loader'            => 'mimes:gif',
        'admin_loader'      => 'mimes:gif',
        'error_photo'       => 'mimes:jpeg,jpg,png,svg,webp,gif',
        'footer_logo'       => 'mimes:jpeg,jpg,png,svg,webp,gif',
        'lazy_baner'        => 'mimes:jpeg,jpg,png,svg,webp,gif',
        'og_baner'          => 'mimes:jpeg,jpg,png,svg,webp,gif',
        'social_logo'       => 'mimes:jpeg,jpg,png,svg,webp,gif',
    ];

    /**
     * Absolute path to public assets (htdocs/assets), independent of CWD.
     */
    private function assetsPath(string $relative = ''): string
    {
        $base = realpath(base_path('../assets')) ?: base_path('../assets');
        $relative = trim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $relative), DIRECTORY_SEPARATOR);

        return $relative === '' ? $base : $base.DIRECTORY_SEPARATOR.$relative;
    }

    private function storeUploadedImage($file, string $subdir, ?string $oldName = null): string
    {
        $dir = $this->assetsPath($subdir);
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'png');
        $name = time().'_'.uniqid().'.'.$ext;
        $file->move($dir, $name);

        if (!empty($oldName)) {
            $old = $dir.DIRECTORY_SEPARATOR.$oldName;
            if (is_file($old)) {
                @unlink($old);
            }
        }

        return $name;
    }

    private function setEnv($key, $value,$prev)
    {
        file_put_contents(app()->environmentFilePath(), str_replace(
            $key . '=' . $prev,
            $key . '=' . $value,
            file_get_contents(app()->environmentFilePath())
        ));
    }

    private function normalizeFacebookLink(?string $value): string
    {
        return GeneralSettings::extractFacebookUsername($value);
    }


    public function update(Request $request){
        $rules = $this->rules;

        // .ico favicons often report as application/octet-stream; allow by extension too.
        if ($request->hasFile('favicon')) {
            $rules['favicon'] = [
                'file',
                'max:2048',
                function ($attribute, $value, $fail) {
                    $ext = strtolower($value->getClientOriginalExtension() ?: '');
                    $allowed = ['jpeg', 'jpg', 'png', 'svg', 'ico', 'webp', 'gif'];
                    if (!in_array($ext, $allowed, true)) {
                        $fail(__('The favicon must be a file of type: jpeg, jpg, png, svg, ico, webp, gif.'));
                    }
                },
            ];
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
          return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
        }

        $data   = GeneralSettings::find(1);
        $input  = $request->only((new GeneralSettings())->getFillable());

        foreach (['is_facebook', 'is_national', 'is_pool_on', 'is_notice', 'is_live_tv', 'is_epaper'] as $flag) {
            if ($request->has($flag)) {
                $input[$flag] = $request->boolean($flag) ? 1 : 0;
            }
        }

        if (array_key_exists('facebook_page_link', $input) || $request->has('facebook_page_link')) {
            $input['facebook_page_link'] = $this->normalizeFacebookLink($request->input('facebook_page_link'));
        }
        $logoDir = 'images'.DIRECTORY_SEPARATOR.'logo';
        $imageDir = 'images';

        if ($request->hasFile('logo')) {
            $input['logo'] = $this->storeUploadedImage($request->file('logo'), $logoDir, $data->logo);
        }
        if ($request->hasFile('footer_logo')) {
            $input['footer_logo'] = $this->storeUploadedImage($request->file('footer_logo'), $logoDir, $data->footer_logo);
        }
        if ($request->hasFile('lazy_baner')) {
            $input['lazy_baner'] = $this->storeUploadedImage($request->file('lazy_baner'), $logoDir, $data->lazy_baner);
        }
        if ($request->hasFile('og_baner')) {
            $input['og_baner'] = $this->storeUploadedImage($request->file('og_baner'), $logoDir, $data->og_baner);
        }
        if ($request->hasFile('social_logo')) {
            $input['social_logo'] = $this->storeUploadedImage($request->file('social_logo'), $logoDir, $data->social_logo);
        }
        if ($request->hasFile('photo_card')) {
            $input['photo_card'] = $this->storeUploadedImage($request->file('photo_card'), $logoDir, $data->photo_card);
        }
        if ($request->hasFile('photo_card_logo')) {
            $input['photo_card_logo'] = $this->storeUploadedImage($request->file('photo_card_logo'), $logoDir, $data->photo_card_logo);
        }
        if ($request->hasFile('photo_card_ads')) {
            $input['photo_card_ads'] = $this->storeUploadedImage($request->file('photo_card_ads'), $logoDir, $data->photo_card_ads);
        }
        if ($request->hasFile('favicon')) {
            $input['favicon'] = $this->storeUploadedImage($request->file('favicon'), $imageDir, $data->favicon);
        }
        if ($request->hasFile('loader')) {
            $input['loader'] = $this->storeUploadedImage($request->file('loader'), $imageDir, $data->loader);
        }
        if ($request->hasFile('admin_loader')) {
            $input['admin_loader'] = $this->storeUploadedImage($request->file('admin_loader'), $imageDir, $data->admin_loader);
        }
        if ($request->hasFile('error_photo')) {
            $input['error_photo'] = $this->storeUploadedImage($request->file('error_photo'), $imageDir, $data->error_photo);
        }

        if($request->captcha_secret_key){

            $this->setEnv('NOCAPTCHA_SECRET',$request->captcha_secret_key,env('NOCAPTCHA_SECRET'));
        }
        if($request->captcha_site_key){
            $this->setEnv('NOCAPTCHA_SITEKEY',$request->captcha_site_key,env('NOCAPTCHA_SITEKEY'));
        }
        $data->update($input);

        foreach (Language::pluck('id') as $langId) {
            Cache::forget('app_view_shared_'.$langId);
        }
        Cache::forget('app_view_shared_1');

        $msg = 'Data Updated Successfully';
        return response()->json($msg);

    }
    public function logo(){
        $data = GeneralSettings::find(1);
        return view('admin.generalsettings.logo',compact('data'));
    }
    public function photoCard(){
        $data = GeneralSettings::find(1);
        return view('admin.generalsettings.photo-card',compact('data'));
    }
    public function favicon(){
        $data = GeneralSettings::find(1);
        return view('admin.generalsettings.favicon',compact('data'));
    }
    public function loader(){
        $data = GeneralSettings::find(1);
        return view('admin.generalsettings.loader',compact('data'));
    }
    public function websiteContent(){
        $data = GeneralSettings::find(1);
        return view('admin.generalsettings.websiteContent',compact('data'));
    }
    public function liveTv(){
        $data = GeneralSettings::find(1);
        return view('admin.generalsettings.live-tv',compact('data'));
    }
    public function notice(){
        $data = GeneralSettings::find(1);
        return view('admin.generalsettings.notice',compact('data'));
    }
    public function epaper(){
        $data = GeneralSettings::find(1);
        return view('admin.generalsettings.epaper',compact('data'));
    }
    public function contact(){
        $data = GeneralSettings::find(1);
        return view('admin.generalsettings.contact',compact('data'));
    }
    public function editorial(){
        $data = GeneralSettings::find(1);
        return view('admin.generalsettings.editorial',compact('data'));
    }
    public function popularTags(){
        $data = GeneralSettings::find(1);
        return view('admin.generalsettings.popularTags',compact('data'));
    }
    public function footer(){
        $data = GeneralSettings::find(1);
        return view('admin.generalsettings.footer',compact('data'));
    }
    public function errorPage(){
        $data = GeneralSettings::find(1);
        return view('admin.generalsettings.errorPage',compact('data'));
    }

    public function socialMedia()
    {
        $data = GeneralSettings::find(1);
        $settings = SocialPostingSettings::resolve();
        $queueConnection = (string) config('queue.default');
        $pendingJobs = Schema::hasTable('jobs') ? (int) DB::table('jobs')->count() : 0;

        return view('admin.generalsettings.social-media', compact('data', 'settings', 'queueConnection', 'pendingJobs'));
    }

    public function webpush()
    {
        WebPushSettings::apply();
        $data = GeneralSettings::find(1);
        $settings = WebPushSettings::resolve();
        $stats = WebPushSettings::subscriberStats();

        return view('admin.generalsettings.webpush', compact('data', 'settings', 'stats'));
    }

    public function webpushUpdate(Request $request)
    {
        $input = [
            'enabled' => $request->boolean('enabled'),
            'notification_title' => trim((string) $request->input('notification_title', 'নতুন নিউজ')),
            'vapid_subject' => trim((string) $request->input('vapid_subject', '')),
            'vapid_public_key' => trim((string) $request->input('vapid_public_key', '')),
            'vapid_private_key' => trim((string) $request->input('vapid_private_key', '')),
        ];

        WebPushSettings::save($input);

        return response()->json(__('Push notification settings saved successfully.'));
    }

    public function webpushGenerateVapid()
    {
        try {
            WebPushSettings::generateAndSaveVapidKeys();
        } catch (\Throwable $e) {
            return response()->json([
                'message' => __('Could not generate VAPID keys. Check OpenSSL on the server.'),
            ], 500);
        }

        return response()->json(__('VAPID keys generated successfully.'));
    }

    public function webpushTestSend()
    {
        WebPushSettings::apply();

        if (! WebPushNotificationService::isEnabled()) {
            return response()->json([
                'message' => __('Web push is not enabled or VAPID keys are missing.'),
            ], 422);
        }

        $post = Post::query()
            ->whereIn('status', ['true', 1, '1'])
            ->latest('id')
            ->first();

        if (! $post) {
            return response()->json([
                'message' => __('No published post found to use for the test notification.'),
            ], 422);
        }

        $sent = 0;
        $failed = 0;
        $failures = [];

        Event::listen(\NotificationChannels\WebPush\Events\NotificationSent::class, function () use (&$sent) {
            $sent++;
        });

        Event::listen(\NotificationChannels\WebPush\Events\NotificationFailed::class, function ($event) use (&$failed, &$failures) {
            $failed++;
            $failures[] = $event->report->getReason();
        });

        WebPushNotificationService::notifyPublishedPost($post);

        $stats = WebPushSettings::subscriberStats();

        if ($stats['active'] === 0) {
            return response()->json([
                'message' => __('কোনো subscriber নেই। আগে frontend site-এ bell icon থেকে subscribe করুন।'),
                'subscribers' => 0,
                'sent' => 0,
                'failed' => 0,
            ], 422);
        }

        return response()->json([
            'message' => __('Server push পাঠানো হয়েছে (:sent সফল, :failed ব্যর্থ)। Notification দেখতে হলে যে browser-এ subscribe করেছেন সেখানে Windows screen corner / Action Center (Win+A) চেক করুন।', [
                'sent' => $sent,
                'failed' => $failed,
            ]),
            'post_id' => $post->id,
            'subscribers' => $stats['active'],
            'sent' => $sent,
            'failed' => $failed,
            'failures' => $failures,
            'hint' => 'Admin browser-এ notification আসবে না, যদি না সেখানেও frontend থেকে subscribe করে থাকেন।',
        ]);
    }

    public function webpushClearSubscribers()
    {
        PushSubscription::query()->delete();
        PushSubscriber::query()->delete();

        return response()->json([
            'message' => __('All subscribers cleared. Visitors must subscribe again from the website bell icon.'),
        ]);
    }

    public function socialMediaUpdate(Request $request)
    {
        $input = [
            'enabled' => $request->boolean('enabled'),
            'platforms' => [
                'facebook'  => $request->boolean('platforms.facebook'),
                'instagram' => $request->boolean('platforms.instagram'),
                'linkedin'  => $request->boolean('platforms.linkedin'),
                'twitter'   => $request->boolean('platforms.twitter'),
            ],
            'facebook' => [
                'page_id'       => trim((string) $request->input('facebook.page_id', '')),
                'access_token'  => trim((string) $request->input('facebook.access_token', '')),
                'graph_version' => trim((string) $request->input('facebook.graph_version', 'v21.0')),
            ],
            'instagram' => [
                'business_account_id' => trim((string) $request->input('instagram.business_account_id', '')),
                'access_token'      => trim((string) $request->input('instagram.access_token', '')),
                'graph_version'     => trim((string) $request->input('instagram.graph_version', 'v21.0')),
            ],
            'linkedin' => [
                'access_token'    => trim((string) $request->input('linkedin.access_token', '')),
                'organization_id' => trim((string) $request->input('linkedin.organization_id', '')),
                'api_version'     => trim((string) $request->input('linkedin.api_version', '202405')),
            ],
            'twitter' => [
                'bearer_token'        => trim((string) $request->input('twitter.bearer_token', '')),
                'api_key'             => trim((string) $request->input('twitter.api_key', '')),
                'api_secret'          => trim((string) $request->input('twitter.api_secret', '')),
                'access_token'        => trim((string) $request->input('twitter.access_token', '')),
                'access_token_secret' => trim((string) $request->input('twitter.access_token_secret', '')),
                'api_version'         => trim((string) $request->input('twitter.api_version', '2')),
            ],
            'queue' => trim((string) $request->input('queue', 'default')),
        ];

        SocialPostingSettings::save($input);

        return response()->json(__('Social media settings saved successfully.'));
    }

    public function tawkto($id){
        $data  = GeneralSettings::findOrFail(1);
        if($id ==1){
            $data->is_talkto =1;
            $data->update();
            return response()->json($id);
        }else{
            $data->is_talkto =0;
            $data->update();
            return response()->json($id);
        }
    }

    public function isLoader($id){
        $data  = GeneralSettings::findOrFail(1);
        if($id ==1){
            $data->is_loader =1;
            $data->update();
            return response()->json($id);
        }else{
            $data->is_loader =0;
            $data->update();
            return response()->json($id);
        }
    }

    public function isAdminLoader($id){
        $data  = GeneralSettings::findOrFail(1);
        if($id ==1){
            $data->is_adminloader =1;
            $data->update();
            return response()->json($id);
        }else{
            $data->is_adminloader =0;
            $data->update();
            return response()->json($id);
        }
    }

    public function disqus($id){
        $data  = GeneralSettings::findOrFail(1);
        if($id ==1){
            $data->is_disqus =1;
            $data->update();
            return response()->json($id);
        }else{
            $data->is_disqus =0;
            $data->update();
            return response()->json($id);
        }

    }
    public function capcha($id){
        $data  = GeneralSettings::findOrFail(1);
        if($id ==1){
            $data->is_capcha =1;
            $data->update();
            return response()->json($id);
        }else{
            $data->is_capcha =0;
            $data->update();
            return response()->json($id);
        }
    }

    public function emailVerfication($id){
        $data  = GeneralSettings::findOrFail(1);
        if($id ==1){
            $data->is_verification_email =1;
            $data->update();
            return response()->json($id);
        }else{
            $data->is_verification_email =0;
            $data->update();
            return response()->json($id);
        }
    }

    public function smtp($id){
        $data  = GeneralSettings::findOrFail(1);
        if($id ==1){
            $data->is_smtp =1;
            $data->update();
            return response()->json($id);
        }else{
            $data->is_smtp =0;
            $data->update();
            return response()->json($id);
        }

    }


}
