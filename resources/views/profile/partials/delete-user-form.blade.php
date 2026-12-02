<section>
    <h5 class="mb-1 text-danger">Hapus Akun</h5>
    <p class="text-muted mb-3">
        Setelah akun dihapus, seluruh data Anda akan terhapus permanen. Masukkan password untuk mengonfirmasi penghapusan akun.
    </p>

    <form method="post" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Yakin ingin menghapus akun ini secara permanen?');">
        @csrf
        @method('delete')

        <div class="form-group">
            <label for="delete_account_password">Password Konfirmasi</label>
            <input id="delete_account_password" name="password" type="password"
                   class="form-control @if($errors->userDeletion->has('password')) is-invalid @endif"
                   placeholder="Masukkan password Anda" autocomplete="current-password" required>
            @if ($errors->userDeletion->has('password'))
                <div class="invalid-feedback">{{ $errors->userDeletion->first('password') }}</div>
            @endif
        </div>

        <button type="submit" class="btn btn-danger">Hapus Akun</button>
    </form>
</section>
