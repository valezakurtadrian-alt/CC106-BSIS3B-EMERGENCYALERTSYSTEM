<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - Group 3 Emergency Alert System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --grad-outer: linear-gradient(135deg, #070b14 0%, #111827 52%, #261016 100%);
            --grad-panel-left: linear-gradient(155deg, #162032 0%, #1f2d46 52%, #3d1822 100%);
            --grad-panel-white: linear-gradient(180deg, #ffffff 0%, #f8fafc 58%, #eef2f7 100%);
            --grad-btn: linear-gradient(90deg, #7f1d1d 0%, #9a3412 100%);
            --grad-btn-hover: linear-gradient(90deg, #991b1b 0%, #b45309 100%);
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            background: var(--grad-outer);
            background-attachment: fixed;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            font-family: 'Inter', system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            font-size: 0.95rem;
            line-height: 1.55;
            color: #0f172a;
            -webkit-font-smoothing: antialiased;
        }

        .login-shell {
            max-width: 960px;
            width: 100%;
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 28px 70px rgba(0, 0, 0, 0.5);
        }

        .brand-side {
            background: var(--grad-panel-left);
            color: #f8fafc;
            padding: 2.5rem;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .brand-side .bg-watermark {
            position: absolute;
            right: -18px;
            bottom: 48px;
            font-size: 9rem;
            color: #ffffff;
            opacity: 0.045;
            pointer-events: none;
            transform: rotate(-12deg);
        }

        .brand-side > * {
            position: relative;
            z-index: 1;
        }

        .brand-title {
            font-weight: 700;
            font-size: 1.05rem;
            letter-spacing: -0.01em;
            color: #ffffff;
        }

        .hero-headline {
            font-weight: 700;
            font-size: 1.65rem;
            line-height: 1.25;
            letter-spacing: -0.02em;
            color: #ffffff;
        }

        .hero-copy {
            font-size: 0.92rem;
            color: rgba(226, 232, 240, 0.84);
        }

        .brand-badge {
            width: 48px;
            height: 48px;
            border-radius: 13px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fca5a5;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
        }

        .feature-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.38rem 0.78rem;
            border-radius: 999px;
            background: rgba(15, 23, 42, 0.45);
            border: 1px solid rgba(255, 255, 255, 0.14);
            font-size: 0.78rem;
            font-weight: 500;
            color: #e2e8f0;
        }

        /* Gradient White Sign-In Panel */
        .form-side {
            background: var(--grad-panel-white);
            color: #0f172a;
            padding: 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
        }

        .access-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.3rem 0.72rem;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #7f1d1d;
            background: linear-gradient(90deg, rgba(127, 29, 29, 0.09), rgba(154, 52, 18, 0.11));
            border: 1px solid rgba(127, 29, 29, 0.2);
        }

        .form-heading {
            font-weight: 700;
            font-size: 1.38rem;
            letter-spacing: -0.015em;
            color: #0f172a;
        }

        .form-sub {
            font-size: 0.88rem;
            color: #64748b;
        }

        .form-label {
            font-size: 0.82rem;
            font-weight: 600;
            letter-spacing: 0.01em;
            color: #334155;
        }

        .input-group {
            border-radius: 11px;
            overflow: hidden;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
        }

        .input-group-text {
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
            border: 1px solid #cbd5e1;
            border-right: 0;
            color: #64748b;
            padding-left: 0.9rem;
            padding-right: 0.75rem;
        }

        .form-control {
            background: linear-gradient(180deg, #ffffff 0%, #fcfcfd 100%);
            border: 1px solid #cbd5e1;
            border-left: 0;
            color: #0f172a;
            padding: 0.72rem 0.9rem;
            font-size: 0.92rem;
        }

        .form-control::placeholder {
            color: #94a3b8;
        }

        .form-control:focus {
            background: #ffffff;
            color: #0f172a;
            border-color: #991b1b;
            box-shadow: none;
        }

        .input-group:focus-within {
            box-shadow: 0 0 0 3px rgba(153, 27, 27, 0.16);
        }

        .input-group:focus-within .input-group-text,
        .input-group:focus-within .form-control {
            border-color: #991b1b;
        }

        .btn-signin {
            background: var(--grad-btn);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 11px;
            padding: 0.76rem 1.1rem;
            font-weight: 600;
            font-size: 0.94rem;
            color: #ffffff;
            box-shadow: 0 10px 20px rgba(127, 29, 29, 0.25);
            transition: transform 0.15s ease, background 0.2s ease;
        }

        .btn-signin:hover,
        .btn-signin:focus {
            background: var(--grad-btn-hover);
            color: #ffffff;
            transform: translateY(-1px);
        }

        .footer-note {
            font-size: 0.82rem;
            color: #64748b;
        }

        @media (max-width: 991.98px) {
            .brand-side,
            .form-side {
                padding: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-shell">
        <div class="row g-0">
            <div class="col-lg-6 brand-side">
                <i class="bi bi-broadcast-pin bg-watermark" aria-hidden="true"></i>

                <div>
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <span class="brand-badge">
                            <i class="bi bi-broadcast-pin"></i>
                        </span>
                        <div>
                            <div class="brand-title lh-sm">Emergency Alert System</div>
                            <small style="color: rgba(226, 232, 240, 0.74); font-size: 0.8rem;">BFP / Barangay &amp; Recipient Portal</small>
                        </div>
                    </div>

                    <h1 class="hero-headline mb-3">Fast and clear emergency advisories in one place.</h1>
                    <p class="hero-copy mb-4">
                        Draft, review, publish, and track recipient acknowledgements across simulated local emergency alerts.
                    </p>

                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <span class="feature-pill">
                            <i class="bi bi-layers"></i> Draft &rarr; Published &rarr; Closed
                        </span>
                        <span class="feature-pill">
                            <i class="bi bi-check2-circle"></i> Ack Tracking
                        </span>
                    </div>
                </div>

                <div class="border-top border-white border-opacity-10 pt-3 small d-flex align-items-center gap-2" style="color: rgba(226, 232, 240, 0.78);">
                    <i class="bi bi-shield-check fs-5 flex-shrink-0" style="color: #fbbf24;"></i>
                    <span>Simulated Local System Only — No real emergency SMS/broadcast sent.</span>
                </div>
            </div>

            <div class="col-lg-6 form-side">
                <div class="mb-4">
                    <span class="access-chip mb-2">
                        <i class="bi bi-shield-lock-fill"></i> Portal Access
                    </span>
                    <h2 class="form-heading mb-1">Sign in to your account</h2>
                    <p class="form-sub mb-0">Enter your registered email and password to continue.</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger border-0 py-2 px-3 small rounded-3" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i>
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.attempt') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Email address</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="form-control @error('email') is-invalid @enderror"
                                placeholder="name@example.com"
                                required
                                autofocus
                            >
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Enter password"
                                required
                            >
                        </div>
                    </div>

                    <button type="submit" class="btn btn-signin w-100">
                        Sign In <i class="bi bi-arrow-right ms-1"></i>
                    </button>
                </form>

                <p class="footer-note mt-4 mb-0">
                    Accounts are managed by authorized system administrators or senders.
                </p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>