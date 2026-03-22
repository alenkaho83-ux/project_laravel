@extends('auth.layouts.master')


@isset($property)
@section('title', 'Редагувати властивість '. $property->name)
@else
@section('title', 'Створити властивість')
@endisset

@section('content')
<div class="col-md-12">
  @isset($property)
  <h1>Редагувати властивість <b>{{ $property->name }}</b></h1>
  @else
  <h1>Додати властивість</h1>
  @endisset
  <form
    @isset($property)
    action="{{ route('properties.update', $property) }}"
    @else
    action="{{ route('properties.store') }}"
    @endisset
    method="POST"
    enctype="multipart/form-data">
    <div>
      @isset($property)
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
                        {{ old('name', isset($property) ? $property->name : null ) }}
                        " />
        </div>
      </div>
      <br />

      <div class="input-group row">
        <label for="name_en" class="col-sm-2 col-form-label">Назва en:
        </label>
        <div class="col-md-6">
          @error('name_en')
          <div class="alert alert-danger">{{ $message }}</div>
          @enderror
          <input
            type="text"
            id="name_en"
            class="form-control"
            name="name_en"
            value="
                        {{ old('name_en', isset($property) ? $property->name_en : null ) }}
                        " />
        </div>
      </div>
      <br />

      <button class="btn btn-success">Зберегти</button>
    </div>
  </form>
</div>
@endsection