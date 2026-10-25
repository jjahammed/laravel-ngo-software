<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UpdateController;
use App\Http\Controllers\Front\WebPushSubscriptionController;

Route::group(['prefix' => 'admin', 'middleware' => 'auth:admin'], function() {
    Route::get('updates', [UpdateController::class, 'index'])->name('admin.updates.index');
    Route::get('updates/check', [UpdateController::class, 'checkUpdates'])->name('admin.updates.check');
    Route::get('updates/info', [UpdateController::class, 'getUpdateInfo'])->name('admin.updates.info');
    Route::post('updates/download', [UpdateController::class, 'downloadUpdate'])->name('admin.updates.download');
    Route::post('updates/install', [UpdateController::class, 'installUpdate'])->name('admin.updates.install');
    Route::get('updates/backups', [UpdateController::class, 'listBackups'])->name('admin.updates.backups');
    Route::post('updates/create-backup', [UpdateController::class, 'createBackup'])->name('admin.updates.create-backup');
    Route::get('updates/backup/download/{filename}', [UpdateController::class, 'downloadBackup'])->name('admin.updates.backup.download');
});

Route::prefix('webpush')->group(function () {
    Route::get('/config', [WebPushSubscriptionController::class, 'config'])->name('front.webpush.config');
    Route::post('/register', [WebPushSubscriptionController::class, 'register'])->name('front.webpush.register');
    Route::post('/subscribe', [WebPushSubscriptionController::class, 'subscribe'])->name('front.webpush.subscribe');
    Route::post('/unsubscribe', [WebPushSubscriptionController::class, 'unsubscribe'])->name('front.webpush.unsubscribe');
});

Route::redirect('admin', 'admin/login');
Route::get('/admin/impersonate/leave', 'Admin\ImpersonationController@leave')->name('admin.impersonate.leave');
Route::get('/test',function(){

})->name('login');




Route::prefix('admin')->group(function(){
    Route::get('/login','Admin\LoginController@loginForm')->name('admin.loginForm');
    Route::post('/login','Admin\LoginController@login')->name('admin.login');

    Route::get('/forgot', 'Admin\LoginController@showForgotForm')->name('admin.forgot');
    Route::post('/forgot', 'Admin\LoginController@forgot')->name('admin.forgot.submit');


    Route::group(['middleware' => 'permissions:general_settings'], function () {

        //------------General Settings-----------
        Route::post('/generalsettings/update','Admin\GeneralSettingsController@update')->name('admin.generalsettings.update');
        Route::get('/generalsettings/logo','Admin\GeneralSettingsController@logo')->name('admin.generalsettings.logo');
        Route::get('/generalsettings/photo-card','Admin\GeneralSettingsController@photoCard')->name('admin.generalsettings.photoCard');
        Route::get('/generalsettings/favicon','Admin\GeneralSettingsController@favicon')->name('admin.generalsettings.favicon');
        Route::get('/generalsettings/loader','Admin\GeneralSettingsController@loader')->name('admin.generalsettings.loader');
        Route::get('/generalsettings/website/content','Admin\GeneralSettingsController@websiteContent')->name('admin.generalsettings.websiteContent');
        Route::get('/generalsettings/live-tv','Admin\GeneralSettingsController@liveTv')->name('admin.generalsettings.liveTv');
        Route::get('/generalsettings/notice','Admin\GeneralSettingsController@notice')->name('admin.generalsettings.notice');
        Route::get('/generalsettings/epaper','Admin\GeneralSettingsController@epaper')->name('admin.generalsettings.epaper');
        Route::get('/generalsettings/contact','Admin\GeneralSettingsController@contact')->name('admin.generalsettings.contact');
        Route::get('/generalsettings/social-media','Admin\GeneralSettingsController@socialMedia')->name('admin.generalsettings.socialMedia');
        Route::post('/generalsettings/social-media','Admin\GeneralSettingsController@socialMediaUpdate')->name('admin.generalsettings.socialMedia.update');
        Route::get('/generalsettings/webpush','Admin\GeneralSettingsController@webpush')->name('admin.generalsettings.webpush');
        Route::post('/generalsettings/webpush','Admin\GeneralSettingsController@webpushUpdate')->name('admin.generalsettings.webpush.update');
        Route::post('/generalsettings/webpush/generate-vapid','Admin\GeneralSettingsController@webpushGenerateVapid')->name('admin.generalsettings.webpush.generateVapid');
        Route::post('/generalsettings/webpush/test-send','Admin\GeneralSettingsController@webpushTestSend')->name('admin.generalsettings.webpush.testSend');
        Route::post('/generalsettings/webpush/clear-subscribers','Admin\GeneralSettingsController@webpushClearSubscribers')->name('admin.generalsettings.webpush.clearSubscribers');
        Route::get('/generalsettings/editorial','Admin\GeneralSettingsController@editorial')->name('admin.generalsettings.editorial');
        Route::get('/website-ads','Admin\WebsiteAdsController@index')->name('admin.website-ads.index');
        Route::post('/website-ads/update','Admin\WebsiteAdsController@update')->name('admin.website-ads.update');
        Route::get('/generalsettings/footer','Admin\GeneralSettingsController@footer')->name('admin.generalsettings.footer');
        Route::get('/generalsettings/error/page','Admin\GeneralSettingsController@errorPage')->name('admin.generalsettings.errorPage');
        Route::get('/generalsettings/popular/tags','Admin\GeneralSettingsController@popularTags')->name('admin.generalsettings.popularTags');

        Route::get('/generalsettings/tawakto/{x}','Admin\GeneralSettingsController@tawkto')->name('admin.generalsettings.tawkto');
        Route::get('/generalsettings/isLoader/{x}','Admin\GeneralSettingsController@isLoader')->name('admin.generalsettings.isLoader');
        Route::get('/generalsettings/isAdminLoader/{x}','Admin\GeneralSettingsController@isAdminLoader')->name('admin.generalsettings.isAdminLoader');
        Route::get('/generalsettings/disqus/{x}','Admin\GeneralSettingsController@disqus')->name('admin.generalsettings.disqus');
        Route::get('/generalsettings/smtp/{x}','Admin\GeneralSettingsController@smtp')->name('admin.generalsettings.smtp');
        Route::Get('/generalsettings/capcha/{x}','Admin\GeneralSettingsController@capcha')->name('admin.generalsettings.capcha');
        Route::Get('/generalsettings/emailverfication/{x}','Admin\GeneralSettingsController@emailVerfication')->name('admin.generalsettings.emailverfication');


        //-------------Language Base Logo Area----------------
        Route::get('/language/logo/datatables','Admin\LogoController@datatables')->name('admin.languagelogo.datatables');
        Route::get('/language/logo','Admin\LogoController@index')->name('admin.languagelogo.index');
        Route::get('/language/logo/create','Admin\LogoController@create')->name('admin.languagelogo.create');
        Route::post('/language/logo','Admin\LogoController@store')->name('admin.languagelogo.store');
        Route::get('/language/logo/edit/{id}','Admin\LogoController@edit')->name('admin.languagelogo.edit');
        Route::post('/language/logo/update/{id}','Admin\LogoController@update')->name('admin.languagelogo.update');
        Route::get('/language/logo/delete/{id}','Admin\LogoController@delete')->name('admin.languagelogo.delete');
        //-------------Language Base Logo Area----------------

        //------------General Settings-----------
    });



    Route::group(['middleware' => 'permissions:seo_tools'], function () {

        //------------Seo Management-------------
        Route::post('seo/update','Admin\SeoController@update')->name('seo.update');
        Route::get('seo/google-analytics','Admin\SeoController@googleAnalytics')->name('seo.google.analytics');
        Route::get('seo/meta-keywords','Admin\SeoController@metaKeywords')->name('seo.meta.keywords');
        //------------Seo Management-------------
    });


    Route::group(['middleware' => 'permissions:social_settings'], function () {

        //-------------SocialSettings Manage-----------
        Route::post('social-settings/update','Admin\SocialSettingsController@update')->name('social.settings.update');
        Route::get('social-settings/google','Admin\SocialSettingsController@google')->name('social.settings.google');
        Route::get('social-settings/facebook','Admin\SocialSettingsController@facebook')->name('social.settings.facebook');
        //-------------SocialSettings Manage-----------

        //-------------SocialLink Manage-------------
        Route::get('social-link/datatables','Admin\SocialLinkController@datatables')->name('social.link.datatables');
        Route::get('social-link','Admin\SocialLinkController@index')->name('social.link.index');
        Route::get('social-link/create','Admin\SocialLinkController@create')->name('social.link.create');
        Route::post('social-link','Admin\SocialLinkController@store')->name('social.link.store');
        Route::get('social-link/edit/{id}','Admin\SocialLinkController@edit')->name('social.link.edit');
        Route::post('social-link/update/{id}','Admin\SocialLinkController@update')->name('social.link.update');
        Route::get('social-link/delete/{id}','Admin\SocialLinkController@delete')->name('social.link.delete');
        //-------------SocialLink Manage-------------
    });


    Route::group(['middleware' => 'permissions:pages'], function () {

        //-------------Page Create Area----------------
        Route::get('page/datatables','Admin\PageController@datatables')->name('admin.page.datatables');
        Route::get('/page','Admin\PageController@index')->name('admin.page.index');
        Route::get('/page/create','Admin\PageController@create')->name('admin.page.create');
        Route::post('/page','Admin\PageController@store')->name('admin.page.store');
        Route::get('/page/edit/{id}','Admin\PageController@edit')->name('admin.page.edit');
        Route::post('/page/update/{id}','Admin\PageController@update')->name('admin.page.update');
        Route::get('/page/delete/{id}','Admin\PageController@delete')->name('admin.page.delete');
        Route::get('/page/slugCreate','Admin\PageController@slugCreate')->name('admin.page.slugCreate');
        //-------------Page Create Area----------------
    });


    Route::group(['middleware' => 'permissions:emails_settings'], function () {

        //---------------Email Manage-------------------
        Route::get('email/config','Admin\EmailController@config')->name('admin.email.config');
        Route::get('email/group','Admin\EmailController@group')->name('admin.email.group');
        Route::post('email/group','Admin\EmailController@groupmailsend')->name('admin.email.groupmailsend');
        //---------------Email Manage-------------------
    });


    Route::group(['middleware' => 'permissions:newsLetter'], function () {

        //---------------Subscriber----------------------
        Route::get('/subscriber/datatables','Admin\SubscriberController@datatables')->name('admin.subscriber.datatables');
        Route::get('/subscriber','Admin\SubscriberController@index')->name('admin.subscriber.index');
        Route::get('/subscriber/download','Admin\SubscriberController@download')->name('admin.subscriber.download');
        Route::get('/send-mail','Admin\SubscriberController@email')->name('admin.subscriber.email');
        Route::post('/send-mail','Admin\SubscriberController@sendemail')->name('admin.subscriber.sendemail');
        //---------------Subscriber----------------------
    });


    Route::group(['middleware' => 'permissions:role_management'], function () {

        //----------------Role Management-----------------
        Route::get('/role/datatables','Admin\RoleController@datatables')->name('admin.role.datatables');
        Route::get('/role','Admin\RoleController@index')->name('admin.role.index');
        Route::get('/role/create','Admin\RoleController@create')->name('admin.role.create');
        Route::post('/role','Admin\RoleController@store')->name('admin.role.store');
        Route::get('/role/edit/{id}','Admin\RoleController@edit')->name('admin.role.edit');
        Route::post('/role/update/{id}','Admin\RoleController@update')->name('admin.role.update');
        Route::get('/role/update/{id}','Admin\RoleController@delete')->name('admin.role.delete');
        //----------------Role Management-----------------
    });


    Route::group(['middleware' => 'permissions:user_management'], function () {
        //----------------Staff Management----------------
        Route::get('/user/datatables','Admin\StaffController@datatables')->name('admin.staff.datatables');
        Route::get('/user','Admin\StaffController@index')->name('admin.staff.index');
        Route::get('/user/create','Admin\StaffController@create')->name('admin.staff.create');
        Route::post('/user','Admin\StaffController@store')->name('admin.staff.store');
        Route::get('/user/edit/{id}','Admin\StaffController@edit')->name('admin.staff.edit');
        Route::post('/user/update/{id}','Admin\StaffController@update')->name('admin.staff.update');
        Route::get('/user/delete/{id}','Admin\StaffController@delete')->name('admin.staff.delete');
        //----------------Staff Management----------------
    });

    Route::group(['middleware' => 'permissions:administration_management'], function () {
        //----------------Staff Management----------------
        Route::get('/administator/datatables','Admin\AdministerController@datatables')->name('admin.administator.datatables');
        Route::get('/administator','Admin\AdministerController@index')->name('admin.administator.index');
        Route::get('/administator/create','Admin\AdministerController@create')->name('admin.administator.create');
        Route::post('/administator/store','Admin\AdministerController@store')->name('admin.administator.store');
        Route::get('/administator/edit/{id}','Admin\AdministerController@edit')->name('admin.administator.edit');
        Route::post('/administator/update/{id}','Admin\AdministerController@update')->name('admin.administator.update');
        Route::get('/administator/delete/{id}','Admin\AdministerController@delete')->name('admin.administator.delete');
        //----------------Staff Management----------------
    });





    Route::group(['middleware' => 'permissions:font_option'], function () {
        Route::get('/fonts/datatables','Admin\FontController@datatables')->name('admin.fonts.datatables');
        Route::get('/fonts','Admin\FontController@index')->name('fonts.index');
        Route::get('/fonts/status/{id}', 'Admin\FontController@status')->name('admin.fonts.status');
    });

    Route::group(['middleware' => 'permissions:cache_management'], function () {
        //----------------Cache Management-----------------
        Route::get('/cache','Admin\CacheController@clear')->name('admin.cache.clear');
        //----------------Cache Management-----------------
    });

    Route::get('/logout','Admin\DashboardController@logout')->name('admin.logout');
    Route::get('/dashboard','Admin\DashboardController@index')->name('admin.dashboard');

    Route::get('/impersonate/admin/{id}', 'Admin\ImpersonationController@loginAsAdmin')->name('admin.impersonate.admin');
    Route::get('/impersonate/user/{id}', 'Admin\ImpersonationController@loginAsUser')->name('admin.impersonate.user');

    Route::get('/profile', 'Admin\DashboardController@profile')->name('admin.profile');
    Route::post('/profile', 'Admin\DashboardController@profileUpdate')->name('admin.profile.update');
    Route::get('/password', 'Admin\DashboardController@passwordreset')->name('admin.password');
    Route::post('/password', 'Admin\DashboardController@changepass')->name('admin.password.update');

    Route::get('/check/movescript', 'Admin\DashboardController@movescript')->name('admin-move-script');
    Route::get('/generate/backup', 'Admin\DashboardController@generate_bkup')->name('admin-generate-backup');
    Route::get('/clear/backup', 'Admin\DashboardController@clear_bkup')->name('admin-clear-backup');


});

Route::prefix('user')->group(function() {
    Route::get('/dashboard','User\DashboardController@index')->name('user.dashboard');
    Route::get('/profile', 'User\DashboardController@profile')->name('user.profile');
    Route::post('/profile', 'User\DashboardController@profileUpdate')->name('user.profile.update');
    Route::get('/password', 'User\DashboardController@passwordreset')->name('user.password');
    Route::post('/password', 'User\DashboardController@changepass')->name('user.password.update');
    Route::get('/logout','User\DashboardController@logout')->name('user.logout');

    //----------------Cache Management-----------------
    Route::get('/cache','User\CacheController@clear')->name('user.cache.clear');
    //----------------Cache Management-----------------
});

// ============================================================
// NGO MANAGEMENT SYSTEM ROUTES
// ============================================================
require __DIR__.'/ngo.php';
require __DIR__.'/staff.php';
require __DIR__.'/customer.php';

// Frontend + mobile public site disabled — all public visits go to admin login
Route::get('/', function () {
    return redirect()->route('admin.loginForm');
});

Route::fallback(function () {
    return redirect()->route('admin.loginForm');
});



