@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
  <div class="col-md-5">
    <div class="border rounded p-4">
      <h4 class="mb-3">Masuk</h4>
      <form method="post" action="{{ route('login') }}">@csrf
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" class="form-control" name="email" value="{{ old('email') }}">
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" class="form-control" name="password">
        </div>
        <div class="form-check mb-3">
          <input class="form-check-input" type="checkbox" name="remember" id="remember">
          <label class="form-check-label" for="remember">Ingat saya</label>
        </div>
        <button class="btn btn-success w-100">Login</button>
      </form>
    </div>
  </div>
</div>
@endsection
