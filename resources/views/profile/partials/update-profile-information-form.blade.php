<div class="card">
    <div class="card-header">
        <h3 class="card-title">Profile information</h3>
        <p class="card-desc">Update your name and email address.</p>
    </div>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}">
        @csrf
        @method('patch')

        <div class="form-group">
            <label for="name">Name</label>
            <input id="name" type="text" name="name"
                   value="{{ old('name', $user->name) }}"
                   required autofocus autocomplete="name" />
            @error('name')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="email">Email address</label>
            <input id="email" type="email" name="email"
                   value="{{ old('email', $user->email) }}"
                   required autocomplete="username" />
            @error('email')
                <p class="form-error">{{ $message }}</p>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <p style="font-size:.82rem;color:var(--text-secondary);margin-top:.5rem;">
                    Your email is unverified.
                    <button form="send-verification"
                            class="link" style="background:none;border:none;padding:0;cursor:pointer;font-size:.82rem;">
                        Resend verification email
                    </button>
                </p>
                @if (session('status') === 'verification-link-sent')
                    <p class="flash-saved" style="margin-top:.35rem;">
                        ✓ Verification link sent.
                    </p>
                @endif
            @endif
        </div>

        <div style="display:flex;align-items:center;gap:.75rem;margin-top:1.25rem;">
            <button type="submit" class="btn btn-primary">Save changes</button>
            @if (session('status') === 'profile-updated')
                <span class="flash-saved"
                      x-data="{ show: true }"
                      x-show="show"
                      x-transition
                      x-init="setTimeout(() => show = false, 2000)">
                    ✓ Saved
                </span>
            @endif
        </div>
    </form>
</div>