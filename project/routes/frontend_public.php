<?php

use App\Http\Controllers\Front\FollowController;
use App\Http\Controllers\Front\ForgotController;
use App\Http\Controllers\Front\FrontendController;
use App\Http\Controllers\Front\LoginController;
use App\Http\Controllers\Front\PollVoteController;
use App\Http\Controllers\Front\PostController;
use App\Http\Controllers\Front\RegisterController;
use App\Http\Controllers\Front\SocialRegisterController;
use App\Http\Controllers\Front\SubscriberController;
use Illuminate\Support\Facades\Route;

return function (string $namePrefix = ''): void {
    Route::get('/dynamic/theme-colors.css', function () {
        $gs = \App\Models\GeneralSettings::find(1);

        return response()
            ->view('frontend.partials.dynamic-theme-colors', ['gs' => $gs, 'raw' => true])
            ->header('Content-Type', 'text/css; charset=UTF-8')
            ->header('Cache-Control', 'public, max-age=300');
    })->name($namePrefix.'front.theme-colors.css');

    Route::get('/', [FrontendController::class, 'index'])->name($namePrefix.'frontend.index')->middleware('cache.home');

    Route::post('the/genius/ocean/2441139', [FrontendController::class, 'subscription']);
    Route::get('finalize', [FrontendController::class, 'finalize']);

    Route::post('/subscribers', [SubscriberController::class, 'store'])->name($namePrefix.'front.subscribers.store');
    Route::get('/load-more', [FrontendController::class, 'loadMore'])->name($namePrefix.'frontend.loadMore');

    Route::get('/follower', [FrontendController::class, 'follower'])->name($namePrefix.'front.follower');
    Route::get('/follower/create/{id}', [FollowController::class, 'followerCreate'])->name($namePrefix.'front.followerCreate');
    Route::get('/follower/{admin}', [FollowController::class, 'following'])->name($namePrefix.'front.following');

    Route::get('/contact/refresh_code', [FrontendController::class, 'refresh_code']);
    Route::get('/log-reg', [RegisterController::class, 'LogReg'])->name($namePrefix.'front.LogReg');

    Route::post('/register', [RegisterController::class, 'register'])->name($namePrefix.'front.register');
    Route::get('/register/verify/{token}', [RegisterController::class, 'token'])->name($namePrefix.'user.register.token');
    Route::post('/login', [LoginController::class, 'login'])->name($namePrefix.'front.login');
    Route::get('/logout', [LoginController::class, 'logout'])->name($namePrefix.'front.logout');

    Route::get('/forgot', [ForgotController::class, 'showforgotform'])->name($namePrefix.'front.forgot');
    Route::post('/forgot', [ForgotController::class, 'forgot'])->name($namePrefix.'front.forgot.submit');

    Route::get('auth/{provider}', [SocialRegisterController::class, 'redirectToProvider'])->name($namePrefix.'social.provider');
    Route::get('auth/{provider}/callback', [SocialRegisterController::class, 'handleProviderCallback']);

    Route::get('/dynamic/page/{slug}', [FrontendController::class, 'page'])->name($namePrefix.'dynamic.page');
    Route::get('/change/language/{id}', [FrontendController::class, 'language'])->name($namePrefix.'front.language');
};
