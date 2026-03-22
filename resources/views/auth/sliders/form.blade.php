@extends('auth.layouts.master')
@isset($slider)
@section('title', 'Редагувати слайд '. $slider->name)
@else
@section('title', 'Створити слайд')
@endisset
@section('content')
<div class="col-md-12">
  @isset($slider)
  <h1>Редагувати слайд <b>{{ $slider->name }}</b></h1>
  @else
  <h1>Додати слайд</h1>
  @endisset
  <form
    @isset($slider)
    action="{{ route('sliders.update', $slider) }}"
    @else
    action="{{ route('sliders.store') }}"
    @endisset
    method="POST"
    enctype="multipart/form-data">
    <div>
      @isset($slider)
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
                        {{ old('name', isset($slider) ? $slider->name : null ) }}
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
                        {{ old('name_en', isset($slider) ? $slider->name_en : null ) }}
                        " />
        </div>
      </div>
      <br />

      <div class="input-group row">
        <label for="image" class="col-sm-2 col-form-label">Зображення:
        </label>
        <div class="col-md-10">
          <label for="image" class="btn btn-default btn-file">
            Завантажити
            <input
              type="file"
              style="display: none"
              name="image"
              id="image" />
          </label>
        </div>
      </div>
      <button class="btn btn-success">Зберегти</button>
    </div>
  </form>
</div>
@endsection