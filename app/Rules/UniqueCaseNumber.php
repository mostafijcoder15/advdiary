<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\DB;

class UniqueCaseNumber implements Rule
{
    protected $categoryId;
    protected $districtId;
    protected $upazilaId;
    protected $courtId;
    protected $ignoreId;

    public function __construct($categoryId, $districtId, $upazilaId, $courtId, $ignoreId = null)
    {
        $this->categoryId = $categoryId;
        $this->districtId = $districtId;
        $this->upazilaId = $upazilaId;
        $this->courtId = $courtId;
        $this->ignoreId = $ignoreId;
        
    }

    public function passes($attribute, $value)
    {
        $query = DB::table('case_registrations')
            ->where('category_id', $this->categoryId)
            ->where('district_id', $this->districtId)
            ->where('thana_id', $this->upazilaId)
            ->where('court_id', $this->courtId)
            ->where('case_number', $value)
            ->whereNull('deleted_at');

            if ($this->ignoreId) {
                $query->where('id', '!=', $this->ignoreId);
            }

            return !$query->exists();
           
    }

    public function message()
    {
        return 'The case number has already been taken for the selected category, thana, and court.';
    }
}


