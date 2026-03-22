@extends('layouts.master')

@section('title', 'Товар')

@section('content')

<div class="container">
    <div class="starter-template">

        @if(session()->has('success'))
        <p class="alert alert-success">{{ session()->get('success') }}</p>
        @endif
        @if(session()->has('warning'))
        <p class="alert alert-warning">{{ session()->get('warning') }}</p>
        @endif
        <h1>{{ $sku->product->__('name') }}</h1>
        <p class="item"><b>{{ $sku->price }} {{ $currencySymbol }}</b></p>
        @isset($sku->product->properties)
        @foreach($sku->propertyOptions as $propertyOption)
        <h4>{{ $propertyOption->property->__('name')}}: {{$propertyOption->__('name')}}</h4>
        @endforeach
        @endisset

        <a href="#productsModal" class="btn btn-default" role="button" onclick="openModal(event)"> <img width="250" height="250" src="{{ Storage::url($sku->product->image) }}" alt="" onclick="openModal(event)" /></a>
        <p class="item" style="text-align: justify;">{{ $sku->product->__('description') }}</p>

        @if($sku->isAvailable())
        <form action="{{ route('basket-add', $sku) }}" method="POST">
            <button type="submit" class="btn btn-primary item">@lang('main.add_to_cart')</button>
            @csrf
        </form>
        <p style="font-size: 25px; margin:15px;" ;>@lang('main.special_order')</p>

        <div style="display: flex; justify-content:center; align-items:center;">
            <form method="POST" action="{{ route('question', $sku) }}" style="width: 20%;">
                @csrf
                @include('layouts.error', ['fieldName'=>'phone'])
                <label class="item" for="phone">@lang('main.your_phone')</label>
                <input class="offset" type="text" name="phone">
                @include('layouts.error', ['fieldName'=>'message'])
                <label class="item" for="message">@lang('main.your_question')</label>
                <textarea class="offset" name="message"></textarea>
                <button type="submit" class="item offset">@lang('main.send')</button>
            </form>
        </div>

        @else
        <div class="item offset">@lang('main.not_available')</div>
        <div class="item offset">@lang('main.product_is_available')</div>

        @include('auth.layouts.error', ['fieldName'=>'email'])
        <form method="POST" action="{{ route('subscription', $sku) }}">
            @csrf
            <label class="item offset" for="phone">E-mail:</label>
            <input type="text" name="email">
            <button type="submit" style="margin: 5px; font-size: 20px;">@lang('main.send')</button>
        </form>
        @endif
        @include('layouts.modal')
    </div>
</div>
@endsection