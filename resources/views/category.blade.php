@extends('layouts.master')

@section('title', 'Категорія ' . $category->__('name'))

@section('content')
<div class="container">
  <div class="starter-template">

    @if(session()->has('success'))
    <p class="alert alert-success">{{ session()->get('success') }}</p>
    @endif
    @if(session()->has('warning'))
    <p class="alert alert-warning">{{ session()->get('warning') }}</p>
    @endif
    <h1>{{ $category->__('name') }}</h1>
    <p style="font-size: 20px; margin: 20px">
      {{ $category->__('description') }}
    </p>
    <div class="row">
      @foreach($skus as $sku)
      @include('layouts.card', compact('sku'))
      @endforeach
    </div>
    {{ $skus->links() }}
  </div>
</div>
@endsection