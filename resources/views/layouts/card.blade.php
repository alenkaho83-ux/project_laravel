<div class="col-sm-6 col-md-4">
  <div class="thumbnail">
    <div class="labels">
      @if($sku->product->isNew())
      <span class="badge badge-success">@lang('main.properties.new')</span>
      @endif

      @if($sku->product->isRecommend())
      <span class="badge badge-warning">@lang('main.properties.recommend')</span>
      @endif

      @if($sku->product->isHit())
      <span class="badge badge-danger">@lang('main.properties.bestseller')</span>
      @endif
    </div>
    <div class="card">
      <img onclick="" class="pic" src="{{ Storage::url($sku->product->image) }}" alt="{{ $sku->product->__('name') }}" />
    </div>

    <div class="caption">
      <h3>{{ $sku->product->__('name') }}</h3>

      @isset($sku->product->properties)
      @foreach($sku->propertyOptions as $propertyOption)
      <h4>{{ $propertyOption->property->__('name')}}: {{$propertyOption->__('name')}}</h4>
      @endforeach
      @endisset
      <p style="font-size: 20px;">{{ $sku->price }} {{ $currencySymbol }}</p>
      <p style="display:none;">{{$sku->product->__('description')}}</p>
      <p style="display:none;">{{$sku->product->category->__('name')}}</p>
      <p>
      <form action="{{ route('basket-add', $sku) }}" method="POST">
        @if($sku->isAvailable())
        <button type="submit" class="btn btn-primary noslider" role="button">@lang('main.add_to_cart')</button>
        @else
        @lang('main.not_available')
        @endif
        <a href="{{ route('sku', [isset($category) ? $category->code : $sku->product->category->code, $sku->product->code, $sku->id])}}" class="btn btn-default noslider" role="button">@lang('main.more_about')</a>
        @csrf
      </form>

      </p>
    </div>

  </div>

</div>