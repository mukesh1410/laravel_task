@extends('layouts.app')
@section('title','Register')

@section('content')
<div class="auth-bg gradient-pink">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-sm-10 col-md-8 col-lg-5">
        <div class="card card-rounded p-4">
          <div class="card-body">
            <h4 class="card-title text-center mb-3">Create account</h4>

            @if($errors->any())
              <div class="alert alert-danger">
                <ul class="mb-0">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
              </div>
            @endif

            <form method="POST" action="{{ route('register.submit') }}" class="needs-validation" novalidate>
              @csrf

              <div class="mb-3 position-relative form-floating">
                <i class="fa fa-user form-icon"></i>
                <input type="text" name="name" value="{{ old('name') }}" class="form-control" id="name" placeholder="Full name" required>
                <label for="name">Full name</label>
                <div class="invalid-feedback">Please enter your name.</div>
              </div>

              <div class="mb-3 position-relative form-floating">
                <i class="fa fa-envelope form-icon"></i>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control" id="email" placeholder="Email" required>
                <label for="email">Email address</label>
                <div class="invalid-feedback">Please provide a valid email.</div>
              </div>

              <div class="mb-3 position-relative form-floating">
                <i class="fa fa-lock form-icon"></i>
                <input type="password" name="password" class="form-control" id="password" placeholder="Password" required minlength="8">
                <label for="password">Password</label>
                <div class="invalid-feedback">Password must be 8+ characters.</div>
              </div>

              <div class="mb-3 position-relative form-floating">
                <i class="fa fa-lock form-icon"></i>
                <input type="password" name="password_confirmation" class="form-control" id="password_confirmation" placeholder="Confirm Password" required>
                <label for="password_confirmation">Confirm Password</label>
                <div class="invalid-feedback">Please confirm your password.</div>
              </div>

              <div class="d-grid">
                <button class="btn" style="background:#f5576c;color:#fff;border:none;" type="submit">
                  <i class="fa fa-user-plus me-2"></i> Create account
                </button>
              </div>

            </form>

            <div class="text-center mt-3">
              <small>Already have an account? <a href="{{ route('login') }}">Sign in</a></small>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
  // same bootstrap validation script as login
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
