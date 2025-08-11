@extends('layouts.app')
@section('title','Dashboard')

@section('content')
<div class="container">
  <div class="row my-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
      <h3>Welcome, {{ $user->name }}</h3>
      <small class="text-muted">Logged in as {{ $user->email }}</small>
    </div>
  </div>

  <div class="row g-3">
    @foreach($stats as $s)
      <div class="col-12 col-sm-6 col-lg-4">
        <div class="card card-rounded p-3">
          <div class="d-flex align-items-center">
            <div class="me-3 fs-3 text-{{ $s['color'] }}">
              <i class="fa {{ $s['icon'] }}"></i>
            </div>
            <div>
              <div class="small text-muted">{{ $s['title'] }}</div>
              <div class="h4 mb-0">{{ $s['value'] }}</div>
            </div>
          </div>
        </div>
      </div>
    @endforeach
  </div>
</div>
@endsection
