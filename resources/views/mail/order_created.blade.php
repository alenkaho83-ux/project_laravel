<p> @lang('main.dear_client'){{ $name }}</p>

<p> @lang('main.your_order') {{ $fullSum }}{{ $currencySymbol }}@lang('main.is_confirmed')</p>

<table>
    <tbody>
        @foreach($order->skus()->withTrashed()->get() as $sku)

        <tr>
            <td>
                <a href=" {{ route('sku', [$sku->product->category->code, $sku->product->code, $sku]) }}">
                    <img height="56px" src="{{ Storage::url($sku->product->image) }}" alt="">
                    {{ $sku->product->__('name') }}
                </a>
            </td>
            <td><span class="badge"> {{ $sku->pivot->count }} </span>
                <div class="btn-group form-inline">
                    {!! $sku->product->__('description') !!}
                </div>
            </td>
            <td>{{ $sku->price }}{{ $currencySymbol }}</td>
            <td>{{ $sku->pivot->price * $sku->pivot->count }}{{ $currencySymbol }}</td>
        </tr>
        @endforeach

    </tbody>
</table>

@if($order->hasCoupon())
<p> @lang('basket.order_value'){{ $order->getFullSum(false) }}{{ $currencySymbol }} </p>
<p> @lang('basket.use_coupon'){{ $order->coupon->code }}</p>
<p> @lang('basket.discount'){{ $discount }}{{ $currencySymbol }} </p>
@endif