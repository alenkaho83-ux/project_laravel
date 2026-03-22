<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@lang('main.online_shop'): @yield('title')</title>
  <link href="https://fonts.googleapis.com/css?family=Raleway:100,600" rel="stylesheet" type="text/css" />

  <link href="/css/bootstrap.min.css" rel="stylesheet" />
  <link href="/css/starter-template.css" rel="stylesheet" />
  <link href="/css/slider.css" rel="stylesheet" />
</head>

<body>
  <nav class="navbar navbar-inverse navbar-fixed-top navbar-expand-lg">
    <div class="container">
      <div class="navbar-header">
        <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
          <span class="sr-only">Toggle navigation</span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
        </button>
        <a style="font-weight: bold; font-size: 25px;" class="navbar-brand" href="{{ route('index') }}">@lang('main.online_shop')</a>
      </div>


      <div id="navbar" class="collapse navbar-collapse">
        <ul class="nav navbar-nav">
          <li @routeactive('index')><a href="{{ route('index') }}">@lang('main.product_catalog')</a></li>
          <li class="dropdown">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">@lang('main.categories')<span class="caret"></span></a>
            <ul class="dropdown-menu">
              @foreach($categories as $category)
              <li><a href="{{ route('category', $category->code)}}">{{ $category->__('name') }}</a></li>
              @endforeach
            </ul>
          </li>
          <li @routeactive('basket*')><a href="{{ route('basket') }}">@lang('main.your_cart')</a></li>
          @admin
          <li><a href="{{ route('reset') }}">@lang('main.default_state')</a></li>
          @endadmin
          <li><a href="{{ route('locale', __('main.set_lang')) }}">@lang('main.set_lang')</a></li>

          <li class="dropdown">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">{{ $currencySymbol }}<span class="caret"></span></a>
            <ul class="dropdown-menu">
              @foreach($currencies as $currency)
              <li><a href="{{ route('currency', $currency->code) }}">{{ $currency->symbol }}</a></li>
              @endforeach
            </ul>
          </li>
        </ul>

        <ul class="nav navbar-nav navbar-right">
          @guest
          <li><a href="{{ route('login') }}">@lang('main.login')</a></li>
          @endguest

          @auth
          @admin
          <li><a href="{{ route('home') }}">@lang('main.admin_panel')</a></li>
          @else
          <li><a href="{{ route('person.orders.index') }}">@lang('main.my_orders')</a></li>
          @endadmin

          <li><a href="{{ route('get-logout') }}">@lang('main.logout')</a></li>
          @endauth
        </ul>
      </div>
    </div>

  </nav>

  @yield('content')

  <footer>
    <div class="container">
      <div class="row">
        <div class="col-lg-4">
          <p><a style="font-weight: bold; font-size: 25px;" class="" href="{{ route('index') }}">@lang('main.online_shop')</a></p>
          <div>
            <span class="">&#9742; @lang('main.phone')</span>
            <a href="tel:+380957404781"> +38 095 740 47 81</a>
          </div>
          <div>
            <span class="">&#9993; E-mail:</span>
            <a href="mailto:alenkaho83@gmail.com">alenkaho83@gmail.com</a>
          </div>
        </div>
        <div class="col-lg-4">
          <p>@lang('main.product_categories')</p>
          <ul>
            @foreach($categories as $category)
            <li><a href="{{ route('category', $category->code)}}">{{ $category->__('name') }}</a></li>
            @endforeach
          </ul>
        </div>
        <div class="col-lg-4">
          <p>@lang('main.popular_products')</p>
          <ul>
            @foreach($bestSkus as $bestSku)
            <li><a href="{{ route('sku', [$bestSku->product->category->code, $bestSku->product->code, $bestSku]) }}">{{ $bestSku->product->__('name')}}</a></li>
            @endforeach
          </ul>
        </div>
      </div>
    </div>
  </footer>
  <script src="/js/jquery.min.js"></script>
  <script src="/js/bootstrap.min.js"></script>
  <script src="/js/modal.js"></script>
  <script src="/js/slider.js"></script>
</body>

</html>