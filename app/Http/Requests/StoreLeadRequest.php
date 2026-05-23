<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreLeadRequest extends FormRequest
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
            'lead'=>['required'],
            'email'=>['required'],
            'company'=>['required'],
            'company_address'=>['required'],
            'status'=>['required'],
             'image'=>['nullable'],
            'created_date'=>['required'],
             'Outreach'=>['required'],


        ];
    }
}

        // 'lead',
        // 'email',
        // 'company',
        // 'slug',
        // 'company_address',
        // 'status',
        // 'created_date',
