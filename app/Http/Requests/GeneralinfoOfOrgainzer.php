<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GeneralinfoOfOrgainzer extends FormRequest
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
            "organization_name" => "required|string",
            "designation_id" => "required|exists:designations,id",
            "sport_ids"   => "required|min:1",
            "sport_ids.*" => "integer|exists:sports,id", // har ek ID ko check karega
            "address" => "required|string",
            // "organization_logo" => "required|image|mimes:jpeg,png,jpg,gif,svg|max:2048",
        ];
    }

    public function messages()
    {

        return [
            "organization_name" => "Organization name must be a valid name",
            "designation_id" => "designation id must be valid ID",
            "sport_ids" => "Sport ID must be valid",
            "address" => "Address must be a valid address",
            // "organization_logo.required" => "Organization logo is required",
            // "organization_logo.image"    => "Organization logo must be a valid image",
            // "organization_logo.mimes"    => "Organization logo must be jpeg, png, jpg, gif, or svg",
            // "organization_logo.max"      => "Organization logo size must not exceed 2MB",
        ];
    }
}
