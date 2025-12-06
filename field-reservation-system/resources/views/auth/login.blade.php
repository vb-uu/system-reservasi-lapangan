<x-guest-layout>
    <div class="auth-title">
        <i class="bi bi-box-arrow-in-right"></i> Login
    </div>

    <!-- Session Status -->
    <div class="mb-3">
        <x-auth-session-status :status="session('status')" />
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="auth-form-group">
            <label for="email" class="form-label">
                <i class="bi bi-envelope"></i> Email
            </label>
            <input id="email" class="form-control @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="Masukkan email Anda">
            <x-input-error :messages="$errors->get('email')" class="text-error mt-2" />
        </div>

        <!-- Password -->
        <div class="auth-form-group">
            <label for="password" class="form-label">
                <i class="bi bi-lock"></i> Password
            </label>
            <input id="password" class="form-control @error('password') is-invalid @enderror" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan password">
            <x-input-error :messages="$errors->get('password')" class="text-error mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="auth-form-group">
            <div class="form-check">
                <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
                <label for="remember_me" class="form-check-label">
                    Ingat saya
                </label>
            </div>
        </div>

        <!-- Login Button -->
        <div class="auth-form-group mt-4">
            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-box-arrow-in-right"></i> Login
            </button>
        </div>

        <!-- Forgot Password Link -->
        <div class="auth-footer">
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-decoration-none">
                    <i class="bi bi-question-circle"></i> Lupa Password?
                </a>
                <div class="auth-divider"></div>
            @endif

            Belum punya akun?
            <a href="{{ route('register') }}" class="fw-bold">
                Daftar di sini
            </a>
        </div>
    </form>
</x-guest-layout>
