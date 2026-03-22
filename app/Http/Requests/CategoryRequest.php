<?php
//php artisan make:request CategoryRequest
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        //return false;
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'code' => 'required|min:3|max:255|unique:categories,code',
            'name' => 'required|min:3|max:255',
            'name_en' => 'required|min:3|max:255',
            'description' => 'min:5',
            'description_en' => 'min:5',
        ];


        if ($this->route()->named('categories.update')) {

            $rules['code'] .= ',' . $this->route()->parameter('category')->id;
        }
        return $rules;
    }

    public function messages()
    {
        return [
            'required' => "Поле :attribute є обов'язковим для введення",
            'min' => 'Поле :attribute повинно мати мінімум :min символів',
            'code.required' => "Поле код є обов'язковим для введення",
            'name.required' => "Поле назва є обов'язковим для введення",
            'name_en.required' => "Поле назва en є обов'язковим для введення",
            'code.min' => 'Поле код має містити не менше :min символів',
            'name.min' => 'Поле назва повинна містити не менше :min символів',
            'description.min' => 'Поле опис повинен містити не менше :min символів',
            'description_en.min' => 'Поле опис en повинен містити не менше :min символів',
            'code.unique' => 'Поле код має бути унікальним',
        ];
    }
}
