{{-- resources/views/auth/login.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link rel="icon" type="image/svg+xml" href="{{ asset('assets/logo.svg') }}">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <link rel="stylesheet" href="{{ asset('css/pages/login.css') }}">
</head>
<body class="login-page">

  <div class="login-card">

    <div class="login-left">
      <img src="{{ asset('assets/logo.svg') }}" alt="e-LiBraRy" class="login-logo">
      <p class="login-subtitle">Login for experience</p>

      <form method="POST" action="{{ route('login') }}" class="login-form">
        @csrf
        <div class="form-group">
          <label for="nis">NIS</label>
          <input id="nis"
                 type="text"
                 name="nis"
                 value="{{ old('nis') }}"
                 placeholder="Masukkan NIS"
                 autofocus>
          @error('nis')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <input id="password"
                 type="password"
                 name="password"
                 placeholder="Masukkan Password">
          @error('password')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <button type="submit" class="btn-masuk">Masuk</button>
      </form>
    </div>

    <div class="login-right">
      <img src="{{ asset('assets/Hi.svg') }}" alt="" class="login-hi">
    </div>

  </div>

</body>
</html>
