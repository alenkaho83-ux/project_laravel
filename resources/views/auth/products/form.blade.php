@extends('auth.layouts.master')
@isset($product)
@section('title', 'Редагувати товар '. $product->name)
@else
@section('title', 'Створити товар')
@endisset

@section('content')
<div class="col-md-12">

  @isset($product)
  <h1>Редагувати товар <b>{{ $product->name }}</b></h1>
  @else
  <h1>Додати товар</h1>
  @endisset

  <form
    @isset($product)
    action="{{ route('products.update', $product) }}"
    @else
    @endisset
    action="{{ route('products.store') }}"
    method="POST"
    enctype="multipart/form-data">
    <div>
      @isset($product)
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
                         {{ old('code', isset($product) ? $product->code : null ) }}
                        " />
        </div>
      </div>
      <br />

      <div class="input-group row">
        <label for="name" class="col-sm-2 col-form-label">Назва:
        </label>
        <div class="col-sm-6">
          @include('auth.layouts.error', ['fieldName'=>'name'])
          <input
            type="text"
            id="name"
            class="form-control"
            name="name"
            value="
                       {{ old('name', isset($product) ? $product->name : null ) }}
                        " />
        </div>
      </div>
      <br />

      <div class="input-group row">
        <label for="name_en" class="col-sm-2 col-form-label">Назва en:
        </label>
        <div class="col-sm-6">
          @include('auth.layouts.error', ['fieldName'=>'name_en'])
          <input
            type="text"
            id="name_en"
            class="form-control"
            name="name_en"
            value="
                       {{ old('name_en', isset($product) ? $product->name_en : null ) }}
                        " />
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
          {{ old('description', isset($product) ? $product->description : null ) }}
          </textarea>
        </div>
      </div>
      <br />

      <div class="input-group row">
        <label for="description_en" class="col-sm-2 col-form-label">Опис en:
        </label>
        <div class="col-sm-6">
          @include('auth.layouts.error', ['fieldName'=>'description_en'])
          <textarea
            id="description_en"
            name="description_en"
            col="72"
            rows="7">
          {{ old('description_en', isset($product) ? $product->description_en : null ) }}
          </textarea>
        </div>
      </div>
      <br />

      <div class="input-group row">
        <label for="image" class="col-sm-2 col-form-label">Зображення:
        </label>
        <div class="col-sm-10">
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
      <br />

      <!-- <div class="input-group row">
                    <label for="price" class="col-sm-2 col-form-label"
                      >Цена:
                    </label>
                    <div class="col-sm-6">
                    @include('auth.layouts.error', ['fieldName'=>'price'])
                      <input
                        type="text"
                        id="price"
                        class="form-control"
                        name="price"
                        value="
                        {{ old('price', isset($product) ? $product->price : null ) }}
                        "
                      />
                    </div>
                  </div>
                  <br /> -->
      <!-- 
                  <div class="input-group row">
                    <label for="count" class="col-sm-2 col-form-label"
                      >Кол-во:
                    </label>
                    <div class="col-sm-6">
                    @include('auth.layouts.error', ['fieldName'=>'count'])
                      <input
                        type="text"
                        id="count"
                        class="form-control"
                        name="count"
                        value="
                        {{ old('count', isset($product) ? $product->count : null ) }}
                        "
                      />
                    </div>
                  </div>
                  <br /> -->

      <div class="input-group row">
        <label for="category_id" class="col-sm-2 col-form-label">Категорія:
        </label>
        <div class="col-sm-6">
          @include('auth.layouts.error', ['fieldName'=>'category_id'])
          <select name="category_id" id="category_id" class="form-control">
            @foreach($categories as $category)
            <option value="{{ $category->id }}"
              @isset($product)
              @if($product->category_id == $category->id)
              selected
              @endif
              @endisset
              >{{ $category->name }}</option>
            @endforeach
          </select>
        </div>
      </div>
      <br />

      <div class="input-group row">
        <label for="property_id" class="col-sm-2 col-form-label">Властивості товару:
        </label>
        <div class="col-sm-6">
          @include('auth.layouts.error', ['fieldName'=>'property_id[]'])
          <select name="property_id[]" id="property_id" multiple>
            @foreach($properties as $property)
            <option value="{{ $property->id }}"
              @isset($product)
              @if($product->properties->contains($property->id))
              selected
              @endif
              @endisset
              >{{ $property->name }}</option>
            @endforeach
          </select>
        </div>
      </div>
      <br />

      @foreach([
      'new' => 'Новинка',
      'hit' => 'Хіт',
      'recommend' => 'Рекомендовані'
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

            @if(isset($product) && $product->$field === 1)
          checked = "checked"
          @endif

          />
        </div>
      </div>
      <br />


      @endforeach

      <button class="btn btn-success">Зберегти</button>
    </div>
  </form>
</div>
@endsection