<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\App;

class QuestionRequest extends FormRequest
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
            'phone'=>'required|string|max:20',
            'message'=>'nullable|string'
        ];
    }
    public function messages(){
              if(App::getLocale() === 'ukr'){
            return [
                'phone.*' => 'Поле :attribute має містити коректний номер телефону',
                ];
        } else {
            return [
                'phone.*' => 'The field :attribute must have a valid phone number',
                ];
        }
    }
}
