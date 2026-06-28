<div class="card">
    <div class="card-header">
        <h3 class="card-title">Change password</h3>
        <p class="card-desc">Use a long, random password to keep your account secure.</p>
    </div>

    <form method="post" action="{{ route('password.update') }}">
        @csrf
        @method('put')

        <div class="form-group">
            <label for="update_password_current_password">Current password</label>
            <input id="update_password_current_password"
                   type="password" name="current_password"
                   autocomplete="current-password"
                   placeholder="••••••••" />
            @error('current_password', 'updatePassword')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="update_password_password">New password</label>
            <input id="update_password_password"
                   type="password" name="password"
                   autocomplete="new-password"
                   placeholder="Min. 8 characters" />
            @error('password', 'updatePassword')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="update_password_password_confirmation">Confirm new password</label>
            <input id="update_password_password_confirmation"
                   type="password" name="password_confirmation"
                   autocomplete="new-password"
                   placeholder="Repeat password" />
            @error('password_confirmation', 'updatePassword')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div style="display:flex;align-items:center;gap:.75rem;margin-top:1.25rem;">
            <button type="submit" class="btn btn-primary">Update password</button>
            @if (session('status') === 'password-updated')
                <span class="flash-saved"
                      x-data="{ show: true }"
                      x-show="show"
                      x-transition
                      x-init="setTimeout(() => show = false, 2000)">
                    ✓ Password updated
                </span>
            @endif
        </div>
    </form>
</div>