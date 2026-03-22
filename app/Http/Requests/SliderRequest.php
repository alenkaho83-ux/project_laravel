<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SliderRequest extends FormRequest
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
            'name' => 'required',
            'name_en' => 'required',
        ];
    }

    public function messages(){
        return [
            'required' => "Поле :attribute обов'язковим для введення",
            'name.required' => "Поле назва є обов'язковим для введення",
            'name_en.required' => "Поле назва (англійський переклад) є обов'язковим для введення",
        ];
    }
}
