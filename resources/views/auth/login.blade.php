@extends('layouts.app')
@section('title','Login')

@section('content')
<div class="auth-bg gradient-purple">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-sm-10 col-md-8 col-lg-5">
        <div class="card card-rounded p-4">
          <div class="card-body">
            <h4 class="card-title text-center mb-3">Sign in</h4>

            @if($errors->any())
              <div class="alert alert-danger">
                <ul class="mb-0">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
              </div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}" class="needs-validation" novalidate>
              @csrf

              <div class="mb-3 position-relative form-floating">
                <i class="fa fa-envelope form-icon"></i>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control" id="email" placeholder="Email" required>
                <label for="email">Email address</label>
                <div class="invalid-feedback">Please provide a valid email.</div>
              </div>

              <div class="mb-3 position-relative form-floating">
                <i class="fa fa-lock form-icon"></i>
                <input type="password" name="password" class="form-control" id="password" placeholder="Password" required>
                <label for="password">Password</label>
                <div class="invalid-feedback">Please enter your password.</div>
              </div>

              <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" value="1" name="remember" id="remember">
                  <label class="form-check-label" for="remember">Remember me</label>
                </div>
                <a href="#" class="small">Forgot password?</a>
              </div>

              <div class="d-grid">
                <button class="btn btn-gradient btn-lg" type="submit"><i class="fa fa-right-to-bracket me-2"></i> Login</button>
              </div>

            </form>

            <div class="text-center mt-3">
              <small>Don't have an account? <a href="{{ route('register') }}">Sign up</a></small>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
  (function () {
    'use strict'
    var forms = document.querySelectorAll('.needs-validation')
    Array.prototype.slice.call(forms).forEach(function (form) {
      form.addEventListener('submit', function (event) {
        if (!form.checkValidity()) {
          event.preventDefault()
          event.stopPropagation()
        }
        form.classList.add('was-validated')
      }, false)
    })
  })()
</script>
@endpush
@endsection
