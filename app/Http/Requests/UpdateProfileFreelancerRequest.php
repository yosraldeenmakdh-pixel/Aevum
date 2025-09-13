<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileFreelancerRequest extends FormRequest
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
            'name'=>'sometimes|required|string|unique:freelancers,name' ,
            'password'=>'sometimes|required|min:6|confirmed' ,
            'title'=>'sometimes|required|string|max:30' ,
            'description'=>'sometimes|required|string|min:15' ,
            'hourly_wage'=>'sometimes|required|numeric|min:3' ,
            'gender'=>'sometimes|required|string' ,
            'total_jobs'=>'sometimes|required|numeric' ,
            'total_hours'=>'sometimes|required|numeric|min:1' ,
            'skills'=>'sometimes|required|array|distinct',
            'skills.*.skill_id'=>'required|exists:skills,id' ,
            'favorite_categories'=>'sometimes|required|array|distinct',
            'favorite_categories.*.category_id'=>'required|exists:categories,id' ,
            'photo'=>'sometimes|required|image|mimes:png,jpg,jpeg,gif|max:2048' ,
            'cv'=>'sometimes|required|file' ,

        ];
    }
}
