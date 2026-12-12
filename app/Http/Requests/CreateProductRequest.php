<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateProductRequest extends FormRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "product_name" => "string|min:2|max:255|required",
            "price" => ["numeric", "min:1", "required"],
            'categories' => ['array'],
            'categories.*' => ['exists:categories,id'],
            "image_url" => ["nullable", "image", "extensions:jpg,png"],
            "description" => ["string", "max:1000", "required"]
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'product_name.string' => 'A product_name can\'t be unknown ',
        ];
    }
}
