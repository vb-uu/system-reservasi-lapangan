
<section>
    <h4 class="mb-3">Ganti Password</h4>
    <form method="post" action="{{ route('password.update') }}" class="card card-body p-3">
        @csrf
        @method('put')
        <div class="mb-3">
            <label for="update_password_current_password" class="form-label">Password Lama</label>
            <input id="update_password_current_password" name="current_password" type="password" class="form-control" autocomplete="current-password">
            @if($errors->updatePassword->get('current_password'))
                <div class="text-danger small">{{ $errors->updatePassword->first('current_password') }}</div>
            @endif
        </div>
        <div class="mb-3">
            <label for="update_password_password" class="form-label">Password Baru</label>
            <input id="update_password_password" name="password" type="password" class="form-control" autocomplete="new-password">
            @if($errors->updatePassword->get('password'))
                <div class="text-danger small">{{ $errors->updatePassword->first('password') }}</div>
            @endif
        </div>
        <div class="mb-3">
            <label for="update_password_password_confirmation" class="form-label">Konfirmasi Password Baru</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-control" autocomplete="new-password">
            @if($errors->updatePassword->get('password_confirmation'))
                <div class="text-danger small">{{ $errors->updatePassword->first('password_confirmation') }}</div>
            @endif
        </div>
        <button class="btn btn-primary">Simpan</button>
        @if (session('status') === 'password-updated')
            <span class="text-success ms-3">Password berhasil diubah.</span>
        @endif
    </form>
</section>
