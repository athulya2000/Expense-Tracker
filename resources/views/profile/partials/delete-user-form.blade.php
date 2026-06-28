<div class="card">
    <div class="card-header">
        <span class="danger-zone-label">Danger zone</span>
        <h3 class="card-title">Delete account</h3>
        <p class="card-desc">
            Once your account is deleted, all data will be permanently removed.
            This action cannot be undone.
        </p>
    </div>

    <button type="button"
            class="btn btn-danger"
            onclick="document.getElementById('delete-modal').classList.add('open')">
        Delete my account
    </button>
</div>

<!-- Delete confirmation modal -->
<div class="modal-backdrop" id="delete-modal" role="dialog" aria-modal="true">
    <div class="modal-box">
        <h2 class="modal-title">Delete your account?</h2>
        <p class="modal-desc">
            All your data will be permanently deleted. Enter your password to confirm.
        </p>

        <form method="post" action="{{ route('profile.destroy') }}">
            @csrf
            @method('delete')

            <div class="form-group">
                <label for="delete-password">Your password</label>
                <input id="delete-password"
                       type="password" name="password"
                       placeholder="••••••••"
                       autofocus />
                @error('password', 'userDeletion')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="modal-actions">
                <button type="button"
                        class="btn btn-secondary"
                        onclick="document.getElementById('delete-modal').classList.remove('open')">
                    Cancel
                </button>
                <button type="submit" class="btn btn-danger">
                    Yes, delete account
                </button>
            </div>
        </form>
    </div>
</div>

@if ($errors->userDeletion->isNotEmpty())
<script>
    document.getElementById('delete-modal').classList.add('open');
</script>
@endif

<script>
// Close modal on backdrop click
document.getElementById('delete-modal').addEventListener('click', function(e) {
    if (e.target === this) this.classList.remove('open');
});
// Close on Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') document.getElementById('delete-modal').classList.remove('open');
});
</script>