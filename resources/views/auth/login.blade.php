<x-guest-layout>

    <div class="guest-heading">
        <h1>Welcome back</h1>
        <p>Sign in to your account to continue</p>
    </div>

    <!-- Session Status -->
    @if (session('status'))
        <div class="session-status">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
        <div class="form-group">
            <label for="email">Email address</label>
            <input id="email" type="email" name="email"
                   value="{{ old('email') }}"
                   required autofocus autocomplete="username"
                   placeholder="you@example.com" />
            @error('email')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div class="form-group">
            <div style="display:flex;justify-content:space-between;align-items:baseline;">
                <label for="password">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="link" style="font-size:.78rem;">Forgot?</a>
                @endif
            </div>
            <input id="password" type="password" name="password"
                   required autocomplete="current-password"
                   placeholder="••••••••" />
            @error('password')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <!-- Remember me -->
        <div class="checkbox-row">
            <input id="remember_me" type="checkbox" name="remember">
            <label for="remember_me" style="margin:0;cursor:pointer;">Remember me</label>
        </div>

        <button type="submit" class="btn btn-primary btn-full" style="margin-top:1.25rem;">
            Sign in
        </button>

        @if (Route::has('register'))
            <p style="text-align:center;margin-top:1rem;font-size:.83rem;color:var(--text-secondary);">
                No account?
                <a href="{{ route('register') }}" class="link">Create one →</a>
            </p>
        @endif
    </form>

</x-guest-layout>