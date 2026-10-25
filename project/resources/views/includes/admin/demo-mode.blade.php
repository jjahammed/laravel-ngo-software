@if(\App\Support\DemoMode::enabled())
<style>
    body.demo-mode-active { padding-top: 0; }
    .demo-mode-banner {
        position: sticky;
        top: 0;
        z-index: 99999;
        background: linear-gradient(90deg, #b45309 0%, #d97706 100%);
        color: #fff;
        text-align: center;
        padding: 10px 16px;
        font-size: 14px;
        font-weight: 600;
        letter-spacing: 0.02em;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    }
    body.demo-mode-active .demo-mode-banner i { margin-right: 8px; }
    body.demo-mode-active .demo-mode-disabled,
    body.demo-mode-active .add-btn,
    body.demo-mode-active .delete,
    body.demo-mode-active #add-data,
    body.demo-mode-active .addProductSubmit-btn,
    body.demo-mode-active button[type="submit"],
    body.demo-mode-active input[type="submit"],
    body.demo-mode-active .btn-ok,
    body.demo-mode-active .submit-btn,
    body.demo-mode-active .action-btn-danger,
    body.demo-mode-active a[data-demo-block="1"],
    body.demo-mode-active [data-demo-strict-block="1"] {
        opacity: 0.55 !important;
        cursor: not-allowed !important;
    }
    body.demo-mode-active form[data-demo-readonly="1"] input:not([type="hidden"]),
    body.demo-mode-active form[data-demo-readonly="1"] textarea,
    body.demo-mode-active form[data-demo-readonly="1"] select {
        pointer-events: none !important;
        background-color: #f8f9fa !important;
    }
    #demoModeModal .modal-header {
        background: linear-gradient(135deg, #b45309, #d97706);
        color: #fff !important;
        border-bottom: 0;
        padding: 18px 22px;
    }
    #demoModeModal .modal-header .modal-title,
    #demoModeModal .modal-header .modal-title i {
        color: #fff !important;
    }
    #demoModeModal .modal-header .close {
        color: #fff;
        opacity: 0.9;
        text-shadow: none;
    }
    #demoModeModal .modal-body {
        padding: 24px 22px;
        font-size: 15px;
        line-height: 1.65;
        color: #334155;
    }
    #demoModeModal .modal-body .demo-mode-popup-icon {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: #fff7ed;
        color: #d97706;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin: 0 auto 16px;
    }
    #demoModeModal .modal-footer {
        border-top: 1px solid #f1f5f9;
        padding: 14px 22px 18px;
    }
    #demoModeModal .demo-mode-popup-btn {
        background: linear-gradient(135deg, #b45309, #d97706);
        border: none;
        color: #fff;
        font-weight: 700;
        padding: 10px 28px;
        border-radius: 8px;
    }
    #demoModeModal .demo-mode-popup-btn:hover { color: #fff; opacity: 0.92; }
</style>
<div class="demo-mode-banner" role="status">
    <i class="fas fa-eye"></i>
    {{ \App\Support\DemoMode::message() }}
</div>
<div class="modal fade" id="demoModeModal" tabindex="-1" role="dialog" aria-labelledby="demoModeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold" id="demoModeModalLabel">
                    <i class="fas fa-exclamation-triangle mr-2"></i>{{ config('demo.popup_title') }}
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <div class="demo-mode-popup-icon"><i class="fas fa-ban"></i></div>
                <p class="mb-0" id="demoModeModalMessage">{{ config('demo.popup_message') }}</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn demo-mode-popup-btn" data-dismiss="modal">বুঝেছি</button>
            </div>
        </div>
    </div>
</div>
<script>
    window.DEMO_MODE = true;
    window.DEMO_MODE_MESSAGE = @json(\App\Support\DemoMode::message());
    window.DEMO_MODE_POPUP_TITLE = @json(config('demo.popup_title'));
    window.DEMO_MODE_POPUP_MESSAGE = @json(config('demo.popup_message'));
</script>
@endif
