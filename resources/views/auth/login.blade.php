@extends('layouts.guest')

@section('title', 'Obstour')

@push('styles')
  <style>
    .auth-login-page .login-card {
      max-width: 960px;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
    }
    .auth-login-page .logo {
      max-width: 150px;
    }
    .auth-login-page .login-card-img {
      object-fit: cover;
      height: 100%;
      border-radius: 0;
    }
    .auth-login-page .form-control {
      max-width: 80%;
      margin: 0 auto;
    }
    .auth-login-page #login {
      max-width: 80%;
      margin: 20px auto;
      display: block;
    }
  </style>
@endpush

@section('content')
  @include('partials.auth.login-card', ['loginAction' => route('connexion')])
@endsection
