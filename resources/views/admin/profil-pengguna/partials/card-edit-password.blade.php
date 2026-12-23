<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-primary text-white py-3">
        <h5 class="card-title text-white mb-0 fw-bold"><i class="ti ti-lock me-1"></i>Edit Password</h5>
    </div>
    <div class="card-body">
        <p class="text-muted fs-13">Gunakan password saat ini untuk mengubah password akun.</p>
        <form action="{{ route('admin.profil-pengguna.update-password') }}" method="POST" id="form-update-password">
            @csrf
            <div class="mb-3">
                <label for="current_password" class="form-label fw-semibold">Password Saat Ini</label>
                <input type="password" class="form-control" id="current_password" name="current_password" autocomplete="current-password" required>
            </div>
            <div class="mb-3">
                <label for="new_password" class="form-label fw-semibold">Password Baru</label>
                <input type="password" class="form-control" id="new_password" name="password" autocomplete="new-password" required>
            </div>
            <div class="mb-3">
                <label for="new_password_confirmation" class="form-label fw-semibold">Konfirmasi Password Baru</label>
                <input type="password" class="form-control" id="new_password_confirmation" name="password_confirmation" autocomplete="new-password" required>
            </div>
            <button type="submit" class="btn btn-primary fw-semibold"><i class="ti ti-device-floppy me-1"></i>Perbarui Password</button>
        </form>
    </div>
</div>
