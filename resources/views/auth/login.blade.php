@extends('auth.layouts.master')
@section('title', 'Авторизація')
@section('content')
<div class="col-md-8">
  <div class="card">
    <div class="card-header">@lang('auth.auth')</div>
    <div class="card-body">
      <form action="{{ route('login') }}" method="POST" aria-label="Login">
        @csrf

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

        <div class="form-group row mb-0">
          <div class="col-md-8 offset-md-4">
            <button type="submit" class="btn btn-primary">
             @lang('auth.log_in')
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection