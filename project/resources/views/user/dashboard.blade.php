@extends('layouts.user')

@section('content')
@php
    $user = auth()->user();
@endphp

<div class="content-area user-dashboard">
    <div class="ud-hero">
        <div class="ud-hero__left">
            <img
                src="{{ $user->photo ? asset('assets/images/admin/'.$user->photo) : asset('assets/images/noimage.png') }}"
                alt="{{ $user->name }}"
                class="ud-hero__avatar"
            >
            <div>
                <h1 class="ud-hero__title">{{ __('Welcome') }}, {{ $user->name }}!</h1>
                <p class="ud-hero__sub">{{ __('Manage your account from here.') }}</p>
            </div>
        </div>
        <div class="ud-hero__actions">
            <div class="ud-hero__date">
                <strong>{{ now()->format('d M, Y') }}</strong>
                {{ now()->format('l') }}
            </div>
        </div>
    </div>

    <div class="ud-quick">
        <div class="ud-quick__grid">
            <a href="{{ route('user.profile') }}" class="ud-quick__link">
                <i class="fas fa-user-cog"></i>
                {{ __('Edit Profile') }}
            </a>
            <a href="{{ route('user.password') }}" class="ud-quick__link">
                <i class="fas fa-key"></i>
                {{ __('Change Password') }}
            </a>
        </div>
    </div>
</div>
@endsection
