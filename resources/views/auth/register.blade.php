<x-guest-layout>

    <div class="guest-heading">
        <h1>Create an account</h1>
        <p>Get started — it only takes a minute</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="form-group">
            <label for="name">Full name</label>
            <input id="name" type="text" name="name"
                   value="{{ old('name') }}"
                   required autofocus autocomplete="name"
                   placeholder="Jane Smith" />
            @error('name')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email -->
        <div class="form-group">
            <label for="email">Email address</label>
            <input id="email" type="email" name="email"
                   value="{{ old('email') }}"
                   required autocomplete="username"
                   placeholder="you@example.com" />
            @error('email')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div class="form-group">
            <label for="password">Password</label>
            <input id="password" type="password" name="password"
                   required autocomplete="new-password"
                   placeholder="Min. 8 characters" />
            @error('password')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="form-group">
            <label for="password_confirmation">Confirm password</label>
            <input id="password_confirmation" type="password"
                   name="password_confirmation"
                   required autocomplete="new-password"
                   placeholder="Repeat password" />
            @error('password_confirmation')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary btn-full" style="margin-top:.75rem;">
            Create account
        </button>

        <p style="text-align:center;margin-top:1rem;font-size:.83rem;color:var(--text-secondary);">
            Already have an account?
            <a href="{{ route('login') }}" class="link">Sign in →</a>
        </p>
    </form>

</x-guest-layout>