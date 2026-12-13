@if (config('turnstile.sitekey') && config('turnstile.secret'))
    <div>
        @once
            <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
        @endonce
        <div class="cf-turnstile"
            data-sitekey="{{ config('turnstile.sitekey') }}"
            data-theme="light"
            @if (!empty($action)) data-action="{{ $action }}" @endif></div>
        @error('cf-turnstile-response')
            <p class="mui-error" role="alert">{{ $message }}</p>
        @enderror
    </div>
@endif
