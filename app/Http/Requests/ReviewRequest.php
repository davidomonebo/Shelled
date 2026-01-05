<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReviewRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'score' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'score.required' => 'Please provide a rating score.',
            'score.min' => 'Rating must be at least 1 star.',
            'score.max' => 'Rating cannot exceed 5 stars.',
            'comment.required' => 'Please provide your review comment.',
            'comment.max' => 'Review comment cannot exceed 1000 characters.',
        ];
    }
}
