<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CouponRequest extends FormRequest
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
        // dd($this->all());
        return [
            'code' => 'required|min:6|max:8',
            'value' => 'required',
            'currency_id' => 'required_with:type',
        ];
    }
   public function messages(){
          return [
            'code.required' => "Поле код є обов'язковим для введення",
            'code.min' => 'Поле код має містити не менше :min символів',
            'value.required' => "Поле номінал є обов'язковим для введення",
                ];
    }
}
