@extends('layouts.admin')

@section('styles')
@include('admin.administrator.partials.adm-pro-styles')
@include('admin.subscriber.partials.newsletter-pro-styles')
@endsection

@section('content')
@php
    $subscriberCount = $subscriberCount ?? \App\Models\Subscriber::count();
@endphp

<div class="content-area adm-pro">
    <div class="mr-breadcrumb">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="heading">নিউজলেটার</h4>
                <ul class="links">
                    <li><a href="{{ route('admin.dashboard') }}">ড্যাশবোর্ড</a></li>
                    <li><a href="{{ route('admin.subscriber.index') }}">সাবস্ক্রাইবার তালিকা</a></li>
                </ul>
            </div>
        </div>
    </div>

    @include('includes.admin.form-error')
    @include('includes.admin.form-success')

    <div class="adm-hero adm-hero--newsletter">
        <div class="adm-hero__left">
            <div class="adm-hero__icon"><i class="fas fa-envelope"></i></div>
            <div class="adm-hero__text">
                <h1>নিউজলেটার সাবস্ক্রাইবার</h1>
                <p>ওয়েবসাইটে নিউজলেটারে সাবস্ক্রাইব করা সব ইমেইলের তালিকা। CSV ডাউনলোড করুন বা সবাইকে ইমেইল পাঠান।</p>
            </div>
        </div>
        <div style="display:flex;gap:10px;flex-wrap:wrap;">
            <a href="{{ route('admin.subscriber.email') }}" class="adm-add-btn">
                <i class="fas fa-paper-plane"></i> ইমেইল পাঠান
            </a>
            <a href="{{ route('admin.subscriber.download') }}" class="adm-add-btn adm-download-btn">
                <i class="fas fa-download"></i> CSV ডাউনলোড
            </a>
        </div>
    </div>

    <div class="adm-panel">
        <div class="adm-panel__head">
            <h3 class="adm-panel__title">
                <i class="fas fa-users"></i>
                সাবস্ক্রাইবার তালিকা
                <span style="font-weight:600;color:#64748b;font-size:0.82rem;margin-left:8px;">(মোট {{ $subscriberCount }} জন)</span>
            </h3>
        </div>
        <div class="adm-panel__body">
            <div class="table-responsiv px-3 pb-3">
                <table id="geniustable" class="table table-hover dt-responsive w-100" cellspacing="0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>ইমেইল</th>
                        </tr>
                    </thead>
                </table>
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
        ajax: '{{ route('admin.subscriber.datatables') }}',
        columns: [
            { data: 'id', name: 'id' },
            { data: 'email', name: 'email' }
        ],
        language: {
            search: 'খুঁজুন:',
            lengthMenu: '_MENU_ টি দেখান',
            info: '_TOTAL_ টির মধ্যে _START_-_END_',
            paginate: { previous: 'আগে', next: 'পরে' },
            zeroRecords: 'কোনো সাবস্ক্রাইবার নেই'
        }
    });
</script>
@endsection
