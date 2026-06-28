<x-guest-layout>

    <div class="guest-heading">
        <h1>Verify your email</h1>
        <p>We sent a verification link to your inbox. Click it to activate your account.</p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="session-status">A new verification link has been sent to your email address.</div>
    @endif

    <div style="display:flex;flex-direction:column;gap:.75rem;margin-top:.5rem;">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn btn-primary btn-full">
                Resend verification email
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-secondary btn-full">
                Log out
            </button>
        </form>
    </div>

</x-guest-layout>