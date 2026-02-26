<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class OnlyOneVariableRule implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Regex para pegar todas as ocorrências de {{a}}
        preg_match_all('/{{\s*\w+\s*}}/', $value, $matches);

        $count = count($matches[0]);

        if ($count > 1) {
            $fail("O campo {$attribute} deve conter exatamente uma variável (no formato {{variavel}}), mas encontrou {$count}.");
        }

        return;
    }
}
