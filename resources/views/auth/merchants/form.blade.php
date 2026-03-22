@extends('auth.layouts.master')


@isset($merchant)
@section('title', 'Редактировать поставщика '. $merchant->name)
@else
@section('title', 'Створити постачальника')
@endisset

@section('content')
<div class="col-md-12">
  @isset($merchant)
  <h1>Редагувати постачальника <b>{{ $merchant->name }}</b></h1>
  @else
  <h1>Додати постачальника</h1>
  @endisset
  <form
    @isset($merchant)
    action="{{ route('merchants.update', $merchant) }}"
    @else
    action="{{ route('merchants.store') }}"
    @endisset
    method="POST"
    enctype="multipart/form-data">
    <div>
      @isset($merchant)
      @method('PUT')
      @endisset
      @csrf


      <div class="input-group row">
        <label for="name" class="col-sm-2 col-form-label">Назва:
        </label>
        <div class="col-md-6">
          @error('name')
          <div class="alert alert-danger">{{ $message }}</div>
          @enderror
          <input
            type="text"
            id="name"
            class="form-control"
            name="name"
            value="
                        {{ old('name', isset($merchant) ? $merchant->name : null ) }}
                        " />
        </div>
      </div>
      <br />

      <div class="input-group row">
        <label for="email" class="col-sm-2 col-form-label">Email:
        </label>
        <div class="col-md-6">
          @error('email')
          <div class="alert alert-danger">{{ $message }}</div>
          @enderror
          <input
            type="email"
            id="email"
            class="form-control"
            name="email"
            value="
                        {{ old('email', isset($merchant) ? $merchant->email : null ) }}
                        " />
        </div>
      </div>
      <br />

      <button class="btn btn-success">Зберегти</button>
    </div>
  </form>
</div>
@endsection