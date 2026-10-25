@extends('layouts.user')

@section('styles')
@include('admin.post.partials.post-list-pro-styles')
@endsection

@section('content')
<input type="hidden" id="headerdata" value="{{ __('POST') }}">
<input type="hidden" id="attribute_data" value="{{ __('ADD NEW ATTRIBUTE') }}">
@php $filterLanguages = \App\Models\Language::orderBy('id', 'desc')->get(); @endphp

<div class="content-area adm-pro">
    <div class="mr-breadcrumb">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="heading">{{ __('All Posts') }}</h4>
                <ul class="links">
                    <li><a href="{{ route('user.dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li><a href="{{ route('user.post.index') }}">{{ __('Posts') }}</a></li>
                </ul>
            </div>
        </div>
    </div>

    @include('includes.admin.form-success')
    @include('includes.admin.flash-message')

    <div class="adm-hero adm-hero--all">
        <div class="adm-hero__left">
            <div class="adm-hero__icon"><i class="fas fa-newspaper"></i></div>
            <div class="adm-hero__text">
                <h1>{{ __('All Posts') }}</h1>
                <p>{{ __('View and manage all your published content in one place.') }}</p>
            </div>
        </div>
        <a href="{{ route('user.post.format') }}" class="adm-add-btn">
            <i class="fas fa-plus"></i> {{ __('Add Post') }}
        </a>
    </div>

    <div class="pl-filters">
        <div class="pl-filter">
            <label>{{ __('Language') }}</label>
            <select id="filter_lang" class="pl-filter__select">
                @foreach ($filterLanguages as $language)
                    <option data-href="{{ route('user.post.datatables') }}?lang={{ $language->id }}" value="{{ $language->id }}" {{ $language->is_default == 1 ? 'selected' : '' }}>{{ $language->language }}</option>
                @endforeach
            </select>
        </div>
        <div class="pl-filter">
            <label>{{ __('Category') }}</label>
            <select id="category_id" class="pl-filter__select"></select>
        </div>
    </div>

    <div class="adm-panel">
        <div class="adm-panel__head">
            <h3 class="adm-panel__title"><i class="fas fa-list"></i> {{ __('Post List') }}</h3>
        </div>
        <div class="adm-panel__body">
            <div class="table-responsiv px-3 pb-3 pl-post-table-wrap">
                <table id="geniustable" class="table table-hover w-100 pl-post-table" cellspacing="0">
                    <thead>
                        <tr>
                            <th>{{ __('Image') }}</th>
                            <th>{{ __('Title') }}</th>
                            <th>{{ __('Category') }}</th>
                            <th>{{ __('Language') }}</th>
                            <th>{{ __('Post Type') }}</th>
                            <th>{{ __('Post Status') }}</th>
                            <th>{{ __('Created At') }}</th>
                            <th>{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade-scale" id="modal1" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="submit-loader"><img src="" alt=""></div>
            <div class="modal-header">
                <h5 class="modal-title"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('Close') }}</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade-scale" id="confirm-delete-option" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header d-block text-center">
                <h4 class="modal-title d-inline-block">{{ __('Confirm Delete') }}</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <p class="text-center">{{ __('You are trying to delete post.') }}</p>
                <p class="text-center">{{ __('Do you want to proceed?') }}</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-default" data-dismiss="modal">{{ __('Cancel') }}</button>
                <a class="btn btn-danger bulk-delete">{{ __('Delete') }}</a>
            </div>
        </div>
    </div>
</div>

<div class="modal fade-scale" id="confirm-delete" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header d-block text-center">
                <h4 class="modal-title d-inline-block">{{ __('Confirm Delete') }}</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <p class="text-center">{{ __('You are trying to delete post.') }}</p>
                <p class="text-center">{{ __('Do you want to proceed?') }}</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-default" data-dismiss="modal">{{ __('Cancel') }}</button>
                <a class="btn btn-danger btn-ok">{{ __('Delete') }}</a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script type="text/javascript">
"use strict";
var table = $('#geniustable').DataTable({
    ordering: false,
    processing: true,
    serverSide: true,
    ajax: '{{ route('user.post.datatables') }}',
    columns: [
        {data: 'image_big', name: 'image_big'},
        {data: 'title', name: 'title'},
        {data: 'category_id', name: 'category_id'},
        {data: 'language_id', name: 'language_id'},
        {data: 'post_type', name: 'post_type'},
        {data: 'is_approve', name: 'is_approve'},
        {data: 'created_at', name: 'created_at'},
        {data: 'action', searchable: false, orderable: false}
    ],
    language: { processing: '<img src="{{ asset('assets/images/'.$gs->admin_loader) }}">' },
    drawCallback: function () { $('.select').niceSelect(); }
});
</script>
<script src="{{ asset('assets/admin/js/post.js') }}"></script>
<script src="{{ asset('assets/admin/js/bulk.js') }}"></script>
@endsection
