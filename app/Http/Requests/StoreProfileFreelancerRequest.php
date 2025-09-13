<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProfileFreelancerRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title'=>'required|string|max:30' ,
            'description'=>'required|string|min:15' ,
            'hourly_wage'=>'required|numeric|min:3' ,
            'gender'=>'sometimes|string' ,
            'total_jobs'=>'sometimes|numeric' ,
            'total_hours'=>'required|numeric|min:1' ,
            'skills'=>'sometimes|array|distinct',
            'skills.*.skill_id'=>'required|exists:skills,id' ,
            'favorite_categories'=>'sometimes|array|distinct',
            'favorite_categories.*.category_id'=>'required|exists:categories,id' ,
            'photo'=>'sometimes|image|mimes:png,jpg,jpeg,gif|max:2048' ,
            'cv'=>'sometimes|file' ,
        ];
    }
}
