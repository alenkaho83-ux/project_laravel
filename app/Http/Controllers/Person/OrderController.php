<?php

namespace App\Http\Controllers\Person;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index(){
        //dd('Home page');
       // $orders = Auth::user()->orders()->where('status', 1)->get();
        //$orders = Auth::user()->orders()->where('status', 1)->paginate(10);
        //dd($orders);
        //scope
        $user = Auth::user();
        $orders = Auth::user()->orders()->active()->paginate(10);
        return view('auth.orders.index', compact('orders', 'user'));
        }
    
    
        public function show(Order $order)
        {
            if(!Auth::user()->orders->contains($order)){
              return back();
            }
            $skus = $order->skus()->withTrashed()->get();
            return view('auth.orders.show', compact('order', 'skus'));
        }
}
