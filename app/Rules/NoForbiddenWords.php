<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class NoForbiddenWords implements Rule
{
    public function passes($attribute, $value): bool
    {
        $forbidden = ['test', 'spam', 'xxx'];
        $lower = mb_strtolower((string) $value, 'UTF-8');

        foreach ($forbidden as $word) {
            if (str_contains($lower, $word)) {
                return false;
            }
        }

        return true;
    }

    public function message(): string
    {
        return 'Trường :attribute chứa từ không được phép.';
    }
}
