<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidAbn implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!ctype_digit($value) || strlen($value) !== 11) {
            $fail('The :attribute must be 11 digits.');
            return;
        }

        $leftMostDig = ((int) substr($value, 0, 1)) - 1;
        $rightMostDig = substr($value, 1);

        $weights = [10, 1, 3, 5, 7, 9, 11, 13, 15, 17, 19];
        $newAbn = $leftMostDig . $rightMostDig;

        $sum = 0;
        for ($i = 0; $i < 11; $i++) {
            $sum += $weights[$i] * (int) $newAbn[$i];
        }

        if ($sum % 89 !== 0) {
            $fail('The :attribute is not a valid ABN.');
        }
    }
}
