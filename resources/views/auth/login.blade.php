<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
<link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.ico') }}">
<title>Login - Ekskul</title>

<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/bootstrap.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/plugins/fontawesome/css/fontawesome.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/plugins/fontawesome/css/all.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/style.css') }}">
</head>
<body>
<div class="main-wrapper account-wrapper bg-wrapper">
  <div class="account-page">
    <div class="account-center">
      <div class="account-logo">
        <a href="#"><img src="{{ asset('assets/img/logo.png') }}" alt="Logo"></a>
      </div>

      <div class="account-box">
        <div class="login-header">
          <h3>Let's Get Started</h3>
          <p>Sign in to continue</p>
        </div>

        <form method="POST" action="{{ route('login.post') }}" class="form-signin">
          @csrf

          <div class="form-group">
            <input type="text"
                   name="username"
                   autofocus
                   class="form-control @error('username') is-invalid @enderror"
                   placeholder="Username"
                   value="{{ old('username') }}">
            <span class="profile-views"><img src="{{ asset('assets/img/icon/lock-icon-01.svg') }}" alt="" /></span>
            @error('username')
              <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
          </div>

          <div class="form-group">
            <input type="password"
                   name="password"
                   class="form-control @error('password') is-invalid @enderror"
                   placeholder="Password">
            <span class="profile-views"><img src="{{ asset('assets/img/icon/lock-icon-02.svg') }}" alt="" /></span>
            @error('password')
              <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
          </div>

          <div class="forgotpass">
            <div class="remember-me">
              <label class="custom_check me-2 mb-0 d-inline-flex remember-me">
                Remember me
                <input type="checkbox" name="remember" value="1">
                <span class="checkmark"></span>
              </label>
            </div>
            <a href="#"><img src="{{ asset('assets/img/icon/lock-icon.svg') }}" class="me-1" alt="" />Forgot your password?</a>
          </div>

          <div class="form-group text-center">
            <button type="submit" class="btn btn-primary account-btn">
              Sign In <i class="fas fa-arrow-right ms-1"></i>
            </button>
          </div>
        </form>

      </div>
    </div>
  </div>
</div>

<script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('assets/js/popper.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/jquery.slimscroll.js') }}"></script>
<script src="{{ asset('assets/js/app.js') }}"></script>
</body>
</html>
