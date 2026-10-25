@if(session('cache_cleared_success'))
<style>
#cacheClearedModal .modal-content {
    border: 0;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 24px 60px rgba(15, 23, 42, 0.18);
}
#cacheClearedModal .modal-header {
    border: 0;
    padding: 28px 28px 0;
    background: linear-gradient(180deg, #ecfdf5 0%, #fff 55%);
    text-align: center;
    display: block;
}
#cacheClearedModal .modal-icon {
    width: 72px;
    height: 72px;
    margin: 0 auto 16px;
    border-radius: 50%;
    background: linear-gradient(135deg, #d1fae5, #a7f3d0);
    color: #059669;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    box-shadow: 0 0 0 8px rgba(16, 185, 129, 0.12);
}
#cacheClearedModal .modal-title {
    font-size: 1.35rem;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 8px;
}
#cacheClearedModal .modal-subtitle {
    font-size: 0.92rem;
    color: #64748b;
    margin: 0;
    line-height: 1.6;
}
#cacheClearedModal .modal-body {
    padding: 22px 28px 8px;
}
#cacheClearedModal .cache-list {
    list-style: none;
    margin: 0;
    padding: 0;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    overflow: hidden;
}
#cacheClearedModal .cache-list li {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    font-size: 0.88rem;
    color: #334155;
    border-bottom: 1px solid #f1f5f9;
    background: #fff;
}
#cacheClearedModal .cache-list li:last-child { border-bottom: 0; }
#cacheClearedModal .cache-list li i {
    width: 28px;
    height: 28px;
    border-radius: 8px;
    background: #ecfdf5;
    color: #059669;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
#cacheClearedModal .modal-footer {
    border: 0;
    padding: 18px 28px 28px;
    justify-content: center;
}
#cacheClearedModal .btn-ok {
    min-width: 140px;
    border: 0;
    border-radius: 10px;
    padding: 11px 24px;
    font-weight: 700;
    color: #fff;
    background: linear-gradient(135deg, #059669, #047857);
    box-shadow: 0 8px 20px rgba(5, 150, 105, 0.25);
}
#cacheClearedModal .cache-time {
    text-align: center;
    font-size: 0.78rem;
    color: #94a3b8;
    margin-top: 14px;
}
</style>

<div class="modal fade" id="cacheClearedModal" tabindex="-1" role="dialog" aria-labelledby="cacheClearedTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-icon"><i class="fas fa-check"></i></div>
                <h5 class="modal-title" id="cacheClearedTitle">{{ __('Cache Cleared Successfully') }}</h5>
                <p class="modal-subtitle">{{ __('All application caches have been refreshed successfully.') }}</p>
            </div>
            <div class="modal-body">
                <ul class="cache-list">
                    @foreach((array) session('cache_cleared_items', []) as $item)
                        <li><i class="fas fa-check"></i> {{ $item }}</li>
                    @endforeach
                </ul>
                @if(session('cache_cleared_at'))
                    <div class="cache-time">{{ __('Cleared at') }}: {{ session('cache_cleared_at') }}</div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-ok" data-dismiss="modal">{{ __('OK') }}</button>
            </div>
        </div>
    </div>
</div>
@endif
