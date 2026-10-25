@extends('layouts.admin')

@section('styles')
@include('admin.administrator.partials.adm-pro-styles')
@include('admin.fonts.partials.font-pro-styles')
@endsection

@section('content')
<div class="content-area adm-pro">
    <div class="mr-breadcrumb">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="heading">ফন্ট অপশন</h4>
                <ul class="links">
                    <li><a href="{{ route('admin.dashboard') }}">ড্যাশবোর্ড</a></li>
                    <li><a href="{{ route('fonts.index') }}">ওয়েবসাইট ফন্ট</a></li>
                </ul>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="font-alert">{{ session('success') }}</div>
    @endif

    @include('includes.admin.form-error')
    @include('includes.admin.form-success')

    <div class="adm-hero">
        <div class="adm-hero__left">
            <div class="adm-hero__icon"><i class="fas fa-font"></i></div>
            <div class="adm-hero__text">
                <h1>ওয়েবসাইট ফন্ট নির্বাচন</h1>
                <p>সাইটে কোন ফন্ট দেখাবে তা এখান থেকে বেছে নিন। একটি ফন্টকে ডিফল্ট হিসেবে সেট করলে পুরো ওয়েবসাইটে সেটি প্রয়োগ হবে।</p>
            </div>
        </div>
    </div>

    <div class="adm-panel">
        <div class="adm-panel__head">
            <h3 class="adm-panel__title">
                <i class="fas fa-list"></i>
                উপলব্ধ ফন্ট তালিকা
            </h3>
        </div>
        <div class="adm-panel__body">
            <div class="table-responsiv px-3 pb-3">
                <table id="geniustable" class="table table-hover dt-responsive w-100" cellspacing="0">
                    <thead>
                        <tr>
                            <th>ফন্ট</th>
                            <th>স্ট্যাটাস</th>
                            <th>কাজ</th>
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
        ajax: '{{ route('admin.fonts.datatables') }}',
        columns: [
            { data: 'font_family', name: 'font_family' },
            { data: 'status', name: 'is_default', searchable: false, orderable: false },
            { data: 'action', searchable: false, orderable: false }
        ],
        language: {
            search: 'খুঁজুন:',
            lengthMenu: '_MENU_ টি দেখান',
            info: '_TOTAL_ টির মধ্যে _START_-_END_',
            paginate: { previous: 'আগে', next: 'পরে' },
            zeroRecords: 'কোনো ফন্ট পাওয়া যায়নি'
        }
    });
</script>
@endsection
