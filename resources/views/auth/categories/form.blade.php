@extends('auth.layouts.master')
@isset($category)
@section('title', 'Редагувати категорію '. $category->name)
@else
@section('title', 'Створити категорію')
@endisset
@section('content')
<div class="col-md-12">
  @isset($category)
  <h1>Редагувати категорію <b>{{ $category->name }}</b></h1>
  @else
  <h1>Додати категорію</h1>
  @endisset
  <form
    @isset($category)
    action="{{ route('categories.update', $category) }}"
    @else
    action="{{ route('categories.store') }}"
    @endisset
    method="POST"
    enctype="multipart/form-data">
    <div>
      @isset($category)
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
                        {{ old('code', isset($category) ? $category->code : null ) }}
                        " />
        </div>
      </div>
      <br />

      <div class="input-group row">
        <label for="name" class="col-sm-2 col-form-label">Назва:
        </label>
        <div class="col-md-6">
          @include('auth.layouts.error', ['fieldName'=>'name'])
          <input
            type="text"
            id="name"
            class="form-control"
            name="name"
            value="
                        {{ old('name', isset($category) ? $category->name : null ) }}
                        " />
        </div>
      </div>
      <br />

      <div class="input-group row">
        <label for="name_en" class="col-sm-2 col-form-label">Назва en:
        </label>
        <div class="col-md-6">
          @include('auth.layouts.error', ['fieldName'=>'name_en'])
          <input
            type="text"
            id="name_en"
            class="form-control"
            name="name_en"
            value="
                        {{ old('name_en', isset($category) ? $category->name_en : null ) }}
                        " />
        </div>
      </div>
      <br />

      <div class="input-group row">
        <label for="description" class="col-sm-2 col-form-label">Опис:
        </label>
        <div class="col-md-6">
          @include('auth.layouts.error', ['fieldName'=>'description'])
          <textarea
            id="description"
            name="description"
            col="72"
            rows="7">
          {{ old('description', isset($category) ? $category->description : null ) }}
          </textarea>
        </div>
      </div>
      <br />

      <div class="input-group row">
        <label for="description_en" class="col-sm-2 col-form-label">Опис en:
        </label>
        <div class="col-md-6">
          @include('auth.layouts.error', ['fieldName'=>'description_en'])
          <textarea
            id="description_en"
            name="description_en"
            col="72"
            rows="7">
          {{ old('description_en', isset($category) ? $category->description_en : null ) }}
          </textarea>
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