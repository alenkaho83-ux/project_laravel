<?php

namespace App\Classes;

use App\Models\Order;
use App\Models\Coupon;
use App\Models\Sku;
use App\Mail\OrderCreated;
use App\Services\CurrencyConversion;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class Basket
{

    protected $order;

    public function __construct($createOrder = false)
    {

        $order = session('order');

        if (is_null($order) && $createOrder) {

            $data = [];
            if (Auth::check()) {
                $data['user_id'] = Auth::id();
            }

            $data['currency_id'] = CurrencyConversion::getCurrentCurrencyFromSession()->id;


            $this->order = new Order($data);

            session(['order' => $this->order]);
        } else {
            $this->order = $order;
        }
    }



    public function getOrder()
    {
        return $this->order;
    }

    public function countAvailable($updateCount = false)
    {

        $skus = collect([]);
        foreach ($this->order->skus as $orderSku) {

            $sku = Sku::find($orderSku->id);

            if ($orderSku->countInOrder > $sku->count) {
                return false;
            }

            if ($updateCount) {
                $sku->count -= $orderSku->countInOrder;
                $skus->push($sku);
            }
        }

        if ($updateCount) {

            $skus->map->save();
        }
        return true;
    }

    public function saveOrder($name, $phone, $email)
    {

        if (!$this->countAvailable(true)) {
            return false;
        }
        $this->order->saveOrder($name, $phone);
        Mail::to($email)->send(new OrderCreated($name, $this->getOrder()));
        return true;
    }



    public function removeSku(Sku $sku)
    {

        if ($this->order->skus->contains($sku)) {

            $pivotRow = $this->order->skus->where('id', $sku->id)->first();
            if ($pivotRow->countInOrder < 2) {

                $this->order->skus->pop($sku);
            } else {

                $pivotRow->countInOrder--;
            }
        }
    }

    public function addSku(Sku $sku)
    {

        if ($this->order->skus->contains($sku)) {


            $pivotRow = $this->order->skus->where('id', $sku->id)->first(); //находим товар в заказе

            if ($pivotRow->countInOrder >= $sku->count) {
                return false;
            }

            $pivotRow->countInOrder++;
        } else {
            if ($sku->count == 0) {
                return false;
            }


            $sku->countInOrder = 1;
            $this->order->skus->push($sku);
        }



        return true;
    }

    public function setCoupon(Coupon $coupon)
    {

        //When updating a belongsTo relationship, you may use the associate method. This method will set the foreign key on the child model
        return $this->order->coupon()->associate($coupon);
    }

    public function clearCoupon()
    {
        $this->order->coupon()->dissociate();
    }
}
