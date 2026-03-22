<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Order;

class BasketIsNotEmpty
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {

        $order = session('order');

        if (!is_null($order) && $order->getFullSum() > 0) {

            return $next($request);
        }
        session()->forget('order');
        session()->flash('warning', __('basket.your_order_empty'));
        return redirect()->route('index');
    }
}
