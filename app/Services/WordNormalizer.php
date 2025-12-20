<?php

namespace App\Services;

class WordNormalizer
{
    public function normalize(string $word): string
    {
        return mb_strtolower(trim($word), 'UTF-8');
    }
}
