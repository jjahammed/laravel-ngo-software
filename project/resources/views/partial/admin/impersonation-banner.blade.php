@if(session('impersonator_admin_id') && session('impersonating_as') === 'admin')
<div class="impersonation-banner impersonation-banner--admin">
    <div class="impersonation-banner__inner">
        <span>
            <i class="fas fa-user-secret"></i>
            {{ __('You are logged in as') }}: <strong>{{ Auth::guard('admin')->user()->name }}</strong>
            ({{ Auth::guard('admin')->user()->email }})
        </span>
        <a href="{{ route('admin.impersonate.leave') }}" class="impersonation-banner__btn">
            <i class="fas fa-undo"></i> {{ __('Return to Super Admin') }}
        </a>
    </div>
</div>
@endif
