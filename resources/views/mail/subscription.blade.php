<p>@lang('main.dear_client') {{ $sku->product->__('name') }} @lang('main.appeared_in_stock').</p>

<a href="{{ route('sku', [$sku->product->category->code, $sku->product->code, $sku->id]) }}">@lang('main.more_info')</a>