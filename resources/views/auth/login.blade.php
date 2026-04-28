<x-guest-layout>
    <div class="text-center mb-4">
        <h1 class="h3 fw-bold mb-2">Welcome back</h1>
        <p class="text-secondary mb-0">Sign in to access your role-based dashboard.</p>
    </div>

    @if (session('status'))
        <div class="alert alert-success" role="alert">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="row g-3">
        @csrf

        <div class="col-12">
            <label for="email" class="form-label">Email address</label>
            <input id="email" class="form-control @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12">
            <label for="password" class="form-label">Password</label>
            <input id="password" class="form-control @error('password') is-invalid @enderror" type="password" name="password" required autocomplete="current-password">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12 d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="form-check">
                <input id="remember_me" class="form-check-input" type="checkbox" name="remember">
                <label class="form-check-label" for="remember_me">Remember me</label>
            </div>

            @if (Route::has('password.request'))
                <a class="link-secondary text-decoration-none" href="{{ route('password.request') }}">Forgot your password?</a>
            @endif
        </div>

        <div class="col-12 d-grid gap-2">
            <button type="submit" class="btn btn-dark btn-lg">Log in</button>
            <a href="{{ route('register') }}" class="btn btn-outline-secondary">Create an account</a>
        </div>
    </form>
</x-guest-layout>
