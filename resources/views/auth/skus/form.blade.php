@extends('auth.layouts.master')


@isset($sku)
@section('title', 'Редагувати Sku '. $sku->name)
@else
@section('title', 'Створити Sku')
@endisset

@section('content')
<div class="col-md-12">
  @isset($sku)
  <h1>Редагувати Sku <b>{{ $sku->name }}</b></h1>
  @else
  <h1>Додати Sku</h1>
  @endisset
  <form
    @isset($sku)
    action="{{ route('skus.update', [$product, $sku]) }}"
    @else
    action="{{ route('skus.store', $product) }}"
    @endisset
    method="POST"
    enctype="multipart/form-data">
    <div>
      @isset($sku)
      @method('PUT')
      @endisset
      @csrf

      <div class="input-group row">
        <label for="price" class="col-sm-2 col-form-label">Ціна:
        </label>
        <div class="col-sm-6">
          @include('auth.layouts.error', ['fieldName'=>'price'])
          <input
            type="text"
            id="price"
            class="form-control"
            name="price"
            value="
                        {{ old('price', isset($sku) ? $sku->price : null ) }}
                        " />
        </div>
      </div>
      <br />

      <div class="input-group row">
        <label for="count" class="col-sm-2 col-form-label">Кількість:
        </label>
        <div class="col-sm-6">
          @include('auth.layouts.error', ['fieldName'=>'count'])
          <input
            type="text"
            id="count"
            class="form-control"
            name="count"
            value="
                        {{ old('count', isset($sku) ? $sku->count : null ) }}
                        " />
        </div>
      </div>
      <br />

      @foreach($product->properties as $property)
      <div class="input-group row">
        <label for="property_id[{{ $property->id }}]" class="col-sm-2 col-form-label">{{ $property->name }}:
        </label>
        <div class="col-sm-6">

          <select name="property_id[{{ $property->id }}]" id="property_id[{{ $property->id }}]" class="form-control">
            @foreach($property->propertyOptions as $propertyOption)
            <option value="{{ $propertyOption->id }}"
              @isset($sku)
              @if($sku->propertyOptions->contains($propertyOption->id) )
              selected
              @endif
              @endisset>{{ $propertyOption->name }}
            </option>
            @endforeach
          </select>
        </div>
      </div>
      <br />
      @endforeach
      <button class="btn btn-success">Зберегти</button>
    </div>
  </form>
</div>
@endsection