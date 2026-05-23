<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateBlogRequest extends FormRequest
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
            'blog_title'=>['required'],
            'author_name'=>['required'],
            'category'=>['required'],
            'status'=>['required'],
            'publish_date'=>['required'],
            'blog_content'=>['required'],
           'blog_image' => ['required'],
        ];
    }
}
