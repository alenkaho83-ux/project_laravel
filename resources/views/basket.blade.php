@extends('layouts.master')

@section('title', 'Кошик')

@section('content')
<div class="container">
    <div class="starter-template">

        @if(session()->has('success'))
        <p class="alert alert-success">{{ session()->get('success') }}</p>
        @endif
        @if(session()->has('warning'))
        <p class="alert alert-warning">{{ session()->get('warning') }}</p>
        @endif
        <h1>@lang('basket.cart')</h1>
        <p>@lang('basket.place_in_order')</p>
        <div class="panel">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>@lang('basket.product_name')</th>
                        <th>@lang('basket.quantity')</th>
                        <th>@lang('basket.price')</th>
                        <th>@lang('basket.cost')</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->skus as $sku )

                    <tr>
                        <td>
                            <a href=" {{ route('sku', [$sku->product->category->code, $sku->product->code, $sku]) }}">
                                <img height="56px" src="{{ Storage::url($sku->product->image) }}" alt="">
                                {{ $sku->product->__('name') }}
                            </a>
                        </td>

                        <td><span class="badge"> {{ $sku->countInOrder }} </span>
                            <div class="btn-group form-inline">

                                <form action="{{ route('basket-remove', $sku) }}" method="POST">
                                    <button type="submit" class="btn btn-danger"><span class="glyphicon glyphicon-minus" aria-hidden="true"></span></button>
                                    @csrf
                                </form>

                                <form action="{{ route('basket-add', $sku) }}" method="POST">
                                    <button type="submit" class="btn btn-success"><span class="glyphicon glyphicon-plus" aria-hidden="true"></span></button>
                                    @csrf
                                </form>

                            </div>
                        </td>
                        <td>{{ $sku->price }} {{ $currencySymbol }}</td>
                        <td>{{ $sku->price * $sku->countInOrder }} {{ $currencySymbol }}</td>
                    </tr>
                    @endforeach
                    <tr>
                        <td colspan="3">@lang('basket.full_cost'):</td>
                        @if($order->hasCoupon())
                        <td><strike>{{ $order->getFullSum(false) }}</strike>
                            <b> {{ $order->getFullSum() }}</b> {{ $currencySymbol }}
                        </td>
                        @else
                        <td>{{ $order->getFullSum() }} {{ $currencySymbol }}</td>
                        @endif
                    </tr>
                </tbody>
            </table>
            <br>

            @if(!$order->hasCoupon())
            <div class="row">
                <div class="form-inline pull-right">
                    <form action="{{ route('set-coupon') }}" method="POST">
                        @csrf
                        <label for="coupon">@lang('basket.add_coupon'):</label>
                        <input type="text" class="form-control" name="coupon" id="coupon">
                        <button type="submit" class="btn btn-success">@lang('basket.add')</button>
                    </form>
                </div>
            </div>
            <br>
            @error('coupon')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror
            @else
            <div>@lang('basket.use_coupon') {{ $order->coupon->code}}</div>
            @endif
            <br>
            <div class="btn-group pull-right" role="group">
                <a type="button" class="btn btn-success" href="{{ route('basket-place') }}">@lang('basket.make_order')</a>
            </div>
        </div>
    </div>
</div>
@endsection