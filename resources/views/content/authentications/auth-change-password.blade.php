@extends('layouts/blankLayout')

@section('title', 'Forgot Password Basic - Pages')

@section('page-style')
<!-- Page -->
<link rel="stylesheet" href="{{asset('assets/vendor/css/pages/page-auth.css')}}">
@endsection

@section('content')
<div class="container-xxl">
  <div class="authentication-wrapper authentication-basic container-p-y">
    <div class="authentication-inner py-4">

      <!-- Forgot Password -->
      <div class="card">
        <div class="card-body">
          <!-- Logo -->
          <div class="app-brand justify-content-center">
            <a href="{{url('/')}}" class="app-brand-link gap-2">
              <span class="app-brand-logo demo">@include('_partials.macros',['width'=>25,'withbg' => "#696cff"])</span>
              <span class="app-brand-text demo text-body fw-bolder">{{ config('variables.templateName') }}</span>
            </a>
          </div>
          <!-- /Logo -->
          <h4 class="mb-2">Update Password 🔒</h4>
          <p class="mb-4">Enter your new password and confirm your new password to update your password</p>
          <form id="formAuthentication" class="mb-3" action="{{url('/auth/update-password/store')}}" method="POST">
          @csrf
            @if ($errors->any())
            <div class="alert alert-danger d-flex justify-content-between align-items-center" role="alert">
                <span style="color:#701f1f;">{{ $errors->first() }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif
            <div class="mb-3">
              <label for="new-passwrod" class="form-label">New Password</label>
              <input type="password" class="form-control" id="new-passwrod" name="new-password" placeholder="Enter your new Password" autofocus>
            </div>
            <div class="mb-3">
              <label for="confirm-new-password" class="form-label">Confirm New Password</label>
              <input type="password" class="form-control" id="confirm-new-password" name="confirm-new-password" placeholder="Confirm your new Password">
            </div>
            <button type="submit" class="btn btn-primary d-grid w-100">Update Password</button>
          </form>
          <div class="text-center">
            <a href="{{url('/')}}" class="d-flex align-items-center justify-content-center">
              <i class="bx bx-chevron-left scaleX-n1-rtl bx-sm"></i>
              Back to Dashboard
            </a>
          </div>
        </div>
      </div>
      <!-- /Forgot Password -->
    </div>
  </div>
</div>
@endsection
