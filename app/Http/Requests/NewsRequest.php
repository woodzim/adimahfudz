<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NewsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'desc' => ['nullable', 'string', 'max:1000'],
            'caption' => ['nullable', 'string', 'max:255'],
            'category_id' => ['nullable', 'integer'],
            'type' => ['nullable', 'string', 'max:100'],
            'content' => ['nullable', 'string'],
            'content_text' => ['nullable', 'string'],
            'publish_status' => ['nullable', 'in:draft,publish'],
            'publish_date' => ['nullable', 'date'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['string', 'max:100'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:10240'],
            'documents' => ['nullable', 'array'],
            'documents.*' => ['file', 'mimes:jpeg,jpg,png,webp', 'max:10240'],
        ];

        return $rules;
    }
}
