<section>
    <header>
        <h2 class="h5 mb-1">
            {{ __('Update Password') }}
        </h2>

        <p class="text-muted mb-0">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-4" autocomplete="off">
        @csrf
        @method('put')

        <div class="mb-3">
            <label for="update_password_current_password" class="form-label">{{ __('Current Password') }}</label>
            <div class="input-group">
                <input id="update_password_current_password" name="current_password" type="password" class="form-control @if($errors->updatePassword->has('current_password')) is-invalid @endif" autocomplete="new-password" data-password-input />
                <button type="button" class="btn btn-outline-secondary" data-password-toggle aria-label="{{ __('Show password') }}">
                    <span class="d-none" data-eye-open aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 16 16" fill="currentColor">
                            <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8m-8 4.5A4.5 4.5 0 1 1 8 3.5a4.5 4.5 0 0 1 0 9"/>
                            <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5"/>
                        </svg>
                    </span>
                    <span data-eye-closed aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 16 16" fill="currentColor">
                            <path d="M13.359 11.238C14.885 10.084 16 8 16 8s-3-5.5-8-5.5c-1.379 0-2.59.34-3.644.89z"/>
                            <path d="M11.297 9.176a3.5 3.5 0 0 0-4.473-4.473z"/>
                            <path d="m2.354 1.646 12 12-.708.708-1.55-1.55A8.7 8.7 0 0 1 8 13.5C3 13.5 0 8 0 8a16.9 16.9 0 0 1 3.249-3.943L1.646 2.354z"/>
                            <path d="M4.79 5.497A3.5 3.5 0 0 0 8.5 9.21z"/>
                        </svg>
                    </span>
                </button>
            </div>
            @if($errors->updatePassword->has('current_password'))
                <div class="invalid-feedback">{{ $errors->updatePassword->first('current_password') }}</div>
            @endif
        </div>

        <div class="mb-3">
            <label for="update_password_password" class="form-label">{{ __('New Password') }}</label>
            <div class="input-group">
                <input id="update_password_password" name="password" type="password" class="form-control @if($errors->updatePassword->has('password')) is-invalid @endif" autocomplete="new-password" data-password-input />
                <button type="button" class="btn btn-outline-secondary" data-password-toggle aria-label="{{ __('Show password') }}">
                    <span class="d-none" data-eye-open aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 16 16" fill="currentColor">
                            <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8m-8 4.5A4.5 4.5 0 1 1 8 3.5a4.5 4.5 0 0 1 0 9"/>
                            <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5"/>
                        </svg>
                    </span>
                    <span data-eye-closed aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 16 16" fill="currentColor">
                            <path d="M13.359 11.238C14.885 10.084 16 8 16 8s-3-5.5-8-5.5c-1.379 0-2.59.34-3.644.89z"/>
                            <path d="M11.297 9.176a3.5 3.5 0 0 0-4.473-4.473z"/>
                            <path d="m2.354 1.646 12 12-.708.708-1.55-1.55A8.7 8.7 0 0 1 8 13.5C3 13.5 0 8 0 8a16.9 16.9 0 0 1 3.249-3.943L1.646 2.354z"/>
                            <path d="M4.79 5.497A3.5 3.5 0 0 0 8.5 9.21z"/>
                        </svg>
                    </span>
                </button>
            </div>
            @if($errors->updatePassword->has('password'))
                <div class="invalid-feedback">{{ $errors->updatePassword->first('password') }}</div>
            @endif
        </div>

        <div class="mb-3">
            <label for="update_password_password_confirmation" class="form-label">{{ __('Confirm Password') }}</label>
            <div class="input-group">
                <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-control @if($errors->updatePassword->has('password_confirmation')) is-invalid @endif" autocomplete="new-password" data-password-input />
                <button type="button" class="btn btn-outline-secondary" data-password-toggle aria-label="{{ __('Show password') }}">
                    <span class="d-none" data-eye-open aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 16 16" fill="currentColor">
                            <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8m-8 4.5A4.5 4.5 0 1 1 8 3.5a4.5 4.5 0 0 1 0 9"/>
                            <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5"/>
                        </svg>
                    </span>
                    <span data-eye-closed aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 16 16" fill="currentColor">
                            <path d="M13.359 11.238C14.885 10.084 16 8 16 8s-3-5.5-8-5.5c-1.379 0-2.59.34-3.644.89z"/>
                            <path d="M11.297 9.176a3.5 3.5 0 0 0-4.473-4.473z"/>
                            <path d="m2.354 1.646 12 12-.708.708-1.55-1.55A8.7 8.7 0 0 1 8 13.5C3 13.5 0 8 0 8a16.9 16.9 0 0 1 3.249-3.943L1.646 2.354z"/>
                            <path d="M4.79 5.497A3.5 3.5 0 0 0 8.5 9.21z"/>
                        </svg>
                    </span>
                </button>
            </div>
            @if($errors->updatePassword->has('password_confirmation'))
                <div class="invalid-feedback">{{ $errors->updatePassword->first('password_confirmation') }}</div>
            @endif
        </div>

        <div class="d-flex align-items-center gap-3">
            <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>

            @if (session('status') === 'password-updated')
                <p class="small text-muted mb-0">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-password-toggle]').forEach(function (toggleButton) {
            toggleButton.addEventListener('click', function () {
                var input = this.closest('.input-group')?.querySelector('[data-password-input]');

                if (!input) {
                    return;
                }

                var isPassword = input.getAttribute('type') === 'password';
                input.setAttribute('type', isPassword ? 'text' : 'password');
                var isVisible = input.getAttribute('type') === 'text';
                this.setAttribute('aria-label', isVisible ? '{{ __('Hide password') }}' : '{{ __('Show password') }}');

                var eyeOpen = this.querySelector('[data-eye-open]');
                var eyeClosed = this.querySelector('[data-eye-closed]');

                eyeOpen?.classList.toggle('d-none', !isVisible);
                eyeClosed?.classList.toggle('d-none', isVisible);
            });
        });
    });
</script>
