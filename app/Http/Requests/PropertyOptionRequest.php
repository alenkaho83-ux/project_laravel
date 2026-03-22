<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PropertyOptionRequest extends FormRequest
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
            'required' => 'Поле :attribute обязательно для ввода',
            'name.required' => 'Поле название обязательно для ввода',
            'name_en.required' => 'Поле название (английский перевод) обязательно для ввода',
        ];
    }
}
