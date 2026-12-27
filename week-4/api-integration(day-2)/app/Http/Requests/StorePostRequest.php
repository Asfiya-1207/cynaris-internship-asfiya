<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => [
                'required',
                'string',
                'min:3',
                'max:255',
                Rule::unique('posts', 'title'),
            ],
            'content' => [
                'required',
                'string',
                'min:10',
                'max:5000',
            ],
            'user_id' => [
                'required',
                'integer',
                'exists:users,id',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Please enter a post title.',
            'title.min' => 'The title must contain at least 3 characters.',
            'title.max' => 'The title cannot exceed 255 characters.',
            'title.unique' => 'A post with this title already exists.',
            'content.required' => 'Please enter the post content.',
            'content.min' => 'The content must contain at least 10 characters.',
            'content.max' => 'The content cannot exceed 5000 characters.',
            'user_id.required' => 'Please select an author.',
            'user_id.exists' => 'The selected author does not exist.',
        ];
    }
}
