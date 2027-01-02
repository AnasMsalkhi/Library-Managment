<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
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
            "name" => "required|string|max:255|min:3",
            "price" => "required|integer",
            "category" => "required|in:religion,lifestyle,IT,horror,adventure",
            "author" => "required|string|max:255|min:3",
            "description" => "string|nullable",
            "quantity"=>"required|min:1|max:20|integer"
        ];
    }
}
