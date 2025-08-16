<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class UbaguioEmail implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Pattern: 8 digits@[s/t].ubaguio.edu
        // First 8 characters should be digits (0-9)
        // domain should be s.ubaguio.edu or t.ubaguio.edu
        $pattern = '/^[0-9]{8}@[st]\.ubaguio\.edu$/';
        
        if (!preg_match($pattern, $value)) {
            $fail('The :attribute must be a valid University of Baguio email address (e.g., 12345678@s.ubaguio.edu, 87654321@t.ubaguio.edu).');
        }
    }
}
