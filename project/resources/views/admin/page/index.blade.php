@extends('layouts.admin')

@section('styles')
@include('admin.page.partials.page-pro-styles')
@endsection

@section('content')
@php
    $pageCount = \App\Models\Page::count();
@endphp

<input type="hidden" id="headerdata" value="{{ __('Page') }}">

<div class="content-area pg-page">
    <div class="mr-breadcrumb">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="heading">পেজ ব্যবস্থাপনা</h4>
                <ul class="links">
                    <li><a href="{{ route('admin.dashboard') }}">ড্যাশবোর্ড</a></li>
                    <li><a href="{{ route('admin.page.index') }}">পেজ</a></li>
                </ul>
            </div>
        </div>
    </div>

    @include('includes.admin.form-success')
    @include('includes.admin.flash-message')

    <div class="pg-toolbar">
        <div>
            <h2 class="pg-toolbar__title">সব পেজ</h2>
            <p class="pg-toolbar__meta">মোট {{ $pageCount }} টি পেজ</p>
        </div>
        <a href="{{ route('admin.page.create') }}" class="pg-btn pg-btn--primary">
            <i class="fas fa-plus"></i> নতুন পেজ যোগ করুন
        </a>
    </div>

    <div class="pg-panel">
        <div class="pg-panel__head">
            <h3 class="pg-panel__title"><i class="fas fa-file-alt"></i> পেজ তালিকা</h3>
        </div>
        <div class="pg-panel__body">
            <div class="table-responsiv">
                <table id="geniustable" class="table table-hover dt-responsive pg-list-table" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>ভাষা</th>
                            <th>শিরোনাম</th>
                            <th>প্লেসমেন্ট</th>
                            <th>স্ট্যাটাস</th>
                            <th>কাজ</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade-scale pg-modal-pro" id="modal1" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="submit-loader"><img src="" alt=""></div>
            <div class="modal-header">
                <h5 class="modal-title">পেজ সম্পাদনা</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">বন্ধ করুন</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade-scale pg-delete-modal" id="confirm-delete" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header d-block text-center">
                <h4 class="modal-title d-inline-block">মুছে ফেলার নিশ্চিতকরণ</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <div class="pg-delete-icon"><i class="fas fa-trash-alt"></i></div>
                <p class="mb-1">আপনি এই পেজটি মুছে ফেলতে যাচ্ছেন।</p>
                <p class="text-muted mb-0">আপনি কি নিশ্চিত?</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-default" data-dismiss="modal">বাতিল</button>
                <a class="btn btn-danger btn-ok">হ্যাঁ, মুছুন</a>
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
        ajax: '{{ route('admin.page.datatables') }}',
        columns: [
            { data: 'language_id', name: 'language_id' },
            { data: 'title', name: 'title' },
            { data: 'placement', name: 'placement' },
            { data: 'status', name: 'status' },
            { data: 'action', searchable: false, orderable: false }
        ],
        language: {
            search: 'খুঁজুন:',
            lengthMenu: '_MENU_ টি দেখান',
            info: '_TOTAL_ টির মধ্যে _START_-_END_',
            paginate: { previous: 'আগে', next: 'পরে' },
            zeroRecords: 'কোনো পেজ পাওয়া যায়নি',
            processing: 'লোড হচ্ছে...'
        },
        drawCallback: function () {
            $('.select').niceSelect();
        }
    });

    $(document).on('click', '#geniustable .edit', function () {
        $('#modal1').find('.modal-title').html('পেজ সম্পাদনা');
    });
</script>
@endsection
