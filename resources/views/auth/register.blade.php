@extends('auth.layouts.master')
@section('title', 'Регистрація')
@section('content')
<div class="col-md-8">
  <div class="card">
    <div class="card-header">@lang('auth.registration')</div>
    <div class="card-body">
      <form action="{{ route('register') }}" method="POST" aria-label="Register">
        @csrf

        <div class="form-group row">
          <label for="name" class="col-sm-4 col-form-label text-md-right">@lang('auth.name')</label>
          <div class="col-md-6">
            <input type="text" id="name" class="form-control" name="name" value="" required autofocus />
          </div>
        </div>

        <div class="form-group row">
          <label for="email" class="col-sm-4 col-form-label text-md-right">E-Mail</label>
          <div class="col-md-6">
            <input type="email" id="email" class="form-control" name="email" value="" required autofocus />
          </div>
        </div>

        <div class="form-group row">
          <label for="password" class="col-sm-4 col-form-label text-md-right">@lang('auth.password')</label>
          <div class="col-md-6">
            <input type="password" id="password" class="form-control" name="password" required />
          </div>
        </div>

        <div class="form-group row">
          <label for="password-confirm" class="col-sm-4 col-form-label text-md-right">@lang('auth.confirm_password')</label>
          <div class="col-md-6">
            <input type="password" id="password-confirm" class="form-control" name="password_confirmation" required />
          </div>
        </div>

        <div class="form-group row mb-0">
          <div class="col-md-8 offset-md-4">
            <button type="submit" class="btn btn-primary">
            @lang('auth.register')
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection