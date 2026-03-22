<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\App;

class AddCouponRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'coupon' => 'required|min:6|max:8|exists:coupons,code',
        ];
    }

    public function messages(){
        if(App::getLocale() === 'en'){
            return [
            'coupon.*' => "Such a coupon doesn't exist",
            ];
        } else {
            return [
              'coupon.*' => 'Такий купон не існує',
            ];
        }
       
    }
}
