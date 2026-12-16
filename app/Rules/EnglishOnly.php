<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class EnglishOnly implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
   
    
    public function passes($attribute, $value)
    {
        // Reject if any Bangla characters are found
        if (preg_match('/[\x{0980}-\x{09FF}]/u', $value)) {
            return false;
        }
        
         // Allow English letters, numbers, spaces, and specified symbols
        return preg_match('/^[A-Za-z0-9\s\/\-\.,:!\'"&\(\)\{\}\[\]"]+$/', $value);
         
        // Allow English letters, numbers, spaces, slash, hyphen, and comma
        // return preg_match('/^[A-Za-z0-9\s\/\-,]+$/', $value);
         //return preg_match('/^[A-Za-z0-9\s\-\.\,\(\)]+$/', $value);
    }


    public function message()
    {
        return 'The :attribute must be in English only. Bangla characters are not allowed.';
    }

}
