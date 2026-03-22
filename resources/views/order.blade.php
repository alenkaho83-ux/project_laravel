@extends('layouts.master')

@section('title', 'Оформити замовлення')

@section('content')
<div class="container">
  <div class="starter-template">
    @if(session()->has('success'))
    <p class="alert alert-success">{{ session()->get('success') }}</p>
    @endif
    @if(session()->has('warning'))
    <p class="alert alert-warning">{{ session()->get('warning') }}</p>
    @endif
    <h1>@lang('basket.confirm_order'):</h1>
    <div class="container">
      <div class="row justify-content-center">
        <p>@lang('basket.order_value'): <b>{{ $order->getFullSum() }} {{ $currencySymbol }}</b></p>
        <form action="{{ route('basket-confirm') }}" method="POST">
          <div>
            <p>
              @lang('basket.mark_phone_number'):
            </p>
            <div class="container">
              <div class="form-group">
                <label for="name" class="control-label col-lg-offset-3 col-lg-2"> @lang('basket.name'):
                </label>
                <div class="col-lg-4">
                  <input type="text" name="name" id="name" value="" class="form-control" />
                </div>
              </div>
              <br>
              <br>
              <div class="form-group">
                <label for="phone" class="control-label col-lg-offset-3 col-lg-2">@lang('basket.phone_number'):
                </label>
                <div class="col-lg-4">
                  <input type="text" name="phone" id="phone" value="" class="form-control" />
                </div>
              </div>
              <br>
              <br>
              @guest
              <div class="form-group">
                <label for="email" class="control-label col-lg-offset-3 col-lg-2">Email:
                </label>
                <div class="col-lg-4">
                  <input type="text" name="email" id="email" value="" class="form-control" />
                </div>
              </div>
              @endguest
            </div>
            <br>
            <input type="submit" class="btn btn-success" value="@lang('basket.make_order')" />
          </div>
          @csrf
        </form>
      </div>
    </div>
  </div>
</div>
@endsection