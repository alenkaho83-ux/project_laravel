<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Subscription;
use App\Http\Requests\ProductsFilterRequest;
use App\Http\Requests\QuestionRequest;
use App\Http\Requests\SubscriptionRequest;
use App\Models\Product;
use App\Models\Sku;
use App\Models\Currency;
use App\Models\Question;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use  Barryvdh\Debugbar\Facades\Debugbar;
use Illuminate\Support\Facades\App;


class MainController extends Controller
{
  public function index(ProductsFilterRequest $request)
  {
    $sliders = Slider::get();

    Debugbar::info($request);

    Log::channel('single')->info($request->ip());


    $skusQuery = Sku::with(['product', 'product.category']);

    if ($request->filled('price_from')) {

      Debugbar::info('price_from');

      Debugbar::info($request->price_from);
      $skusQuery->where('price', '>=', $request->price_from);
    }

    if ($request->filled('price_to')) {

      $skusQuery->where('price', '<=', $request->price_to);
    }

    foreach (['hit', 'new', 'recommend'] as $field)
      if ($request->has($field)) {
        $skusQuery->whereHas('product', function ($query) use ($field) {
          $query->$field();
        });
      }

    $skus = $skusQuery->paginate(9)->withPath("?" . $request->getQueryString());

    return view('index', compact('skus', 'sliders'));
  }

  public function categories()
  {
    return view('categories');
  }

  public function category($code)
  {

    $category = Category::where('code', $code)->first();
    $categoryId = $category->id;

    $skusQuery = Sku::with(['product', 'product.category']);
    $skusQuery->whereHas('product', function ($query) use ($categoryId) {
      $query->byCategoryId($categoryId);
    });
    $skus = $skusQuery->paginate(9);

    return view('category', compact('category', 'skus'));
  }

  public function sku($categoryCode, $productCode, Sku $sku)
  {

    if ($sku->product->code != $productCode) {
      abort(404, 'Product not found');
    }
    if ($sku->product->category->code != $categoryCode) {
      abort(404, 'Category not found');
    }

    return view('product', compact('sku'));
  }



  public function subscribe(SubscriptionRequest $request, Sku $sku)
  {

    Subscription::create(
      [
        'email' => $request->email,
        'sku_id' => $sku->id,
      ]

    );

    return redirect()->back()->with('success', __('main.goods_arrive'));
  }

  public function ask(QuestionRequest $request, Sku $sku)
  {
    Question::create([
      'phone' => $request->phone,
      'message' => $request->message,
      'sku_id' => $sku->id,
    ]);

    return redirect()->back()->with('success', __('main.callback'));
  }

  public function changeLocale($locale)
  {

    $availableLocales = ['ukr', 'en'];
    if (!in_array($locale, $availableLocales)) {
      $locale = config('app.locale');
    }

    session(['locale' => $locale]);
    App::setLocale($locale);

    return redirect()->back();
  }

  public function changeCurrency($currencyCode)
  {
    $currency = Currency::byCode($currencyCode)->firstOrFail();
    session(['currency' => $currency->code]);
    return redirect()->back();
  }
}
