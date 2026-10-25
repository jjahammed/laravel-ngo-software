@extends('layouts.admin')

@section('styles')
@include('admin.administrator.partials.adm-pro-styles')
@include('admin.role.partials.role-pro-styles')
@endsection

@section('content')
<input type="hidden" id="headerdata" value="রোল">

<div class="content-area adm-pro">
    <div class="mr-breadcrumb">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="heading">রোল ও অধিকার</h4>
                <ul class="links">
                    <li><a href="{{ route('admin.dashboard') }}">ড্যাশবোর্ড</a></li>
                    <li><a href="{{ route('admin.role.index') }}">রোল তালিকা</a></li>
                </ul>
            </div>
        </div>
    </div>

    @include('includes.admin.form-error')
    @include('includes.admin.form-success')

    <div class="adm-hero">
        <div class="adm-hero__left">
            <div class="adm-hero__icon"><i class="fas fa-user-tag"></i></div>
            <div class="adm-hero__text">
                <h1>রোল ম্যানেজ করুন</h1>
                <p>প্রতিটি রোলে কোন কোন মডিউলে অ্যাক্সেস থাকবে তা এখান থেকে নির্ধারণ করুন। নতুন রোল তৈরি করুন বা বিদ্যমান রোল সম্পাদনা করুন।</p>
            </div>
        </div>
        <a href="{{ route('admin.role.create') }}" class="adm-add-btn">
            <i class="fas fa-plus"></i> নতুন রোল যোগ করুন
        </a>
    </div>

    <div class="adm-panel">
        <div class="adm-panel__head">
            <h3 class="adm-panel__title">
                <i class="fas fa-list"></i>
                সব রোলের তালিকা
            </h3>
        </div>
        <div class="adm-panel__body">
            <div class="table-responsiv px-3 pb-3">
                <table id="geniustable" class="table table-hover dt-responsive w-100" cellspacing="0">
                    <thead>
                        <tr>
                            <th>রোলের নাম</th>
                            <th>অধিকারসমূহ</th>
                            <th>কাজ</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade-scale adm-pro" id="confirm-delete" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header d-block text-center">
                <h4 class="modal-title d-inline-block">মুছে ফেলার নিশ্চিতকরণ</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <div class="adm-delete-icon"><i class="fas fa-trash-alt"></i></div>
                <p class="mb-1">আপনি এই রোলটি মুছে ফেলতে যাচ্ছেন।</p>
                <p class="text-muted mb-0">আপনি কি নিশ্চিত?</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-default" data-dismiss="modal">না, বাতিল</button>
                <a class="btn btn-danger btn-ok">হ্যাঁ, মুছুন</a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script type="text/javascript">
    $('#geniustable').DataTable({
        ordering: false,
        processing: true,
        serverSide: true,
        ajax: '{{ route('admin.role.datatables') }}',
        columns: [
            { data: 'name', name: 'name' },
            { data: 'section', name: 'section', orderable: false },
            { data: 'action', searchable: false, orderable: false }
        ],
        language: {
            search: 'খুঁজুন:',
            lengthMenu: '_MENU_ টি দেখান',
            info: '_TOTAL_ টির মধ্যে _START_-_END_',
            paginate: { previous: 'আগে', next: 'পরে' },
            zeroRecords: 'কোনো রোল পাওয়া যায়নি'
        }
    });
</script>
@endsection
