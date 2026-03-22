<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderController extends Controller
{


    public function index()
    {

        $orders = Order::active()->paginate(10);
        return view('auth.orders.index', compact('orders'));
    }


    public function show(Order $order)
    {

        $skus = $order->skus()->withTrashed()->get();

        return view('auth.orders.show', compact('order', 'skus'));
    }
}
