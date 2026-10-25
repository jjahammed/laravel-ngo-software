@extends('layouts.admin')

@section('styles')
@include('admin.page.partials.page-pro-styles')
@endsection

@section('content')
<div class="content-area pg-page">
    <div class="mr-breadcrumb">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="heading">নতুন পেজ</h4>
                <ul class="links">
                    <li><a href="{{ route('admin.dashboard') }}">ড্যাশবোর্ড</a></li>
                    <li><a href="{{ route('admin.page.index') }}">পেজ</a></li>
                    <li>নতুন যোগ</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-xl-8 col-lg-9">
            <div class="pg-form-card">
                <div class="pg-form-card__head">
                    <h3 class="pg-form-card__title">পেজের তথ্য</h3>
                </div>
                <div class="pg-form-card__body">
                    @include('includes.admin.form-error')
                    @include('includes.admin.form-success')

                    <div class="gocover" style="background: url({{ asset('assets/images/'.$gs->admin_loader) }}) no-repeat scroll center center rgba(45, 45, 45, 0.5);"></div>

                    <form id="pageCreateForm" class="pg-form" action="{{ route('admin.page.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @include('admin.page.partials.page-form-fields', ['languages' => $languages])

                        <div class="pg-form-actions">
                            <button class="pg-btn pg-btn--save pageCreateSubmit-btn" type="submit">
                                <i class="fas fa-check"></i> পেজ সংরক্ষণ করুন
                            </button>
                            <a href="{{ route('admin.page.index') }}" class="pg-btn pg-btn--ghost">
                                <i class="fas fa-arrow-left"></i> তালিকায় ফিরুন
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('assets/admin/js/page.js') }}"></script>
<script>
(function ($) {
    'use strict';

    var elements = document.getElementsByClassName('nic-edit');
    for (var i = 0; i < elements.length; i++) {
        if (typeof nicEditors !== 'undefined') {
            nicEditors.editors.push(new nicEditor().panelInstance(elements[i]));
        }
    }

    if (typeof nicEditors !== 'undefined') {
        $('.nicEdit-panelContain').parent().width('100%');
    }

    $('#pageCreateForm').on('submit', function (e) {
        e.preventDefault();

        if (typeof disablekey === 'function') {
            disablekey();
        }

        $('.gocover').show();

        $.ajax({
            method: 'POST',
            url: $(this).prop('action'),
            data: new FormData(this),
            dataType: 'json',
            contentType: false,
            cache: false,
            processData: false,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            success: function (data) {
                if (data && data.errors) {
                    $('.alert-success').hide();
                    $('.alert-danger').show();
                    $('.alert-danger ul').html('');

                    $.each(data.errors, function (key, value) {
                        $('.alert-danger ul').append('<li>' + value + '</li>');
                    });

                    $('.pageCreateSubmit-btn').prop('disabled', false);
                    return;
                }

                window.location.href = @json(route('admin.page.index'));
            },
            error: function (xhr) {
                var data = xhr.responseJSON;

                if (data && data.errors) {
                    $('.alert-success').hide();
                    $('.alert-danger').show();
                    $('.alert-danger ul').html('');

                    $.each(data.errors, function (key, value) {
                        $('.alert-danger ul').append('<li>' + value + '</li>');
                    });
                }

                $('.pageCreateSubmit-btn').prop('disabled', false);
            },
            complete: function () {
                $('.gocover').hide();

                if (typeof enablekey === 'function') {
                    enablekey();
                }
            }
        });
    });
})(jQuery);
</script>
@endsection
