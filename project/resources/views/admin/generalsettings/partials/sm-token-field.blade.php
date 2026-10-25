@php
    $hasSaved = !empty($masked);
    $fieldId = 'token-' . md5($name);
    $placeholderText = $placeholder ?? __('Paste your access token here');
@endphp

<div class="sm-token-field">
    <div class="sm-token-field__label-row">
        <label for="{{ $fieldId }}">{{ $label }}</label>
        @if ($hasSaved)
            <span class="sm-token-field__status"><i class="fas fa-check-circle"></i> {{ __('Configured') }}</span>
        @endif
    </div>

    @if ($hasSaved)
        <div class="sm-token-saved" data-token-saved>
            <div class="sm-token-saved__icon"><i class="fas fa-key"></i></div>
            <div class="sm-token-saved__info">
                <strong>{{ __('Token saved securely') }}</strong>
                <code>{{ $masked }}</code>
            </div>
            <button type="button" class="sm-token-saved__replace" data-token-replace>
                <i class="fas fa-pen"></i> {{ __('Replace') }}
            </button>
        </div>
    @endif

    <div class="sm-token-input-box {{ $hasSaved ? 'is-hidden' : '' }}" data-token-input-wrap>
        <span class="sm-token-input-box__prefix"><i class="fas fa-lock"></i></span>
        <input type="password"
               id="{{ $fieldId }}"
               class="sm-token-input"
               name="{{ $name }}"
               value=""
               autocomplete="new-password"
               placeholder="{{ $placeholderText }}">
        <div class="sm-token-input-box__actions">
            <button type="button" class="sm-token-input-box__btn" data-token-toggle title="{{ __('Show / Hide') }}">
                <i class="fas fa-eye"></i>
            </button>
        </div>
    </div>

    @if (!empty($hint))
        <p class="sm-token-field__hint">{{ $hint }}</p>
    @endif
</div>
