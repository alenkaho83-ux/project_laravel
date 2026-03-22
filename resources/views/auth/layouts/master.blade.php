<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title>Адмінка: @yield('title')</title>

  <!-- Fonts -->
  <link rel="dns-prefetch" href="https://fonts.gstatic.com">
  <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet" type="text/css">

  <!-- Styles -->
  <link href="/css/app.css" rel="stylesheet">
  <link href="/css/bootstrap.min.css" rel="stylesheet">
  <link href="/css/admin.css" rel="stylesheet">
  <link href="/css/starter-template.css" rel="stylesheet">
</head>

<body>
  <div id="app">
    <nav
      class="navbar navbar-default navbar-expand-md navbar-light navbar-laravel">
      <div class="container">
        <a class="navbar-brand" href="{{ route('index') }}">@lang('auth.return_to_site')</a>
        <div id="navbar" class="collapse navbar-collapse">

          <ul class="nav navbar-nav">

            @admin
            <li><a href="{{ route('categories.index') }}">Категорії</a></li>
            <li><a href="{{ route('products.index') }}">Товари</a></li>
            <li><a href="{{ route('properties.index') }}">Властивості</a></li>
            <li><a href="{{ route('coupons.index') }}">Купони</a></li>
            <li><a href="{{ route('merchants.index') }}">Постачальники</a></li>
            <li><a href="{{ route('home') }}">Замовлення</a></li>
            <li><a href="{{ route('sliders.index') }}">Слайди</a></li>
            @endadmin

          </ul>

          @guest
          <ul class="nav navbar-nav navbar-right">
            <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">@lang('auth.auth')</a></li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('register') }}">@lang('auth.registration')</a>
            </li>
          </ul>
          @endguest

          @auth
          <ul class="nav navbar-nav navbar-right">
            <li class="nav-item dropdown">
              <a
                id="navbarDropdown"
                class="nav-link dropdown-toggle"
                href="#"
                role="button"
                data-toggle="dropdown"
                aria-haspopup="true"
                aria-expanded="false"
                v-pre>
                @yield('user')
              </a>

              <div
                class="dropdown-menu dropdown-menu-right"
                area-labelledby="navbarDropdown">
                <a
                  class="dropdown-item"
                  href="{{route('get-logout')}}"
                  onclick="event.preventDefault();
                    document.getElementById('logout-form').submit();">
                  Вийти
                </a>

                <form id="logout-form" action="{{route('get-logout')}}" method="POST" style="display: none;">
                  @csrf
                </form>
              </div>
            </li>
          </ul>
          @endauth

        </div>
      </div>
    </nav>

    <div class="py-4">
      <div class="container">
        <div class="row justify-content-center">
          @yield('content')
        </div>
      </div>
    </div>
  </div>


  <!-- Scripts -->
  <script src="/js/app.js" defer></script>

</body>

</html>