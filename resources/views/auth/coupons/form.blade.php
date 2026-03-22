@extends('auth.layouts.master')
@isset($product)
@section('title', 'Редагувати купон '. $coupon->code)
@else
@section('title', 'Створити купон')
@endisset

@section('content')
<div class="col-md-12">

  @isset($coupon)
  <h1>Редагувати купон <b>{{ $coupon->code }}</b></h1>
  @else
  <h1>Додати купон</h1>
  @endisset

  <form
    @isset($coupon)
    action="{{ route('coupons.update', $coupon) }}"
    @else
    @endisset
    action="{{ route('coupons.store') }}"
    method="POST">
    <div>
      @isset($coupon)
      @method('PUT')
      @endisset
      @csrf

      <div class="input-group row">
        <label for="code" class="col-sm-2 col-form-label">Код:
        </label>
        <div class="col-sm-6">
          @include('auth.layouts.error', ['fieldName'=>'code'])
          <input
            type="text"
            class="form-control"
            name="code"
            id="code"
            value="
                         {{ old('code', isset($coupon) ? $coupon->code : null ) }}
                        " />
        </div>
      </div>
      <br />

      <div class="input-group row">
        <label for="value" class="col-sm-2 col-form-label">Номінал:
        </label>
        <div class="col-sm-6">
          @include('auth.layouts.error', ['fieldName'=>'value'])
          <input
            type="text"
            class="form-control"
            name="value"
            id="value"
            value="
                         {{ old('value', isset($coupon) ? $coupon->value : null ) }}
                        " />
        </div>
      </div>
      <br />

      <div class="input-group row">
        <label for="currency_id" class="col-sm-2 col-form-label">Валюта:
        </label>
        <div class="col-sm-6">
          @include('auth.layouts.error', ['fieldName'=>'currency_id'])
          <select name="currency_id" id="currency_id" class="form-control">
            <option value="">Без валюты</option>
            @foreach($currencies as $currency)
            <option value="{{ $currency->id }}"
              @isset($coupon)
              @if($coupon->currency_id == $currency->id)
              selected
              @endif
              @endisset
              >{{ $currency->code }}</option>
            @endforeach
          </select>
        </div>
      </div>
      <br />

      @foreach([
      'type' => 'Абсолютне значення',
      'only_once' => 'Купон може бути використаний лише один раз',
      ] as $field => $title)

      <div class="input-group row">
        <label for="{{$field}}" class="col-sm-2 col-form-label">{{$title}}:
        </label>
        <div class="col-sm-6">

          <input
            type="checkbox"
            class="form-control"
            name="{{$field}}"
            id="{{$field}}"

            @if(isset($coupon) && $coupon->$field === 1)
          checked = "checked"
          @endif
          />
        </div>
      </div>
      <br />
      @endforeach

      <div class="input-group row">
        <label for="expired_at" class="col-sm-2 col-form-label">Використати до:
        </label>
        <div class="col-sm-6">
          @include('auth.layouts.error', ['fieldName'=>'expired_at'])
          <input
            type="date"
            class="form-control"
            name="expired_at"
            id="expired_at"
            value="@if(isset($coupon) && !is_null($coupon->expired_at)){{ $coupon->expired_at->format('Y-m-d') }} @endif
                        ">
        </div>
      </div>
      <br />



      <div class="input-group row">
        <label for="description" class="col-sm-2 col-form-label">Опис:
        </label>
        <div class="col-sm-6">
          @include('auth.layouts.error', ['fieldName'=>'description'])
          <textarea
            id="description"
            name="description"
            col="72"
            rows="7">
          {{ old('description', isset($coupon) ? $coupon->description : null ) }}
          </textarea>
        </div>
      </div>
      <br />

      <button class="btn btn-success">Зберегти</button>
    </div>
  </form>
</div>
@endsection