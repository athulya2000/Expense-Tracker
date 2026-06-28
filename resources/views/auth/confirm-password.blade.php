<x-guest-layout>

    <div class="guest-heading">
        <h1>Confirm your password</h1>
        <p>This is a secure area. Please re-enter your password to continue.</p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div class="form-group">
            <label for="password">Password</label>
            <input id="password" type="password" name="password"
                   required autocomplete="current-password"
                   placeholder="••••••••" />
            @error('password')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary btn-full" style="margin-top:.75rem;">
            Confirm
        </button>
    </form>

</x-guest-layout>