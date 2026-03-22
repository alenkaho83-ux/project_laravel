<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MerchantRequest extends FormRequest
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
            'name' =>'required|min:3|max:255',
            'email' => 'required|email',
        ];
    }

    public function messages(){
          return [
            'name.required' => "Поле назва є обов'язковим для введення",
            'code.min' => 'Поле код має містити не менше :min символів',
            'email.*' => 'Поле :attribute має містити коректну email адресу',
                ];
    }
}
