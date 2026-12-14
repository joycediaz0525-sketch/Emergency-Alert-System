<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Sign In · Emergency Alert System</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('css/emergency-alert.css') }}">
</head>

<body class="login-body">

<div class="login-shell">

    <!-- LEFT INTRODUCTION PANEL -->
    <div class="login-intro">

        <div class="login-brand">
            <i class="bi bi-shield-fill-exclamation"></i>
            Emergency Alert System
        </div>

        <div class="login-illustration">
            <i class="bi bi-broadcast"></i>
        </div>

        <h1>
            Stay informed,<br>
            <span>stay prepared.</span>
        </h1>

        <p>
            Receive emergency announcements, stay updated,
            and acknowledge important alerts through one
            centralized platform.
        </p>

        <div class="login-footer-note">
            EMERGENCY ALERT AND NOTIFICATION SYSTEM
        </div>

    </div>

    <!-- RIGHT LOGIN PANEL -->
    <div class="login-panel">

        <div class="login-box">

            <div class="mini-label">WELCOME BACK</div>

            <h2 class="fw-bold mb-2">
                Sign in to your account
            </h2>

            <p class="text-secondary mb-4">
                Access your Emergency Alert System account.
            </p>

            @if($errors->any())
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.attempt') }}" method="POST">
                @csrf

                <!-- EMAIL -->
                <div class="mb-3">

                    <label for="email" class="form-label fw-semibold">
                        Email address
                    </label>

                    <div class="input-group">

                        <span class="input-group-text">
                            <i class="bi bi-envelope"></i>
                        </span>

                        <input
                            id="email"
                            name="email"
                            type="email"
                            class="form-control"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="you@example.com"
                        >

                    </div>
                </div>

                <!-- PASSWORD -->
                <div class="mb-4">

                    <label for="password" class="form-label fw-semibold">
                        Password
                    </label>

                    <div class="input-group">

                        <span class="input-group-text">
                            <i class="bi bi-lock"></i>
                        </span>

                        <input
                            id="password"
                            name="password"
                            type="password"
                            class="form-control"
                            required
                            autocomplete="current-password"
                            placeholder="Enter your password"
                        >

                    </div>
                </div>

                <!-- CENTERED LOGIN BUTTON -->
                <div class="text-center">

                    <button
                        class="btn btn-primary px-5 py-2 fw-semibold"
                        type="submit"
                    >
                        Sign In
                        <i class="bi bi-arrow-right ms-2"></i>
                    </button>

                </div>

            </form>

            <div class="mt-4 small text-secondary">
                <i class="bi bi-shield-check me-1"></i>
                Your account access is managed by the system administrator.
            </div>

        </div>

    </div>

</div>

</body>
</html>
