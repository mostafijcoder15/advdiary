<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreNexCaseScheduleRequest extends FormRequest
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
        $rules['next_date']            = 'required';
        $rules['case_rejon']           = 'required';
        // $rules['remark']               = 'required';
        $rules['status_id']               = 'required';
        $rules['case_document']        = 'nullable|mimes:png,jpg,jpeg,csv,xlx,xls,xlsx,docx,pdf|max:20480';

        return $rules;
    }

    public function messages()
    {
        return [
            'next_date.required'        => 'The next date field is required',
            'case_rejon.required'       => 'The case reson field is required',
            'status_id.required'        => 'The status field is required',
            'case_document.mimes'       => 'Supportted File :png,jpg,jpeg,csv,xlx,xls,xlsx,docx,pdf',
            'case_document.max'         => 'Maximum File Size 20Mb',
        ];
    }
}



