@extends('layouts.master')

@section('title', 'Головна')

@section('content')

<div class="slider">
  <div class="slidecontainer">
    @foreach($sliders as $slider)
    <div
      class="slide"
      style="background-image: url({{ Storage::url($slider->image) }})">
      <h3>{{$slider->__('name')}}</h3>
    </div>
    @endforeach
  </div>
</div>

<div class="container">
  <div class="starter-template">
    @if(session()->has('success'))
    <p class="alert alert-success">{{ session()->get('success') }}</p>
    @endif
    @if(session()->has('warning'))
    <p class="alert alert-warning">{{ session()->get('warning') }}</p>
    @endif
    <h1>@lang('main.all_products')</h1>
    <h3>@lang('main.handmade')</h3>
    <form method="GET" action="{{route('index')}}">
      <div class="filters row">
        <div class="col-sm-6 col-md-3">
          <label for="price_from">@lang('main.price_from')
            <input type="text" name="price_from" id="price_from" size="6" value="{{ request()->price_from }}">
          </label>
          <label for="price_to">@lang('main.price_to')
            <input type="text" name="price_to" id="price_to" size="6" value="{{ request()->price_to }}">
          </label>
        </div>
        <div class="col-sm-2 col-md-2">

          <label for="hit">
            <input class="" style="margin-right: 5px;" type="checkbox" name="hit" id="hit" @if(request()->has('hit')) checked @endif>@lang('main.properties.hit')
          </label>
        </div>
        <div class="col-sm-2 col-md-2">
          <label for="new">
            <input class="" style="margin-right: 5px;" type="checkbox" name="new" id="new" @if(request()->has('new')) checked @endif>@lang('main.properties.new')
          </label>
        </div>
        <div class="col-sm-2 col-md-2">
          <label for="recommend">
            <input class="" style="margin-right: 5px;" type="checkbox" name="recommend" id="recommend" @if(request()->has('recommend')) checked @endif>@lang('main.properties.recommend')
          </label>
        </div>
        <div class="col-sm-6 col-md-3">
          <button type="submit" class="btn btn-primary">@lang('main.filter')</button>
          <a href="{{ route('index') }}" class="btn btn-warning">@lang('main.reset')</a>
        </div>
      </div>
    </form>
    <div class="row">
      @foreach($skus as $sku)
      @include('layouts.card', compact('sku'))
      @endforeach
    </div>
    {{ $skus->links() }}
  </div>
</div>
@endsection