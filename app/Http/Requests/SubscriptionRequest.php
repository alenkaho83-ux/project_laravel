<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\App;

class SubscriptionRequest extends FormRequest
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
            'email' => 'required|email',
        ];
    }

    public function messages(){
        if(App::getLocale() === 'ukr'){
            return [
                'email.*' => 'Поле :attribute має містити коректну email адресу',
                ];
        } else {
            return [
                'email.*' => 'The field :attribute must have a valid email address',
                ];
        }
       
    }
}
