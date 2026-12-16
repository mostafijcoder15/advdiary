<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCaseRegistrationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        $rules = [];
        $rules['client_name']          = 'required|string|min:3|max:50';
        $rules['other_side']           = 'required';
        $rules['cort_name']            = 'required';
        $rules['mobile_no']            = 'required|string|min:3|max:50';
        $rules['case_date']            = 'required';
        $rules['case_number']          = 'required|min:3|max:150|regex:/^[0-9]+(\/[0-9]+)*$/';
        $rules['category_id']          = 'required';

        return $rules;
    }
}
