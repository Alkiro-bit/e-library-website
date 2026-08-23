<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>e-LiBraRy &mdash; Login</title>
    <style>
        /* ── Reset & base ── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f0f0f0;
            font-family: Poppins, sans-serif;
        }

        /* ── Card ── */
        .card {
            display: flex;
            width: 860px;
            min-height: 420px;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.10);
            overflow: hidden;
        }

        /* ── Left: form panel ── */
        .form-panel {
            flex: 0 0 55%;
            padding: 30px 48px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        /* Logo */
        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 2rem;
            font-weight: 700;
            color: #1a1aff;
            letter-spacing: -0.5px;
            margin-bottom: 4px;
            font-family: Georgia, 'Times New Roman', serif;
        }
        .logo-img {
            height: 84px;
            width: auto;
            display: block;

            margin-bottom: -10px;
        }


        .tagline {
            font-size: 0.875rem;
            color: #888;
            margin-bottom: 20px;
        }

        /* Form fields */
        .field + .field { margin-top: 20px; }

        label {
            display: block;
            font-size: 0.875rem;
            font-weight: 500;
            color: #111;
            margin-bottom: 6px;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px 16px;
            border: 1.5px solid #d0d0d0;
            border-radius: 10px;
            font-size: 0.9rem;
            color: #333;
            background: #fafafa;
            outline: none;
            transition: border-color 0.2s;
        }
        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: #1a1aff;
            background: #fff;
        }
        input::placeholder { color: #bbb; }

        /* Validation errors (Laravel — see error blocks below) */
        .error-msg {
            display: block;
            margin-top: 4px;
            font-size: 0.78rem;
            color: #e53e3e;
        }

        /* CTA button */

        .btn-login {
            display: block;
            width: 100%;
            margin-top: 28px;
            padding: 14px;
            background: #1a1aff;
            color: #fff;

            font-family: Poppins, sans-serif;
            font-size: 0.95rem;
            font-weight: 400;


            border: none;
            border-radius: 10px;
            cursor: pointer;
            letter-spacing: 0.3px;
            transition: background 0.2s, transform 0.1s;
        }
        .btn-login:hover  { background: #0000d6; }
        .btn-login:active { transform: scale(0.98); }

        /* ── Right: graphic placeholder ── */
        .graphic-panel {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff;
            position: relative;
            overflow: hidden;
        }

        /*
         * ┌──────────────────────────────────────────┐
         * │  DROP YOUR GRAPHIC IMAGE HERE            │
         * │                                          │
         * │  Replace the <div class="placeholder">   │
         * │  block below with an <img> tag:           │
         * │                                          │
         * │  <img src="{{ asset('img/lib.svg') }}"   │
         * │       alt="e-Library illustration"       │
         * │       class="graphic-img">               │
         * └──────────────────────────────────────────┘
         */
        .placeholder {
            width: 80%;
            height: 70%;
            border: 2.5px dashed #c0c0ff;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #9999ff;
            font-size: 0.85rem;
            text-align: center;
            padding: 16px;
        }

        /* When you add the real image, apply this class to it */
        .graphic-img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        /* ── Responsive ── */
        @media (max-width: 640px) {
            .card { flex-direction: column; width: 94vw; }
            .graphic-panel { display: none; }   /* hide on mobile — show form only */
            .form-panel { padding: 40px 28px; }
        }
    </style>
</head>
<body>

<div class="card">

    <!-- ════ LEFT: Login Form ════ -->
    <div class="form-panel">

        <!-- Logo -->
        <div class="logo">
              <img src="<?php echo e(asset('assets/logo.svg')); ?>" alt="e-LiBraRy" class="logo-img">
        </div>
        <p class="tagline">Login for experience</p>

        <!-- Session error (optional global message) -->
        @if (session('error'))
            <p class="error-msg" style="margin-bottom:16px;">{{ session('error') }}</p>
        @endif

        <!-- Form -->
        <form method="POST" action="#">
            @csrf

            <!-- NIS -->
            <div class="field">
                <label for="nis">NIS</label>
                <input
                    type="text"
                    id="nis"
                    name="nis"
                    placeholder="Masukkan NIS"
                    value="{{ old('nis') }}"
                    autocomplete="username"
                    required
                >
                @error('nis')
                    <span class="error-msg">{{ $message }}</span>
                @enderror
            </div>

            <!-- Password -->
            <div class="field">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan Password"
                    autocomplete="current-password"
                    required
                >
                @error('password')
                    <span class="error-msg">{{ $message }}</span>
                @enderror
            </div>
j
            <!-- Submit -->
            <button type="submit" class="btn-login">Masuk</button>

        </form>
    </div>

    <!-- ════ RIGHT: Graphic Panel (your image goes here) ════ -->
    <div class="graphic-panel">

        <img src="<?php echo e(asset('assets/Hi.svg')); ?>" class="graphic-img">
    </div>


</div>

</body>
</html>
