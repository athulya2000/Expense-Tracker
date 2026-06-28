<x-guest-layout>

    <div class="guest-heading">
        <h1>Reset your password</h1>
        <p>Enter your email and we'll send a reset link</p>
    </div>

    @if (session('status'))
        <div class="session-status">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="form-group">
            <label for="email">Email address</label>
            <input id="email" type="email" name="email"
                   value="{{ old('email') }}"
                   required autofocus
                   placeholder="you@example.com" />
            @error('email')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary btn-full" style="margin-top:.75rem;">
            Send reset link
        </button>

        <p style="text-align:center;margin-top:1rem;font-size:.83rem;color:var(--text-secondary);">
            Remembered it?
            <a href="{{ route('login') }}" class="link">Back to sign in</a>
        </p>
    </form>

</x-guest-layout>