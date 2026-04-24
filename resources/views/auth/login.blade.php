@extends('layouts.guest')

@section('title', 'Login')

@section('content')
    @php
        $login_email = $login_pass = $is_remember = '';
        if (isset($_COOKIE['admin_login_email']) && isset($_COOKIE['admin_login_pass'])) {
            $login_email = $_COOKIE['admin_login_email'];
            $login_pass = $_COOKIE['admin_login_pass'];
            $is_remember = "checked='checked'";
        }
    @endphp
    <h4 class="mb-3">Sign in</h4>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        @if (session('status'))
            <div class="alert alert-info">{{ session('status') }}</div>
        @endif

        <!-- Email -->
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email', $login_email ?? '') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   autofocus
                   autocomplete="username">

            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>

            <div class="input-group">
                <input id="password"
                       type="password"
                       name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       autocomplete="current-password"
                       data-password-input
                       value="{{ isset($login_pass) ? $login_pass : '' }}">

                <button type="button"
                        class="btn btn-outline-secondary d-flex align-items-center justify-content-center"
                        style="width:45px;"
                        data-password-toggle
                        aria-label="Show password">

                    <!-- CLOSED EYE (default visible) -->
                    <i class="bi bi-eye-slash" data-eye-closed></i>

                    <!-- OPEN EYE (default hidden) -->
                    <i class="bi bi-eye d-none" data-eye-open></i>

                </button>
            </div>

            @error('password')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="form-check mb-3">
            <input id="remember_me"
                   type="checkbox"
                   class="form-check-input"
                   name="remember"
                   value="1"
                   @checked(old('remember', !empty($is_remember)))>

            <label for="remember_me" class="form-check-label">
                Remember me
            </label>
        </div>

        <!-- Actions -->
        <div class="d-flex justify-content-between align-items-center">
            @if (Route::has('password.request'))
                <a class="small" href="{{ route('password.request') }}">
                    Forgot your password?
                </a>
            @endif

            <button type="submit" class="btn btn-primary">
                Log in
            </button>
        </div>
    </form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('[data-password-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function () {

            const input = this.closest('.input-group')
                              .querySelector('[data-password-input]');

            if (!input) return;

            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';

            const openIcon = this.querySelector('[data-eye-open]');
            const closeIcon = this.querySelector('[data-eye-closed]');

            openIcon.classList.toggle('d-none', !isHidden);
            closeIcon.classList.toggle('d-none', isHidden);

        });
    });

});
</script>
@endpush