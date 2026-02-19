@php
$customizerHidden = 'customizer-hide';
@endphp

@extends('layouts/layoutMaster')

@section('title', 'Login Basic - Pages')

@section('vendor-style')
@vite(['resources/assets/vendor/libs/@form-validation/form-validation.scss'])
@endsection

@section('page-style')
@vite(['resources/assets/vendor/scss/pages/page-auth.scss'])
@endsection

@section('vendor-script')
@vite(['resources/assets/vendor/libs/@form-validation/popular.js',
'resources/assets/vendor/libs/@form-validation/bootstrap5.js',
'resources/assets/vendor/libs/@form-validation/auto-focus.js'])
@endsection

@section('page-script')
@vite(['resources/assets/js/pages-auth.js'])
@endsection

@section('content')
<div class="container-xxl">
  <div class="authentication-wrapper authentication-basic container-p-y">
    <div class="authentication-inner py-6">
      <!-- Login -->
      <div class="card">
        <div class="card-body">
          <!-- Logo -->
          <div class="app-brand justify-content-center mb-6">
            <a href="{{ url('/') }}" class="app-brand-link">
             
            
            </a>
          </div>
          <!-- /Logo -->
          <h4 class="mb-1">Welcome  👋</h4>
          <p class="mb-6">Please sign-in to your account and start the adventure</p>

        
  <form id="formAuthentication" class="mb-4" action="{{ route('login.process') }}" method="POST">
    @csrf

    {{-- Email or Username --}}
    <div class="mb-3 form-control-validation">
      <label for="email" class="form-label">Email </label>
      <input type="text" class="form-control @error('email') is-invalid @enderror"
             id="email" name="email"
             value="{{ old('email') }}"
             placeholder="Enter your email " autofocus />

      @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
      @enderror
    </div>

    {{-- Password --}}
    <div class="mb-3 form-password-toggle form-control-validation">
      <label class="form-label" for="password">Password</label>
      <div class="input-group input-group-merge">
        <input type="password"
               id="password"
               class="form-control @error('password') is-invalid @enderror"
               name="password"
               placeholder="************"
               aria-describedby="password" />
        <span class="input-group-text cursor-pointer"><i class="icon-base ti tabler-eye-off"></i></span>
      </div>
      @error('password')
        <div class="invalid-feedback">{{ $message }}</div>
      @enderror
    </div>

    {{-- Remember Me + Forgot Password --}}
    <div class="my-3 d-flex justify-content-between align-items-center">
      <div class="form-check">
        <input class="form-check-input" type="checkbox" name="remember" id="remember-me">
        <label class="form-check-label" for="remember-me"> Remember Me </label>
      </div>
    
    </div>

    {{-- Submit --}}
    <div class="mb-3">
      <button class="btn btn-primary d-grid w-100" type="submit">Login</button>
    </div>
  </form>

       

          

          
        </div>
      </div>
      <!-- /Login -->
    </div>
  </div>
</div>
@endsection
