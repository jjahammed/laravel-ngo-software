@extends('layouts.user')

@section('content')
<div class="content-area adm-pro pf-page">
    <div class="mr-breadcrumb">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="heading">{{ __('Change Password') }}</h4>
                <ul class="links">
                    <li><a href="{{ route('user.dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li><a href="{{ route('user.password') }}">{{ __('Change Password') }}</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="add-product-content">
        <div class="row justify-content-center">
            <div class="col-xl-8 col-lg-10">
                <div class="product-description pf-card">
                    <div class="pf-card__head">
                        <h5 class="pf-card__title">{{ __('Update Password') }}</h5>
                    </div>
                    <div class="body-area">
                        @include('includes.admin.form-error')
                        @include('includes.admin.form-success')
                        <div class="gocover" style="background: url({{ asset('assets/images/'.$gs->admin_loader) }}) no-repeat scroll center center rgba(45, 45, 45, 0.5);"></div>

                        <form id="geniusform" action="{{ route('user.password.update') }}" method="POST">
                            @csrf

                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="left-area"><h4 class="heading">{{ __('Current Password') }} *</h4></div>
                                </div>
                                <div class="col-lg-12">
                                    <input type="password" class="input-field" name="cpass" placeholder="{{ __('Enter Current Password') }}" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="left-area"><h4 class="heading">{{ __('New Password') }} *</h4></div>
                                </div>
                                <div class="col-lg-12">
                                    <input type="password" class="input-field" name="newpass" placeholder="{{ __('Enter New Password') }}" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="left-area"><h4 class="heading">{{ __('Re-Type New Password') }} *</h4></div>
                                </div>
                                <div class="col-lg-12">
                                    <input type="password" class="input-field" name="renewpass" placeholder="{{ __('Re-Type New Password') }}" required>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-lg-12">
                                    <button class="addProductSubmit-btn pf-submit-btn" type="submit">{{ __('Save') }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
