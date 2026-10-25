@if(session('impersonator_admin_id') && session('impersonating_as') === 'user')
<div class="impersonation-banner">
    <div class="impersonation-banner__inner">
        <span>
            <i class="fas fa-user-secret"></i>
            {{ __('You are logged in as user') }}: <strong>{{ auth()->user()->name }}</strong>
            ({{ auth()->user()->email }})
        </span>
        <a href="{{ route('admin.impersonate.leave') }}" class="impersonation-banner__btn">
            <i class="fas fa-undo"></i> {{ __('Return to Super Admin') }}
        </a>
    </div>
</div>
@endif
