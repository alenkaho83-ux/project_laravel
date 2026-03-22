@extends('layouts.master')

@section('title', 'Всі категорії')

@section('content')
<div class="container">
  <div class="starter-template">

    @if(session()->has('success'))
    <p class="alert alert-success">{{ session()->get('success') }}</p>
    @endif
    @if(session()->has('warning'))
    <p class="alert alert-warning">{{ session()->get('warning') }}</p>
    @endif
    @foreach($categories as $category)
    <div class="panel">
      <a href=" {{ route('category', $category->code )}} ">
        <img src="{{ Storage::url($category->image) }}" alt="" width="50" height="50" />
        <h2>{{ $category->__('name') }}</h2>
      </a>
      <p class="item">{{ $category->__('description') }}</p>
    </div>
    @endforeach
  </div>
</div>
@endsection