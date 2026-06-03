<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\Rule;

class Aadhaar implements Rule
{
    private $message;
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function passes($attribute, $value)
    {
        $value = preg_replace('/\s+/', '', $value); // Remove spaces

        if (!preg_match('/^\d{12}$/', $value)) {
            $this->message = 'Aadhaar must be exactly 12 digits.';
            return false;
        }

        return $this->verhoeffCheck($value);
    }

    public function message()
    {
        return $this->message ?? 'Invalid Aadhaar number.';
    }
    // Verhoeff checksum validation
    private function verhoeffCheck($num)
    {
        $d = [
            [0,1,2,3,4,5,6,7,8,9],
            [1,2,3,4,0,6,7,8,9,5],
            [2,3,4,0,1,7,8,9,5,6],
            [3,4,0,1,2,8,9,5,6,7],
            [4,0,1,2,3,9,5,6,7,8],
            [5,9,8,7,6,0,4,3,2,1],
            [6,5,9,8,7,1,0,4,3,2],
            [7,6,5,9,8,2,1,0,4,3],
            [8,7,6,5,9,3,2,1,0,4],
            [9,8,7,6,5,4,3,2,1,0]
        ];

        $p = [
            [0,1,2,3,4,5,6,7,8,9],
            [1,5,7,6,2,8,3,0,9,4],
            [5,8,0,3,7,9,6,1,4,2],
            [8,9,1,6,0,4,3,5,2,7],
            [9,4,5,3,1,2,6,8,7,0],
            [4,2,8,6,5,7,3,9,0,1],
            [2,7,9,3,8,0,6,4,1,5],
            [7,0,4,6,9,1,3,2,5,8]
        ];

        $c = 0;
        $num = strrev($num);
        for ($i = 0; $i < strlen($num); $i++) {
            $c = $d[$c][$p[$i % 8][$num[$i]]];
        }

        return $c === 0;
    }
}
