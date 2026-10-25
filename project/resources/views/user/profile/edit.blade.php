@extends('layouts.user')

@section('content')
<div class="content-area adm-pro pf-page">
    <div class="mr-breadcrumb">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="heading">{{ __('Edit Profile') }}</h4>
                <ul class="links">
                    <li><a href="{{ route('user.dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li><a href="{{ route('user.profile') }}">{{ __('Edit Profile') }}</a></li>
                </ul>
            </div>
        </div>
    </div>

    @include('includes.admin.form-both')
    <div class="gocover" style="background: url({{ asset('assets/images/'.$gs->admin_loader) }}) no-repeat scroll center center rgba(45, 45, 45, 0.5);"></div>

    <div class="add-product-content">
        <div class="row justify-content-center">
            <div class="col-xl-8 col-lg-10">
                <div class="product-description pf-card">
                    <div class="pf-card__head">
                        <h5 class="pf-card__title">{{ __('Profile Information') }}</h5>
                    </div>
                    <div class="body-area">
                        <form id="geniusform" action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="row mb-4">
                                <div class="col-lg-12">
                                    <div class="left-area">
                                        <h4 class="heading">{{ __('Current Profile Image') }}</h4>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="img-upload">
                                        <div id="image-preview" class="img-preview" style="background: url({{ $data->photo ? asset('assets/images/admin/'.$data->photo) : asset('assets/images/noimage.png') }});">
                                            <label for="image-upload" class="img-label" id="image-label"><i class="icofont-upload-alt"></i>{{ __('Upload Image') }}</label>
                                            <input type="file" name="photo" class="img-upload" id="image-upload">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="left-area"><h4 class="heading">{{ __('Name') }} *</h4></div>
                                </div>
                                <div class="col-lg-12">
                                    <input type="text" class="input-field" name="name" placeholder="{{ __('User Name') }}" required value="{{ $data->name }}">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="left-area"><h4 class="heading">{{ __('Email') }} *</h4></div>
                                </div>
                                <div class="col-lg-12">
                                    <input type="email" class="input-field" name="email" placeholder="{{ __('Email Address') }}" required value="{{ $data->email }}">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="left-area"><h4 class="heading">{{ __('Phone') }} *</h4></div>
                                </div>
                                <div class="col-lg-12">
                                    <input type="text" class="input-field" name="phone" placeholder="{{ __('Phone Number') }}" required value="{{ $data->phone }}">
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
