<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateBookRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [

            "name" => "sometimes|string|max:255|min:3|unique:books,name",
            "price" => "sometimes|integer",
            "category" => "sometimes|in:religion,lifestyle,IT,horror,adventure",
            "author" => "sometimes|string|max:255|min:3",
            "description" => "sometimes|string|nullable",
            "quantity" => "sometimes|min:1|max:20|integer"
        ];
    }
}
