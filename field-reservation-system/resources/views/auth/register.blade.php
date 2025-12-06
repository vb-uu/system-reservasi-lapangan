<x-guest-layout>
    <div class="auth-title">
        <i class="bi bi-person-plus"></i> Daftar
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="auth-form-group">
            <label for="name" class="form-label">
                <i class="bi bi-person"></i> Nama Lengkap
            </label>
            <input id="name" class="form-control @error('name') is-invalid @enderror" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Masukkan nama lengkap Anda">
            <x-input-error :messages="$errors->get('name')" class="text-error mt-2" />
        </div>

        <!-- Email Address -->
        <div class="auth-form-group">
            <label for="email" class="form-label">
                <i class="bi bi-envelope"></i> Email
            </label>
            <input id="email" class="form-control @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="Masukkan email Anda">
            <x-input-error :messages="$errors->get('email')" class="text-error mt-2" />
        </div>

        <!-- Password -->
        <div class="auth-form-group">
            <label for="password" class="form-label">
                <i class="bi bi-lock"></i> Password
            </label>
            <input id="password" class="form-control @error('password') is-invalid @enderror" type="password" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter">
            <x-input-error :messages="$errors->get('password')" class="text-error mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="auth-form-group">
            <label for="password_confirmation" class="form-label">
                <i class="bi bi-lock-fill"></i> Konfirmasi Password
            </label>
            <input id="password_confirmation" class="form-control @error('password_confirmation') is-invalid @enderror" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi password Anda">
            <x-input-error :messages="$errors->get('password_confirmation')" class="text-error mt-2" />
        </div>

        <!-- Register Button -->
        <div class="auth-form-group mt-4">
            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-person-plus"></i> Daftar
            </button>
        </div>

        <!-- Login Link -->
        <div class="auth-footer">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="fw-bold">
                Login di sini
            </a>
        </div>
    </form>
</x-guest-layout>
