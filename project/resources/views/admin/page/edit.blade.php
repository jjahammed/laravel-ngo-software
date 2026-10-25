@extends('layouts.load')

@section('styles')
@include('admin.page.partials.page-pro-styles')
@endsection

@section('content')
<div class="pg-form">
    @include('includes.admin.form-error')
    @include('includes.admin.form-success')

    <div class="gocover" style="background: url({{ asset('assets/images/'.$gs->admin_loader) }}) no-repeat scroll center center rgba(45, 45, 45, 0.5);"></div>

    <form id="geniusformdataedit" class="pg-form" action="{{ route('admin.page.update', $data->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.page.partials.page-form-fields', ['languages' => $languages, 'item' => $data])

        <div class="pg-form-actions">
            <button class="pg-btn pg-btn--save addProductSubmit-btn" type="submit">
                <i class="fas fa-check"></i> আপডেট করুন
            </button>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script src="{{ asset('assets/admin/js/page.js') }}"></script>
@endsection
