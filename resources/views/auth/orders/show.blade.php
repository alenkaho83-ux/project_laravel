@extends('auth.layouts.master')
@section('title', 'Замовлення '. $order->id)
@section('content')
<div class="panel">
    <h1>@lang('main.order') №{{ $order->id }}</h1>
    <p>@lang('main.customer'): <b>{{ $order->name }}</b></p>
    <p>@lang('main.phone'): <b>{{ $order->phone }}</b></p>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>@lang('main.name')</th>
                <th>@lang('main.quantity')</th>
                <th>@lang('main.price')</th>
                <th>@lang('main.cost')</th>
            </tr>
        </thead>
        <tbody>

            @foreach($skus as $sku)
            <tr>
                <td>
                    <a href="{{ route('sku', [$sku->product->category->code, $sku->product->code, $sku])}}"><img height="56px" src="{{ Storage::url($sku->product->image) }}" alt="">{{ $sku->product->__('name') }}</a>
                </td>
                <td><span class="badge"> {{ $sku->pivot->count }}</span></td>
                <td>{{ $sku->pivot->price }} {{ $order->currency->symbol }}</td>
                <td>{{ $sku->pivot->price * $sku->pivot->count }} {{ $order->currency->symbol }}</td>
            </tr>
            @endforeach

            <tr>
                <td colspan="3">@lang('main.full_cost'):</td>
                <td>{{ $order->sum }} {{ $order->currency->symbol }}</td>
            </tr>
            @if($order->hasCoupon())
            <tr>
                <td colspan="3">@lang('main.coupon_used'):</td>
                <td><a href="{{ route('coupons.show', $order->coupon) }}">{{ $order->coupon->code }}</a></td>
            </tr>
            @endif
        </tbody>
    </table>
    <br>
</div>
@endsection