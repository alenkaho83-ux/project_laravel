@extends('auth.layouts.master')


@isset($propertyOption)
@section('title', 'Редагувати варіант властивості '. $propertyOption->name)
@else
@section('title', 'Створити варіант властивості')
@endisset

@section('content')
<div class="col-md-12">
  @isset($propertyOption)
  <h1>Редагувати варіант властивості <b>{{ $propertyOption->name }}</b></h1>
  @else
  <h1>Додати варіант властивості</h1>
  @endisset
  <form
    @isset($propertyOption)
    action="{{ route('property-options.update', [$property, $propertyOption]) }}"
    @else
    action="{{ route('property-options.store', $property) }}"
    @endisset
    method="POST"
    enctype="multipart/form-data">
    <div>
      @isset($propertyOption)
      @method('PUT')
      @endisset
      @csrf

      <div>
        <h2>Свойство {{ $property->name }}</h2>
      </div>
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
                        {{ old('name', isset($propertyOption) ? $propertyOption->name : null ) }}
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
                        {{ old('name_en', isset($propertyOption) ? $propertyOption->name_en : null ) }}
                        " />
        </div>
      </div>
      <br />

      <button class="btn btn-success">Зберегти</button>
    </div>
  </form>
</div>
@endsection