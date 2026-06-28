<x-guest-layout>

    <div class="guest-heading">
        <h1>Choose a new password</h1>
        <p>Make it strong and something you'll remember</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="form-group">
            <label for="email">Email address</label>
            <input id="email" type="email" name="email"
                   value="{{ old('email', $request->email) }}"
                   required autofocus autocomplete="username"
                   placeholder="you@example.com" />
            @error('email')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">New password</label>
            <input id="password" type="password" name="password"
                   required autocomplete="new-password"
                   placeholder="Min. 8 characters" />
            @error('password')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation">Confirm new password</label>
            <input id="password_confirmation" type="password"
                   name="password_confirmation"
                   required autocomplete="new-password"
                   placeholder="Repeat password" />
            @error('password_confirmation')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary btn-full" style="margin-top:.75rem;">
            Reset password
        </button>
    </form>

</x-guest-layout>