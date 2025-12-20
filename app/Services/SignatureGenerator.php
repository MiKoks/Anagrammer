<?php

namespace App\Services;

class SignatureGenerator
{
    public function signature(string $normalizedWord): string
    {
        $characters = mb_str_split($normalizedWord);
        sort($characters);

        return implode('', $characters);
    }
}
