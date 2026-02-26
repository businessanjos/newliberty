<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class OnlyAllowedVariablesRule implements ValidationRule
{
    protected array $allowedVariables;

    public function __construct(array $allowedVariables)
    {
        $this->allowedVariables = $allowedVariables;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Regex para encontrar todas as variáveis do tipo {{algumaCoisa}}
        preg_match_all('/{{\s*(\w+)\s*}}/', $value, $matches);

        $foundVariables = $matches[1]; // Pega só os nomes das variáveis

        $invalid = array_diff($foundVariables, $this->allowedVariables);

        if (!empty($invalid)) {
            $fail("O campo contém variáveis não permitidas: " . implode(', ', $invalid));
        }
    }
}
